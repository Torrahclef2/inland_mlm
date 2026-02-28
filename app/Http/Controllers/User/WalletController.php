<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ManualPaymentMethod;
use App\Models\Setting;
use App\Services\NotificationService;
use App\Services\PaymentProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Show wallet deposit page
     */
    public function index()
    {
        $user = auth('web')->user();
        $recentDeposits = Transaction::where('user_id', $user->id)
            ->where('type', 'deposit')
            ->latest()
            ->take(5)
            ->get();

        // Fetch enabled payment gateways
        $paymentGateways = [
            'stripe' => [
                'name' => 'Credit/Debit Card',
                'icon' => 'bi-credit-card',
                'description' => 'Powered by Stripe',
                'color' => '#667EEA',
                'enabled' => (bool) Setting::get('stripe_enabled', false),
            ],
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'bi-paypal',
                'description' => 'Fast & Secure',
                'color' => '#0070BA',
                'enabled' => (bool) Setting::get('paypal_enabled', false),
            ],
            'paystack' => [
                'name' => 'Paystack',
                'icon' => 'bi-credit-card',
                'description' => 'Payment Processing',
                'color' => '#0076D6',
                'enabled' => (bool) Setting::get('paystack_enabled', false),
            ],
            'flutterwave' => [
                'name' => 'Flutterwave',
                'icon' => 'bi-credit-card',
                'description' => 'Multi-Currency Payment',
                'color' => '#CF63D5',
                'enabled' => (bool) Setting::get('flutterwave_enabled', false),
            ],
            'payu' => [
                'name' => 'PayU',
                'icon' => 'bi-credit-card',
                'description' => 'Global Payment Gateway',
                'color' => '#E84C0A',
                'enabled' => (bool) Setting::get('payu_enabled', false),
            ],
            'mpesa' => [
                'name' => 'M-Pesa',
                'icon' => 'bi-phone',
                'description' => 'Mobile Money',
                'color' => '#009245',
                'enabled' => (bool) Setting::get('mpesa_enabled', false),
            ],
            'blockchain' => [
                'name' => 'Blockchain',
                'icon' => 'bi-currency-bitcoin',
                'description' => 'Cryptocurrency Payment',
                'color' => '#F7931A',
                'enabled' => (bool) Setting::get('blockchain_enabled', false),
            ],
            'binance' => [
                'name' => 'Binance Pay',
                'icon' => 'bi-currency-bitcoin',
                'description' => 'Crypto Exchange',
                'color' => '#F3BA2F',
                'enabled' => (bool) Setting::get('binance_enabled', false),
            ],
        ];

        // Filter only enabled gateways
        $enabledGateways = array_filter($paymentGateways, function ($gateway) {
            return $gateway['enabled'];
        });

        // Fetch enabled manual payment methods
        $manualPaymentMethods = ManualPaymentMethod::where('is_active', true)
            ->orderBy('display_order')
            ->get();

        return view('user.wallet.index', compact('user', 'recentDeposits', 'enabledGateways', 'manualPaymentMethods'));
    }

    /**
     * Process deposit request
     */
    public function deposit(Request $request)
    {
        // Determine if it's a manual payment method
        $isManualPayment = strpos($request->payment_method, 'manual_') === 0;
        
        $validationRules = [
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|string',
        ];

        // If manual payment method, require payment proof
        if ($isManualPayment) {
            $validationRules['payment_proof'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        $validated = $request->validate($validationRules);

        $user = auth('web')->user();
        $paymentMethod = $validated['payment_method'];

        // Validate that automatic gateway is enabled before processing
        if (!$isManualPayment) {
            $enabledSetting = $paymentMethod . '_enabled';
            if (!(bool) Setting::get($enabledSetting, false)) {
                return back()->with('error', 'This payment method is not currently available. Please select a different payment method.');
            }
        }

        // Create reference
        $reference = 'DEP-' . strtoupper(uniqid());

        // Create pending transaction
        $transactionData = [
            'user_id' => $user->id,
            'type' => 'deposit',
            'amount' => $validated['amount'],
            'transaction_type' => 'deposit',
            'status' => 'pending',
            'reference' => $reference,
            'payment_method' => $paymentMethod,
        ];

        // Handle manual payment method
        if ($isManualPayment) {
            $methodId = explode('_', $paymentMethod)[1];
            $manualMethod = ManualPaymentMethod::find($methodId);
            
            if (!$manualMethod || !$manualMethod->is_active) {
                return back()->with('error', 'This payment method is not available.');
            }

            // Store payment proof
            if ($request->hasFile('payment_proof')) {
                $proofFile = $request->file('payment_proof');
                $proofPath = $proofFile->store('deposits/proofs', 'public');
                $transactionData['payment_proof'] = $proofPath;
            }

            $transactionData['description'] = 'Manual payment via ' . $manualMethod->name;
            $transactionData['payment_details'] = [
                'manual_method_id' => $methodId,
                'manual_method_name' => $manualMethod->name,
            ];

            $transaction = Transaction::create($transactionData);

            // Notify admins about new deposit request
            \App\Services\AdminNotificationService::notifyDeposit(
                $transaction->id,
                $user->name,
                $validated['amount'],
                $manualMethod->name
            );

            // For manual payment methods, keep as pending and notify user
            $this->notificationService->notifyDeposit(
                $user->id,
                $validated['amount'],
                'pending'
            );

            return redirect()->route('user.wallet.index')
                ->with('success', 'Deposit submitted! Admin will verify your payment proof within 24 hours.');
        }

        // Handle automatic payment gateway
        try {
            $paymentProcessor = new PaymentProcessor();
            $paymentResult = $paymentProcessor->processPayment(
                $paymentMethod,
                $validated['amount'],
                $reference,
                $user->id,
                $request
            );

            // Create transaction with pending status for payment gateways
            $transactionData['status'] = 'pending';
            $transactionData['description'] = 'Deposit via ' . ucfirst(str_replace('_', ' ', $paymentMethod));
            $transactionData['payment_details'] = [
                'gateway' => $paymentMethod,
                'external_reference' => $paymentResult['external_reference'] ?? null,
            ];

            $transaction = Transaction::create($transactionData);

            // Check if payment requires frontend redirect
            if (isset($paymentResult['require_frontend_redirect']) && $paymentResult['require_frontend_redirect']) {
                // For Flutterwave and similar, pass data to frontend
                return back()->with([
                    'payment_redirect' => true,
                    'payment_data' => $paymentResult['data'],
                    'gateway' => $paymentResult['gateway'],
                ]);
            }

            // Redirect to payment gateway
            if (isset($paymentResult['redirect_url'])) {
                return redirect()->away($paymentResult['redirect_url']);
            }

            // If payment completed immediately
            if (isset($paymentResult['success']) && $paymentResult['success']) {
                DB::beginTransaction();
                try {
                    $user->wallet_balance += $transaction->amount;
                    $user->save();
                    
                    $transaction->status = 'completed';
                    $transaction->save();

                    // Create success notification
                    $this->notificationService->notifyDeposit(
                        $user->id,
                        $validated['amount'],
                        'completed'
                    );

                    DB::commit();

                    return redirect()->route('user.wallet.index')
                        ->with('success', 'Deposit completed successfully! Funds added to your wallet.');
                } catch (\Exception $e) {
                    DB::rollBack();
                    $transaction->status = 'failed';
                    $transaction->save();
                    return back()->with('error', 'Failed to process deposit. Please try again.');
                }
            }

            return redirect()->route('user.wallet.index')
                ->with('info', 'Payment initiated. Please wait for confirmation.');

        } catch (\Exception $e) {
            return back()->with('error', 'Payment processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle payment success callback
     */
    public function paymentSuccess(Request $request)
    {
        $reference = $request->get('reference');
        $gateway = $request->get('gateway');

        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return redirect()->route('user.wallet.index')
                ->with('error', 'Transaction not found.');
        }

        try {
            // Verify payment with gateway
            $verified = $this->verifyPayment($gateway, $request, $transaction);

            if ($verified) {
                $user = $transaction->user;

                DB::beginTransaction();
                try {
                    $user->wallet_balance += $transaction->amount;
                    $user->save();

                    $transaction->status = 'completed';
                    $transaction->save();

                    $this->notificationService->notifyDeposit(
                        $user->id,
                        $transaction->amount,
                        'completed'
                    );

                    DB::commit();

                    return redirect()->route('user.wallet.index')
                        ->with('success', 'Deposit completed successfully! Funds added to your wallet.');
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
            }

            return redirect()->route('user.wallet.index')
                ->with('error', 'Payment verification failed.');

        } catch (\Exception $e) {
            $transaction->status = 'failed';
            $transaction->save();

            return redirect()->route('user.wallet.index')
                ->with('error', 'Payment verification error: ' . $e->getMessage());
        }
    }

    /**
     * Handle payment cancellation
     */
    public function paymentCancel(Request $request)
    {
        $reference = $request->get('reference');

        $transaction = Transaction::where('reference', $reference)->first();

        if ($transaction) {
            $transaction->status = 'failed';
            $transaction->save();
        }

        return redirect()->route('user.wallet.index')
            ->with('warning', 'Payment was cancelled. Please try again.');
    }

    /**
     * Verify payment with gateway
     */
    private function verifyPayment($gateway, Request $request, Transaction $transaction)
    {
        $gateway = strtolower($gateway);

        return match($gateway) {
            'paypal' => $this->verifyPayPalPayment($request, $transaction),
            'stripe' => $this->verifyStripePayment($request, $transaction),
            'paystack' => $this->verifyPaystackPayment($request, $transaction),
            'flutterwave' => $this->verifyFlutterwavePayment($request, $transaction),
            default => false,
        };
    }

    /**
     * Verify PayPal payment
     */
    private function verifyPayPalPayment(Request $request, Transaction $transaction)
    {
        $orderId = $request->get('token');
        
        if (!$orderId) {
            return false;
        }

        $clientId = Setting::get('paypal_client_id', '');
        $clientSecret = Setting::get('paypal_client_secret', '');
        $mode = Setting::get('paypal_mode', 'sandbox');

        $endpoint = $mode === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com/v2/checkout/orders/' . $orderId . '/capture'
            : 'https://api-m.paypal.com/v2/checkout/orders/' . $orderId . '/capture';

        $authEndpoint = $mode === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com/v1/oauth2/token'
            : 'https://api-m.paypal.com/v1/oauth2/token';

        // Get access token
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $authEndpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $clientId . ':' . $clientSecret,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['access_token'])) {
            return false;
        }

        // Capture order
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $response['access_token'],
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => '{}',
        ]);

        $captureResponse = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return isset($captureResponse['status']) && $captureResponse['status'] === 'COMPLETED';
    }

    /**
     * Verify Stripe payment
     */
    private function verifyStripePayment(Request $request, Transaction $transaction)
    {
        $sessionId = $request->get('session_id');
        $secretKey = Setting::get('stripe_secret_key', '');

        if (!$sessionId || !$secretKey) {
            return false;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.stripe.com/v1/checkout/sessions/' . $sessionId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $secretKey . ':',
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return isset($response['payment_status']) && $response['payment_status'] === 'paid';
    }

    /**
     * Verify Paystack payment
     */
    private function verifyPaystackPayment(Request $request, Transaction $transaction)
    {
        $reference = $request->get('reference');
        $secretKey = Setting::get('paystack_secret_key', '');

        if (!$reference || !$secretKey) {
            return false;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.paystack.co/transaction/verify/' . $reference,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
            ],
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return isset($response['data']['status']) && $response['data']['status'] === 'success';
    }

    /**
     * Verify Flutterwave payment
     */
    private function verifyFlutterwavePayment(Request $request, Transaction $transaction)
    {
        $transactionId = $request->get('transaction_id');
        $secretKey = Setting::get('flutterwave_secret_key', '');

        if (!$transactionId || !$secretKey) {
            return false;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.flutterwave.com/v3/transactions/' . $transactionId . '/verify',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
            ],
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return isset($response['status']) && $response['status'] === 'success';
    }
}

