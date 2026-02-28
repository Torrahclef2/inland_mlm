<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentProcessor
{
    /**
     * Check if a payment gateway is enabled and configured
     */
    public function isGatewayAvailable($gateway)
    {
        $gateway = strtolower($gateway);
        $enabledKey = $gateway . '_enabled';
        
        // Check if gateway is enabled
        if (!(bool) Setting::get($enabledKey, false)) {
            return false;
        }
        
        // Check if gateway has required credentials (except blockchain/binance which may not need credentials)
        switch ($gateway) {
            case 'paypal':
                return !empty(Setting::get('paypal_client_id')) && !empty(Setting::get('paypal_client_secret'));
            case 'stripe':
                return !empty(Setting::get('stripe_public_key')) && !empty(Setting::get('stripe_secret_key'));
            case 'paystack':
                return !empty(Setting::get('paystack_public_key')) && !empty(Setting::get('paystack_secret_key'));
            case 'flutterwave':
                return !empty(Setting::get('flutterwave_secret_key'));
            case 'payu':
                return !empty(Setting::get('payu_merchant_key')) && !empty(Setting::get('payu_merchant_salt'));
            case 'mpesa':
                return !empty(Setting::get('mpesa_api_key')) && !empty(Setting::get('mpesa_public_key'));
            case 'blockchain':
                return true; // Blockchain may not require credentials
            case 'binance':
                return true; // Binance may not require credentials
            default:
                return false;
        }
    }

    /**
     * Process payment through the specified gateway
     */
    public function processPayment($gateway, $amount, $reference, $userId, Request $request = null)
    {
        $gateway = strtolower($gateway);

        // Validate that gateway is available
        if (!$this->isGatewayAvailable($gateway)) {
            throw new \Exception('Payment gateway ' . ucfirst($gateway) . ' is not available or not properly configured.');
        }

        return match($gateway) {
            'paypal' => $this->processPayPal($amount, $reference, $userId, $request),
            'stripe' => $this->processStripe($amount, $reference, $userId, $request),
            'paystack' => $this->processPaystack($amount, $reference, $userId, $request),
            'flutterwave' => $this->processFlutterwave($amount, $reference, $userId, $request),
            'payu' => $this->processPayU($amount, $reference, $userId, $request),
            'mpesa' => $this->processMPesa($amount, $reference, $userId, $request),
            'blockchain' => $this->processBlockchain($amount, $reference, $userId, $request),
            'binance' => $this->processBinance($amount, $reference, $userId, $request),
            default => throw new \Exception('Unsupported payment gateway: ' . $gateway),
        };
    }

    /**
     * Process PayPal payment
     */
    private function processPayPal($amount, $reference, $userId, Request $request = null)
    {
        $clientId = Setting::get('paypal_client_id', '');
        $clientSecret = Setting::get('paypal_client_secret', '');
        $mode = Setting::get('paypal_mode', 'sandbox');

        if (!$clientId || !$clientSecret) {
            throw new \Exception('PayPal credentials not configured');
        }

        // Prepare PayPal API endpoint
        $endpoint = $mode === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com/v2/checkout/orders'
            : 'https://api-m.paypal.com/v2/checkout/orders';

        // Get access token
        $authEndpoint = $mode === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com/v1/oauth2/token'
            : 'https://api-m.paypal.com/v1/oauth2/token';

        $accessToken = $this->getPayPalAccessToken($authEndpoint, $clientId, $clientSecret);

        if (!$accessToken) {
            throw new \Exception('Failed to get PayPal access token. Please check your PayPal credentials.');
        }

        $user = auth('web')->user();

        // Create order with proper structure
        $orderData = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format($amount, 2, '.', ''),
                        'breakdown' => [
                            'item_total' => [
                                'currency_code' => 'USD',
                                'value' => number_format($amount, 2, '.', ''),
                            ],
                        ],
                    ],
                    'items' => [
                        [
                            'name' => 'Wallet Deposit',
                            'unit_amount' => [
                                'currency_code' => 'USD',
                                'value' => number_format($amount, 2, '.', ''),
                            ],
                            'quantity' => '1',
                            'category' => 'DIGITAL_GOODS',
                        ],
                    ],
                    'reference_id' => $reference,
                    'description' => 'Wallet deposit for ' . config('app.name'),
                ],
            ],
            'payer' => [
                'name' => [
                    'given_name' => (explode(' ', $user->name)[0] ?? 'User'),
                    'surname' => (explode(' ', $user->name)[1] ?? ''),
                ],
                'email_address' => $user->email,
            ],
            'application_context' => [
                'brand_name' => config('app.name', 'MLM Platform'),
                'locale' => 'en-US',
                'landing_page' => 'BILLING',
                'user_action' => 'PAY_NOW',
                'return_url' => route('user.wallet.payment-success', ['gateway' => 'paypal', 'reference' => $reference]),
                'cancel_url' => route('user.wallet.payment-cancel', ['gateway' => 'paypal', 'reference' => $reference]),
            ],
        ];

        $response = $this->makePayPalRequest(
            'POST',
            $endpoint,
            $orderData,
            $accessToken
        );

        if (!$response) {
            throw new \Exception('PayPal API error: No response from server');
        }

        if (isset($response['message'])) {
            throw new \Exception('PayPal API error: ' . $response['message']);
        }

        if (!isset($response['id'])) {
            throw new \Exception('Failed to create PayPal order. Invalid response: ' . json_encode($response));
        }

        // Find approval link
        $approvalLink = null;
        if (isset($response['links']) && is_array($response['links'])) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    $approvalLink = $link['href'];
                    break;
                }
            }
        }

        if (!$approvalLink) {
            throw new \Exception('PayPal approval link not found in response');
        }

        // Return order ID and approval link for redirect
        return [
            'success' => false, // Not immediately successful, requires user approval
            'redirect_url' => $approvalLink,
            'external_reference' => $response['id'],
        ];
    }

    /**
     * Get PayPal access token
     */
    private function getPayPalAccessToken($authEndpoint, $clientId, $clientSecret)
    {
        $response = $this->makeCurlRequest(
            'POST',
            $authEndpoint,
            [
                'grant_type' => 'client_credentials',
            ],
            [
                'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
                'Content-Type: application/x-www-form-urlencoded',
            ]
        );

        if ($response && isset($response['access_token'])) {
            return $response['access_token'];
        }

        Log::error('PayPal Access Token Error', ['response' => $response]);
        return null;
    }

    /**
     * Make PayPal API request
     */
    private function makePayPalRequest($method, $endpoint, $data, $accessToken)
    {
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'PayPal-Auth-Assertion: ',
        ];

        $response = $this->makeCurlRequest($method, $endpoint, $data, $headers);
        
        // Log response for debugging
        Log::info('PayPal API Response', [
            'endpoint' => $endpoint,
            'data_sent' => $data,
            'response' => $response,
        ]);

        return $response;
    }

    /**
     * Process Stripe payment
     */
    private function processStripe($amount, $reference, $userId, Request $request = null)
    {
        $publishableKey = Setting::get('stripe_publishable_key', '');
        $secretKey = Setting::get('stripe_secret_key', '');

        if (!$publishableKey || !$secretKey) {
            throw new \Exception('Stripe credentials not configured');
        }

        // Create Stripe checkout session
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.stripe.com/v1/checkout/sessions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $secretKey . ':',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'payment_method_types[]' => 'card',
                'line_items[0][price_data][currency]' => 'usd',
                'line_items[0][price_data][unit_amount]' => intval($amount * 100),
                'line_items[0][quantity]' => 1,
                'success_url' => route('user.wallet.payment-success', ['gateway' => 'stripe', 'reference' => $reference]),
                'cancel_url' => route('user.wallet.payment-cancel', ['gateway' => 'stripe', 'reference' => $reference]),
            ]),
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['url'])) {
            throw new \Exception('Failed to create Stripe session');
        }

        return [
            'success' => false,
            'redirect_url' => $response['url'],
            'external_reference' => $response['id'],
        ];
    }

    /**
     * Process Paystack payment
     */
    private function processPaystack($amount, $reference, $userId, Request $request = null)
    {
        $secretKey = Setting::get('paystack_secret_key', '');

        if (!$secretKey) {
            throw new \Exception('Paystack credentials not configured');
        }

        $user = auth('web')->user();

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.paystack.co/transaction/initialize',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'email' => $user->email,
                'amount' => intval($amount * 100),
                'reference' => $reference,
                'callback_url' => route('user.wallet.payment-success', ['gateway' => 'paystack', 'reference' => $reference]),
            ]),
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['data']['authorization_url'])) {
            throw new \Exception('Failed to initialize Paystack transaction');
        }

        return [
            'success' => false,
            'redirect_url' => $response['data']['authorization_url'],
            'external_reference' => $response['data']['reference'],
        ];
    }

    /**
     * Process Flutterwave payment
     */
    private function processFlutterwave($amount, $reference, $userId, Request $request = null)
    {
        $publicKey = Setting::get('flutterwave_public_key', '');

        if (!$publicKey) {
            throw new \Exception('Flutterwave credentials not configured');
        }

        $user = auth('web')->user();

        return [
            'success' => false,
            'require_frontend_redirect' => true,
            'gateway' => 'flutterwave',
            'data' => [
                'public_key' => $publicKey,
                'amount' => $amount,
                'reference' => $reference,
                'email' => $user->email,
                'name' => $user->name,
                'phone' => $user->phone ?? '',
            ],
        ];
    }

    /**
     * Process PayU payment
     */
    private function processPayU($amount, $reference, $userId, Request $request = null)
    {
        $merchantKey = Setting::get('payu_merchant_key', '');
        $merchantSalt = Setting::get('payu_merchant_salt', '');
        $mode = Setting::get('payu_mode', 'test');

        if (!$merchantKey || !$merchantSalt) {
            throw new \Exception('PayU credentials not configured');
        }

        $user = auth('web')->user();
        $productInfo = 'Wallet Deposit';
        $txnid = $reference;
        $surl = route('user.wallet.payment-success', ['gateway' => 'payu', 'reference' => $reference]);
        $furl = route('user.wallet.payment-cancel', ['gateway' => 'payu', 'reference' => $reference]);

        // Generate hash
        $hashString = $merchantKey . '|' . $txnid . '|' . $amount . '|' . $productInfo . '|' . $user->name . '|' . $user->email . '|||||||||||' . $merchantSalt;
        $hash = hash('sha512', $hashString);

        $payuUrl = $mode === 'test'
            ? 'https://test.payumoney.com/'
            : 'https://secure.payumoney.com/';

        return [
            'success' => false,
            'redirect_url' => $payuUrl,
            'external_reference' => $txnid,
            'form_data' => [
                'key' => $merchantKey,
                'txnid' => $txnid,
                'amount' => $amount,
                'productinfo' => $productInfo,
                'firstname' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'surl' => $surl,
                'furl' => $furl,
                'hash' => $hash,
            ],
        ];
    }

    /**
     * Process M-Pesa payment
     */
    private function processMPesa($amount, $reference, $userId, Request $request = null)
    {
        $consumerKey = Setting::get('mpesa_consumer_key', '');
        $consumerSecret = Setting::get('mpesa_consumer_secret', '');
        $businessShortcode = Setting::get('mpesa_business_shortcode', '');
        $passkey = Setting::get('mpesa_passkey', '');
        $environment = Setting::get('mpesa_environment', 'sandbox');

        if (!$consumerKey || !$consumerSecret || !$businessShortcode || !$passkey) {
            throw new \Exception('M-Pesa credentials not configured');
        }

        $user = auth('web')->user();

        // Get access token
        $auth = base64_encode($consumerKey . ':' . $consumerSecret);
        $tokenUrl = $environment === 'sandbox'
            ? 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'
            : 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $tokenUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Basic ' . $auth],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['access_token'])) {
            throw new \Exception('Failed to get M-Pesa access token');
        }

        $accessToken = $response['access_token'];

        // Initiate STK Push
        $timestamp = date('YmdHis');
        $password = base64_encode($businessShortcode . $passkey . $timestamp);
        $processRequestUrl = $environment === 'sandbox'
            ? 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest'
            : 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $processRequestUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'BusinessShortCode' => $businessShortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => intval($amount),
                'PartyA' => $user->phone ?? '254700000000',
                'PartyB' => $businessShortcode,
                'PhoneNumber' => $user->phone ?? '254700000000',
                'CallBackURL' => route('user.wallet.payment-success', ['gateway' => 'mpesa', 'reference' => $reference]),
                'AccountReference' => $reference,
                'TransactionDesc' => 'Wallet Deposit',
            ]),
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $stkResponse = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($stkResponse['CheckoutRequestID'])) {
            throw new \Exception('Failed to initiate M-Pesa STK Push: ' . ($stkResponse['errorMessage'] ?? 'Unknown error'));
        }

        return [
            'success' => false,
            'requires_manual_entry' => true,
            'message' => 'Please enter your M-Pesa PIN to complete the payment',
            'external_reference' => $stkResponse['CheckoutRequestID'],
        ];
    }

    /**
     * Process Blockchain payment
     */
    private function processBlockchain($amount, $reference, $userId, Request $request = null)
    {
        $apiKey = Setting::get('blockchain_api_key', '');
        $xpub = Setting::get('blockchain_xpub', '');

        if (!$apiKey || !$xpub) {
            throw new \Exception('Blockchain credentials not configured');
        }

        $user = auth('web')->user();
        $callbackUrl = route('user.wallet.payment-success', ['gateway' => 'blockchain', 'reference' => $reference]);

        // Create a new payment address
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.blockchain.com/v3/payments',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'amount_satoshis' => intval($amount * 100000000), // Convert to satoshis
                'currency' => 'USD',
                'description' => 'Wallet Deposit',
                'long_channel_id' => $xpub,
                'notifications_url' => $callbackUrl,
                'metadata' => [
                    'reference' => $reference,
                    'user_id' => $userId,
                ],
            ]),
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['uri'])) {
            throw new \Exception('Failed to create Blockchain payment address');
        }

        return [
            'success' => false,
            'redirect_url' => $response['uri'],
            'external_reference' => $response['address'] ?? $reference,
        ];
    }

    /**
     * Process Binance payment
     */
    private function processBinance($amount, $reference, $userId, Request $request = null)
    {
        $apiKey = Setting::get('binance_api_key', '');
        $apiSecret = Setting::get('binance_api_secret', '');
        $merchantId = Setting::get('binance_merchant_id', '');

        if (!$apiKey || !$apiSecret || !$merchantId) {
            throw new \Exception('Binance credentials not configured');
        }

        $returnUrl = route('user.wallet.payment-success', ['gateway' => 'binance', 'reference' => $reference]);
        $cancelUrl = route('user.wallet.payment-cancel', ['gateway' => 'binance', 'reference' => $reference]);

        // Create order on Binance
        $timestamp = intval(microtime(true) * 1000);
        $payload = [
            'merchantId' => $merchantId,
            'subMerchantId' => '',
            'merchantTradeNo' => $reference,
            'orderId' => '',
            'totalFeeInUsd' => floatval($amount),
            'currency' => 'USD',
            'goods' => [
                [
                    'goodsType' => '02',
                    'goodsCategory' => '',
                    'referenceGoodsId' => '',
                    'goodsName' => 'Wallet Deposit',
                    'quantity' => 1,
                    'unitPrice' => floatval($amount),
                ],
            ],
            'buyer' => [
                'buyerName' => auth('web')->user()->name ?? 'Wallet Depositor',
                'buyerEmail' => auth('web')->user()->email ?? '',
                'buyerPhone' => auth('web')->user()->phone ?? '',
            ],
            'returnUrl' => $returnUrl,
            'cancelUrl' => $cancelUrl,
            'webhookUrl' => $returnUrl,
            'requestTime' => $timestamp,
        ];

        // Generate signature
        $signatureRawData = json_encode($payload);
        $signature = hash_hmac('sha512', $signatureRawData, $apiSecret);

        // Create payment link
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://pay.binance.com/web/createOrder',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'BinancePay-Timestamp: ' . $timestamp,
                'BinancePay-Nonce: ' . uniqid(),
                'BinancePay-Certificate-SN: ' . $apiKey,
                'BinancePay-Signature: ' . $signature,
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $signatureRawData,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (!isset($response['data']['checkoutUrl'])) {
            throw new \Exception('Failed to create Binance payment order: ' . ($response['message'] ?? 'Unknown error'));
        }

        return [
            'success' => false,
            'redirect_url' => $response['data']['checkoutUrl'],
            'external_reference' => $response['data']['prepayId'] ?? $reference,
        ];
    }

    /**
     * Make generic curl request
     */
    private function makeCurlRequest($method, $url, $data = [], $headers = [])
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers ?: ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => 30,
        ]);

        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $postData = is_array($data) 
                ? (strpos(implode('', $headers), 'application/json') !== false 
                    ? json_encode($data)
                    : http_build_query($data))
                : $data;
            
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Log all API responses for debugging
        Log::debug('Curl Request', [
            'method' => $method,
            'url' => $url,
            'http_code' => $httpCode,
            'error' => $error,
            'response' => $response,
        ]);

        if ($error) {
            Log::error('Curl Error', ['error' => $error, 'url' => $url]);
            return null;
        }

        if ($httpCode >= 400) {
            Log::warning('API Error Response', [
                'url' => $url,
                'http_code' => $httpCode,
                'response' => $response,
            ]);
            // Still return the response so we can see error details
            return json_decode($response, true);
        }

        return json_decode($response, true);
    }
}
