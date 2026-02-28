<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Package;
use App\Models\Admin;

class InstallerController extends Controller
{
    /**
     * Show the welcome/requirements step
     */
    public function welcome()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        $requirements = $this->checkRequirements();

        return view('installer.welcome', compact('requirements'));
    }

    /**
     * Show the configuration step
     */
    public function configuration()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.configuration');
    }

    /**
     * Save environment configuration
     */
    public function saveConfiguration(Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
            'db_connection' => 'required|in:mysql,sqlite',
            'db_host' => 'required_if:db_connection,mysql|string',
            'db_port' => 'required_if:db_connection,mysql|numeric',
            'db_database' => 'required|string',
            'db_username' => 'required_if:db_connection,mysql|string',
            'db_password' => 'nullable|string',
            'app_debug' => 'nullable|boolean',
        ]);

        try {
            // Create/Update .env file
            $this->updateEnvFile($validated);

            // Test database connection
            $this->testDatabaseConnection($validated);

            return redirect()->route('install.database')->with('success', 'Configuration saved successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Configuration error: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the database migration step
     */
    public function database()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.database');
    }

    /**
     * Run database migrations
     */
    public function runMigrations()
    {
        if ($this->isInstalled()) {
            return response()->json(['error' => 'Application already installed'], 403);
        }

        try {
            // Run migrations
            Artisan::call('migrate', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database migrations completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Migration error: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Show the seeding step
     */
    public function seeding()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.seeding');
    }

    /**
     * Run database seeders
     */
    public function runSeeding(Request $request)
    {
        if ($this->isInstalled()) {
            return response()->json(['error' => 'Application already installed'], 403);
        }

        try {
            // Run basic seeding first
            Artisan::call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);

            // Run demo data seeding if requested
            $includeDemo = $request->boolean('include_demo', false);
            if ($includeDemo) {
                Artisan::call('db:seed', ['--class' => 'DemoDataSeeder', '--force' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Database seeding completed successfully',
                'demo_loaded' => $includeDemo,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Seeding error: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Show the admin setup step
     */
    public function admin()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.admin');
    }

    /**
     * Create admin account
     */
    public function createAdmin(Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        $validated = $request->validate([
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:admins,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        try {
            // Create admin
            $admin = Admin::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'is_active' => true,
            ]);

            return redirect()->route('install.completion')->with('success', 'Admin account created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create admin: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the completion step
     */
    public function completion()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.completion');
    }

    /**
     * Finalize installation
     */
    public function finalize()
    {
        if ($this->isInstalled()) {
            return response()->json(['error' => 'Application already installed'], 403);
        }

        try {
            // Generate app key if not already set
            if (!config('app.key')) {
                Artisan::call('key:generate', ['--force' => true]);
            }

            // Create installation marker
            $this->markAsInstalled();

            // Clear caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            return response()->json([
                'success' => true,
                'message' => 'Installation completed successfully!',
                'redirect' => '/'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Finalization error: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Check system requirements
     */
    private function checkRequirements(): array
    {
        return [
            'php_version' => [
                'required' => '8.1',
                'current' => PHP_VERSION,
                'satisfied' => version_compare(PHP_VERSION, '8.1', '>='),
            ],
            'extensions' => [
                'curl' => [
                    'required' => true,
                    'installed' => extension_loaded('curl'),
                ],
                'pdo' => [
                    'required' => true,
                    'installed' => extension_loaded('pdo'),
                ],
                'mbstring' => [
                    'required' => true,
                    'installed' => extension_loaded('mbstring'),
                ],
                'json' => [
                    'required' => true,
                    'installed' => extension_loaded('json'),
                ],
                'openssl' => [
                    'required' => true,
                    'installed' => extension_loaded('openssl'),
                ],
            ],
            'directories' => [
                'storage' => [
                    'required' => true,
                    'writable' => is_writable(storage_path()),
                    'path' => storage_path(),
                ],
                'bootstrap/cache' => [
                    'required' => true,
                    'writable' => is_writable(bootstrap_path('cache')),
                    'path' => bootstrap_path('cache'),
                ],
            ],
        ];
    }

    /**
     * Test database connection
     */
    private function testDatabaseConnection(array $config): void
    {
        if ($config['db_connection'] === 'mysql') {
            try {
                \DB::connection('mysql')->getPdo();
            } catch (\Exception $e) {
                throw new \Exception('Cannot connect to database: ' . $e->getMessage());
            }
        }
    }

    /**
     * Update .env file with configuration
     */
    private function updateEnvFile(array $config): void
    {
        $envPath = base_path('.env');
        $envExamplePath = base_path('.env.example');

        // Copy .env.example to .env if it doesn't exist
        if (!file_exists($envPath)) {
            if (file_exists($envExamplePath)) {
                copy($envExamplePath, $envPath);
            } else {
                file_put_contents($envPath, '');
            }
        }

        // Read current .env
        $env = file_get_contents($envPath);

        // Update or add configuration
        $updates = [
            'APP_NAME' => $config['app_name'],
            'APP_URL' => $config['app_url'],
            'APP_DEBUG' => $config['app_debug'] ? 'true' : 'false',
            'DB_CONNECTION' => $config['db_connection'],
        ];

        if ($config['db_connection'] === 'mysql') {
            $updates['DB_HOST'] = $config['db_host'];
            $updates['DB_PORT'] = $config['db_port'];
            $updates['DB_DATABASE'] = $config['db_database'];
            $updates['DB_USERNAME'] = $config['db_username'];
            $updates['DB_PASSWORD'] = $config['db_password'] ?? '';
        } else {
            $updates['DB_DATABASE'] = $config['db_database'];
        }

        foreach ($updates as $key => $value) {
            if (strpos($env, $key . '=') !== false) {
                $env = preg_replace('/^' . $key . '=.*/m', $key . '=' . $value, $env);
            } else {
                $env .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envPath, $env);

        // Reload config
        \Illuminate\Foundation\AliasLoader::getInstance()->alias('Config', \Illuminate\Support\Facades\Config::class);
    }

    /**
     * Check if application is installed
     */
    private function isInstalled(): bool
    {
        if (!file_exists(base_path('.env'))) {
            return false;
        }

        try {
            \DB::table('users')->limit(1)->get();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Mark application as installed
     */
    private function markAsInstalled(): void
    {
        // Create a marker file
        file_put_contents(storage_path('app/installed'), date('Y-m-d H:i:s'));
    }
}
