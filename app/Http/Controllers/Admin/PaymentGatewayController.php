<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    /**
     * Display payment gateways index page
     */
    public function index()
    {
        $gateways = [
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'bi-paypal',
                'description' => 'Accept payments via PayPal',
                'enabled' => Setting::get('paypal_enabled', false),
            ],
            'stripe' => [
                'name' => 'Stripe',
                'icon' => 'bi-credit-card-2-front',
                'description' => 'Accept card payments via Stripe',
                'enabled' => Setting::get('stripe_enabled', false),
            ],
            'paystack' => [
                'name' => 'Paystack',
                'icon' => 'bi-credit-card',
                'description' => 'Accept payments via Paystack',
                'enabled' => Setting::get('paystack_enabled', false),
            ],
            'flutterwave' => [
                'name' => 'Flutterwave',
                'icon' => 'bi-credit-card',
                'description' => 'Accept payments via Flutterwave',
                'enabled' => Setting::get('flutterwave_enabled', false),
            ],
            'payu' => [
                'name' => 'PayU',
                'icon' => 'bi-credit-card',
                'description' => 'Accept payments via PayU',
                'enabled' => Setting::get('payu_enabled', false),
            ],
            'mpesa' => [
                'name' => 'M-Pesa',
                'icon' => 'bi-phone',
                'description' => 'Accept mobile money via M-Pesa',
                'enabled' => Setting::get('mpesa_enabled', false),
            ],
            'blockchain' => [
                'name' => 'Blockchain',
                'icon' => 'bi-shield-lock',
                'description' => 'Accept cryptocurrency via Blockchain',
                'enabled' => Setting::get('blockchain_enabled', false),
            ],
            'binance' => [
                'name' => 'Binance',
                'icon' => 'bi-coin',
                'description' => 'Accept cryptocurrency payments via Binance',
                'enabled' => Setting::get('binance_enabled', false),
            ],
        ];

        return view('admin.payment-gateways.index', compact('gateways'));
    }

    /**
     * Show PayPal configuration page
     */
    public function paypal()
    {
        $data = [
            'enabled' => Setting::get('paypal_enabled', false),
            'client_id' => Setting::get('paypal_client_id', ''),
            'client_secret' => Setting::get('paypal_client_secret', ''),
            'mode' => Setting::get('paypal_mode', 'sandbox'), // sandbox or live
        ];

        return view('admin.payment-gateways.paypal', compact('data'));
    }

    /**
     * Update PayPal configuration
     */
    public function updatePaypal(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'client_id' => 'required_if:enabled,on|string|nullable',
            'client_secret' => 'required_if:enabled,on|string|nullable',
            'mode' => 'required_if:enabled,on|in:sandbox,live|nullable',
        ]);

        Setting::set('paypal_enabled', $request->has('enabled') && $request->get('enabled') === '1', 'boolean');
        Setting::set('paypal_client_id', $validated['client_id'] ?? '');
        Setting::set('paypal_client_secret', $validated['client_secret'] ?? '');
        Setting::set('paypal_mode', $validated['mode'] ?? 'sandbox');

        return redirect()->route('admin.payment-gateways.paypal')
            ->with('success', 'PayPal configuration updated successfully!');
    }

    /**
     * Show Paystack configuration page
     */
    public function paystack()
    {
        $data = [
            'enabled' => Setting::get('paystack_enabled', false),
            'public_key' => Setting::get('paystack_public_key', ''),
            'secret_key' => Setting::get('paystack_secret_key', ''),
        ];

        return view('admin.payment-gateways.paystack', compact('data'));
    }

    /**
     * Update Paystack configuration
     */
    public function updatePaystack(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'public_key' => 'required_if:enabled,on|nullable|string',
            'secret_key' => 'required_if:enabled,on|nullable|string',
        ]);

        Setting::set('paystack_enabled', $request->has('enabled'), 'boolean');
        Setting::set('paystack_public_key', $validated['public_key'] ?? '');
        Setting::set('paystack_secret_key', $validated['secret_key'] ?? '');

        return redirect()->route('admin.payment-gateways.paystack')
            ->with('success', 'Paystack configuration updated successfully!');
    }

    /**
     * Show Flutterwave configuration page
     */
    public function flutterwave()
    {
        $data = [
            'enabled' => Setting::get('flutterwave_enabled', false),
            'public_key' => Setting::get('flutterwave_public_key', ''),
            'secret_key' => Setting::get('flutterwave_secret_key', ''),
        ];

        return view('admin.payment-gateways.flutterwave', compact('data'));
    }

    /**
     * Update Flutterwave configuration
     */
    public function updateFlutterwave(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'public_key' => 'required_if:enabled,on|nullable|string',
            'secret_key' => 'required_if:enabled,on|nullable|string',
        ]);

        Setting::set('flutterwave_enabled', $request->has('enabled'), 'boolean');
        Setting::set('flutterwave_public_key', $validated['public_key'] ?? '');
        Setting::set('flutterwave_secret_key', $validated['secret_key'] ?? '');

        return redirect()->route('admin.payment-gateways.flutterwave')
            ->with('success', 'Flutterwave configuration updated successfully!');
    }

    /**
     * Show Binance configuration page
     */
    public function binance()
    {
        $data = [
            'enabled' => Setting::get('binance_enabled', false),
            'api_key' => Setting::get('binance_api_key', ''),
            'api_secret' => Setting::get('binance_api_secret', ''),
            'merchant_id' => Setting::get('binance_merchant_id', ''),
        ];

        return view('admin.payment-gateways.binance', compact('data'));
    }

    /**
     * Update Binance configuration
     */
    public function updateBinance(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'api_key' => 'required_if:enabled,on|nullable|string',
            'api_secret' => 'required_if:enabled,on|nullable|string',
            'merchant_id' => 'required_if:enabled,on|nullable|string',
        ]);

        Setting::set('binance_enabled', $request->has('enabled'), 'boolean');
        Setting::set('binance_api_key', $validated['api_key'] ?? '');
        Setting::set('binance_api_secret', $validated['api_secret'] ?? '');
        Setting::set('binance_merchant_id', $validated['merchant_id'] ?? '');

        return redirect()->route('admin.payment-gateways.binance')
            ->with('success', 'Binance configuration updated successfully!');
    }

    /**
     * Show Stripe configuration page
     */
    public function stripe()
    {
        $data = [
            'enabled' => Setting::get('stripe_enabled', false),
            'public_key' => Setting::get('stripe_public_key', ''),
            'secret_key' => Setting::get('stripe_secret_key', ''),
            'webhook_secret' => Setting::get('stripe_webhook_secret', ''),
        ];

        return view('admin.payment-gateways.stripe', compact('data'));
    }

    /**
     * Update Stripe configuration
     */
    public function updateStripe(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'public_key' => 'required_if:enabled,on|nullable|string',
            'secret_key' => 'required_if:enabled,on|nullable|string',
            'webhook_secret' => 'required_if:enabled,on|nullable|string',
        ]);

        Setting::set('stripe_enabled', $request->has('enabled'), 'boolean');
        Setting::set('stripe_public_key', $validated['public_key'] ?? '');
        Setting::set('stripe_secret_key', $validated['secret_key'] ?? '');
        Setting::set('stripe_webhook_secret', $validated['webhook_secret'] ?? '');

        return redirect()->route('admin.payment-gateways.stripe')
            ->with('success', 'Stripe configuration updated successfully!');
    }

    /**
     * Show Blockchain configuration page
     */
    public function blockchain()
    {
        $data = [
            'enabled' => Setting::get('blockchain_enabled', false),
            'api_key' => Setting::get('blockchain_api_key', ''),
            'xpub' => Setting::get('blockchain_xpub', ''),
            'webhook_url' => Setting::get('blockchain_webhook_url', ''),
        ];

        return view('admin.payment-gateways.blockchain', compact('data'));
    }

    /**
     * Update Blockchain configuration
     */
    public function updateBlockchain(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'api_key' => 'required_if:enabled,on|nullable|string',
            'xpub' => 'required_if:enabled,on|nullable|string',
            'webhook_url' => 'required_if:enabled,on|nullable|url',
        ]);

        Setting::set('blockchain_enabled', $request->has('enabled'), 'boolean');
        Setting::set('blockchain_api_key', $validated['api_key'] ?? '');
        Setting::set('blockchain_xpub', $validated['xpub'] ?? '');
        Setting::set('blockchain_webhook_url', $validated['webhook_url'] ?? '');

        return redirect()->route('admin.payment-gateways.blockchain')
            ->with('success', 'Blockchain configuration updated successfully!');
    }

    /**
     * Show PayU configuration page
     */
    public function payu()
    {
        $data = [
            'enabled' => Setting::get('payu_enabled', false),
            'merchant_key' => Setting::get('payu_merchant_key', ''),
            'merchant_salt' => Setting::get('payu_merchant_salt', ''),
            'mode' => Setting::get('payu_mode', 'test'), // test or production
        ];

        return view('admin.payment-gateways.payu', compact('data'));
    }

    /**
     * Update PayU configuration
     */
    public function updatePayu(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'merchant_key' => 'required_if:enabled,on|nullable|string',
            'merchant_salt' => 'required_if:enabled,on|nullable|string',
            'mode' => 'required_if:enabled,on|nullable|in:test,production',
        ]);

        Setting::set('payu_enabled', $request->has('enabled'), 'boolean');
        Setting::set('payu_merchant_key', $validated['merchant_key'] ?? '');
        Setting::set('payu_merchant_salt', $validated['merchant_salt'] ?? '');
        Setting::set('payu_mode', $validated['mode'] ?? 'test');

        return redirect()->route('admin.payment-gateways.payu')
            ->with('success', 'PayU configuration updated successfully!');
    }

    /**
     * Show M-Pesa configuration page
     */
    public function mpesa()
    {
        $data = [
            'enabled' => Setting::get('mpesa_enabled', false),
            'consumer_key' => Setting::get('mpesa_consumer_key', ''),
            'consumer_secret' => Setting::get('mpesa_consumer_secret', ''),
            'business_shortcode' => Setting::get('mpesa_business_shortcode', ''),
            'passkey' => Setting::get('mpesa_passkey', ''),
            'environment' => Setting::get('mpesa_environment', 'sandbox'), // sandbox or production
        ];

        return view('admin.payment-gateways.mpesa', compact('data'));
    }

    /**
     * Update M-Pesa configuration
     */
    public function updateMpesa(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'nullable',
            'consumer_key' => 'required_if:enabled,on|nullable|string',
            'consumer_secret' => 'required_if:enabled,on|nullable|string',
            'business_shortcode' => 'required_if:enabled,on|nullable|string',
            'passkey' => 'required_if:enabled,on|nullable|string',
            'environment' => 'required_if:enabled,on|nullable|in:sandbox,production',
        ]);

        Setting::set('mpesa_enabled', $request->has('enabled'), 'boolean');
        Setting::set('mpesa_consumer_key', $validated['consumer_key'] ?? '');
        Setting::set('mpesa_consumer_secret', $validated['consumer_secret'] ?? '');
        Setting::set('mpesa_business_shortcode', $validated['business_shortcode'] ?? '');
        Setting::set('mpesa_passkey', $validated['passkey'] ?? '');
        Setting::set('mpesa_environment', $validated['environment'] ?? 'sandbox');

        return redirect()->route('admin.payment-gateways.mpesa')
            ->with('success', 'M-Pesa configuration updated successfully!');
    }
}

