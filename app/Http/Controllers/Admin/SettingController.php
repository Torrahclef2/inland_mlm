<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Currency;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display settings overview/dashboard
     */
    public function settingsOverview()
    {
        $settings = Setting::all()->keyBy('key');
        $currencies = Currency::all();
        $defaultCurrency = Currency::where('is_default', true)->first();
        return view('admin.settings.overview', compact('settings', 'currencies', 'defaultCurrency'));
    }

    /**
     * Display system settings page (KYC, Withdrawal, Colors)
     */
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update system settings (KYC, Withdrawal, Colors)
     */
    public function update(Request $request)
    {
        $request->validate([
            'kyc_enforcement' => 'required|boolean',
            'minimum_withdrawal' => 'required|integer|min:1',
            'primary_color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'secondary_color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'accent_color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'success_color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
        ]);

        Setting::set('kyc_enforcement', $request->kyc_enforcement ? 'true' : 'false', 'boolean');
        Setting::set('minimum_withdrawal', $request->minimum_withdrawal, 'integer');
        
        // Update colors if provided
        if ($request->filled('primary_color')) {
            Setting::set('primary_color', $request->primary_color, 'string');
        }
        if ($request->filled('secondary_color')) {
            Setting::set('secondary_color', $request->secondary_color, 'string');
        }
        if ($request->filled('accent_color')) {
            Setting::set('accent_color', $request->accent_color, 'string');
        }
        if ($request->filled('success_color')) {
            Setting::set('success_color', $request->success_color, 'string');
        }

        // Clear cache to reload colors
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Settings updated successfully!');
    }

    /**
     * Display website settings page
     */
    public function websiteSettings()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.website', compact('settings'));
    }

    /**
     * Update website settings
     */
    public function updateWebsite(Request $request)
    {
        $request->validate([
            'sitename' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'site_keywords' => 'nullable|string|max:500',
            'site_email' => 'required|email',
            'site_phone' => 'nullable|string|max:20',
            'site_whatsapp' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:255',
            'site_address2' => 'nullable|string|max:255',
            'social_facebook' => 'nullable|url',
            'social_twitter' => 'nullable|url',
            'social_instagram' => 'nullable|url',
            'social_linkedin' => 'nullable|url',
            'social_youtube' => 'nullable|url',
            'social_telegram' => 'nullable|url',
            'footer_text' => 'nullable|string',
            'footer_links' => 'nullable|json',
            'site_logo' => 'nullable|image|mimes:jpeg,png,gif,webp|max:5120',
            'site_favicon' => 'nullable|mimes:png,ico,jpg,jpeg,webp|max:1024',
        ]);

        // Create uploads/logo directory if it doesn't exist
        $uploadDir = public_path('uploads/logo');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $filename = 'logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            Setting::set('site_logo', 'uploads/logo/' . $filename, 'string');
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon')) {
            $file = $request->file('site_favicon');
            $filename = 'favicon-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            Setting::set('site_favicon', 'uploads/logo/' . $filename, 'string');
        }

        // Update other settings
        foreach ($request->except('_token', 'site_logo', 'site_favicon') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Website settings updated successfully!');
    }

    /**
     * Display currency settings page
     */
    public function currencySettings()
    {
        $currencies = Currency::all();
        $defaultCurrency = Currency::where('is_default', true)->first();
        return view('admin.settings.currencies', compact('currencies', 'defaultCurrency'));
    }

    /**
     * Store new currency
     */
    public function storeCurrency(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:3|unique:currencies,code',
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:3',
            'exchange_rate' => 'required|numeric|min:0.0001',
            'is_active' => 'nullable|boolean',
        ]);

        Currency::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'symbol' => $request->symbol,
            'exchange_rate' => $request->exchange_rate,
            'is_active' => $request->filled('is_active'),
        ]);

        return back()->with('success', 'Currency added successfully!');
    }

    /**
     * Update default currency
     */
    public function updateDefaultCurrency(Request $request)
    {
        $request->validate([
            'default_currency_id' => 'required|exists:currencies,id',
        ]);

        // Reset all currencies to non-default
        Currency::query()->update(['is_default' => false]);

        // Set selected currency as default
        Currency::find($request->default_currency_id)->update(['is_default' => true]);

        return back()->with('success', 'Default currency updated successfully!');
    }

    /**
     * Display landing page settings
     */
    public function landingPageSettings()
    {
        $settings = Setting::all()->keyBy('key');
        
        // Decode JSON settings
        $decodedSettings = [];
        foreach ($settings as $key => $setting) {
            if (in_array($key, ['features_items', 'howitworks_steps', 'testimonials_items', 'footer_links'])) {
                $decodedSettings[$key] = json_decode($setting->value, true) ?? [];
            } else {
                $decodedSettings[$key] = $setting->value ?? '';
            }
        }
        
        return view('admin.settings.landing-page', compact('settings', 'decodedSettings'));
    }

    /**
     * Update hero section
     */
    public function updateHero(Request $request)
    {
        $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'hero_button_text' => 'nullable|string|max:100',
            'hero_button_url' => 'nullable|url',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Hero section updated successfully!');
    }

    /**
     * Update features section
     */
    public function updateFeatures(Request $request)
    {
        $request->validate([
            'features_title' => 'nullable|string|max:255',
            'features_description' => 'nullable|string|max:500',
            'features_items' => 'nullable|json',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Features section updated successfully!');
    }

    /**
     * Update how it works section
     */
    public function updateHowItWorks(Request $request)
    {
        $request->validate([
            'howitworks_title' => 'nullable|string|max:255',
            'howitworks_description' => 'nullable|string|max:500',
            'howitworks_steps' => 'nullable|json',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'How It Works section updated successfully!');
    }

    /**
     * Update CTA section
     */
    public function updateCTA(Request $request)
    {
        $request->validate([
            'cta_title' => 'nullable|string|max:255',
            'cta_description' => 'nullable|string|max:500',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_url' => 'nullable|url',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'CTA section updated successfully!');
    }

    /**
     * Update testimonials section
     */
    public function updateTestimonials(Request $request)
    {
        $request->validate([
            'testimonials_title' => 'nullable|string|max:255',
            'testimonials_description' => 'nullable|string|max:500',
            'testimonials_items' => 'nullable|json',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value, 'string');
        }

        // Clear cache to reload settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Testimonials section updated successfully!');
    }
}
