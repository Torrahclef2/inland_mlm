<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if app is already installed
        if ($this->isInstalled()) {
            return $next($request);
        }

        // Allow installer routes
        if ($request->is('install*') || $request->is('api/install*')) {
            return $next($request);
        }

        // Redirect to installer
        return redirect()->route('install.welcome');
    }

    /**
     * Check if the application is already installed
     */
    private function isInstalled(): bool
    {
        // Check if .env file exists
        if (!file_exists(base_path('.env'))) {
            return false;
        }

        // Check if database is configured and migrations are done
        try {
            // Try to check if migrations table exists by querying users table
            \DB::table('users')->count();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
