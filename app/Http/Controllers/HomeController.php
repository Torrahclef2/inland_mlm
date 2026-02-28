<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\HomepageSection;
use App\Models\Setting;
use App\Models\Package;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function page($slug = 'home')
    {
        $page = Page::getBySlug($slug);
        
        if (!$page) {
            abort(404);
        }

        // For homepage, fetch all active sections ordered by display order
        $sections = [];
        if ($slug === 'home') {
            $sections = HomepageSection::where('is_active', true)->orderBy('order')->get();
        }

        // Fetch landing page settings
        $settings = [];
        if ($slug === 'home') {
            $settingsData = Setting::all()->keyBy('key');
            
            // Helper function to safely get setting value
            $getSetting = function($key, $default = null) use ($settingsData) {
                return $settingsData->has($key) ? $settingsData->get($key)->value : $default;
            };
            
            // Helper function to safely get and decode JSON setting
            $getJsonSetting = function($key) use ($getSetting) {
                $value = $getSetting($key, '[]');
                return json_decode($value, true) ?? [];
            };
            
            // Decode JSON settings
            $settings = [
                'hero_title' => $getSetting('hero_title'),
                'hero_subtitle' => $getSetting('hero_subtitle'),
                'hero_button_text' => $getSetting('hero_button_text'),
                'hero_button_url' => $getSetting('hero_button_url'),
                'features_title' => $getSetting('features_title'),
                'features_description' => $getSetting('features_description'),
                'features_items' => $getJsonSetting('features_items'),
                'howitworks_title' => $getSetting('howitworks_title'),
                'howitworks_description' => $getSetting('howitworks_description'),
                'howitworks_steps' => $getJsonSetting('howitworks_steps'),
                'cta_title' => $getSetting('cta_title'),
                'cta_description' => $getSetting('cta_description'),
                'cta_button_text' => $getSetting('cta_button_text'),
                'cta_button_url' => $getSetting('cta_button_url'),
                'testimonials_title' => $getSetting('testimonials_title'),
                'testimonials_description' => $getSetting('testimonials_description'),
                'testimonials_items' => $getJsonSetting('testimonials_items'),
            ];
        }

        // Fetch active packages for all pages (especially home)
        $packages = Package::where('is_active', true)->orderBy('created_at')->get();

        return view('frontend.page', compact('page', 'sections', 'settings', 'packages'));
    }
}
