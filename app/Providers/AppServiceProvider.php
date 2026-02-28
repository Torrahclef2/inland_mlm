<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ColorService;
use App\Models\Setting;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share system colors with all views
        View::share('colors', ColorService::all());
        View::share('ColorService', ColorService::class);
        
        // Share all settings with all views
        View::share('settings', Setting::all()->keyBy('key'));
    }
}
