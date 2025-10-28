<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_settings');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $settings = [
            'general' => [
                'app_name' => config('app.name'),
                'app_url' => config('app.url'),
                'app_timezone' => config('app.timezone'),
                'app_locale' => config('app.locale'),
            ],
            'database' => [
                'db_connection' => config('database.default'),
                'db_host' => config('database.connections.' . config('database.default') . '.host'),
                'db_database' => config('database.connections.' . config('database.default') . '.database'),
            ],
            'mail' => [
                'mail_driver' => config('mail.default'),
                'mail_host' => config('mail.mailers.smtp.host'),
                'mail_port' => config('mail.mailers.smtp.port'),
                'mail_username' => config('mail.mailers.smtp.username'),
            ],
            'storage' => [
                'storage_driver' => config('filesystems.default'),
                'storage_path' => storage_path(),
                'public_path' => public_path(),
            ],
            'cache' => [
                'cache_driver' => config('cache.default'),
                'session_driver' => config('session.driver'),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'app_name' => 'required|string|max:100',
            'app_url' => 'required|url',
            'app_timezone' => 'required|string',
            'app_locale' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/APP_NAME=.*/', 'APP_NAME="' . $request->app_name . '"', $envContent);
            $envContent = preg_replace('/APP_URL=.*/', 'APP_URL=' . $request->app_url, $envContent);
            $envContent = preg_replace('/APP_TIMEZONE=.*/', 'APP_TIMEZONE=' . $request->app_timezone, $envContent);
            $envContent = preg_replace('/APP_LOCALE=.*/', 'APP_LOCALE=' . $request->app_locale, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return response()->json([
                'success' => true,
                'message' => 'General settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update database settings.
     */
    public function updateDatabase(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'db_connection' => 'required|string',
            'db_host' => 'required|string',
            'db_port' => 'required|integer',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=' . $request->db_connection, $envContent);
            $envContent = preg_replace('/DB_HOST=.*/', 'DB_HOST=' . $request->db_host, $envContent);
            $envContent = preg_replace('/DB_PORT=.*/', 'DB_PORT=' . $request->db_port, $envContent);
            $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=' . $request->db_database, $envContent);
            $envContent = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=' . $request->db_username, $envContent);
            $envContent = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=' . $request->db_password, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return response()->json([
                'success' => true,
                'message' => 'Database settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update mail settings.
     */
    public function updateMail(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'mail_driver' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/MAIL_MAILER=.*/', 'MAIL_MAILER=' . $request->mail_driver, $envContent);
            $envContent = preg_replace('/MAIL_HOST=.*/', 'MAIL_HOST=' . $request->mail_host, $envContent);
            $envContent = preg_replace('/MAIL_PORT=.*/', 'MAIL_PORT=' . $request->mail_port, $envContent);
            $envContent = preg_replace('/MAIL_USERNAME=.*/', 'MAIL_USERNAME=' . $request->mail_username, $envContent);
            $envContent = preg_replace('/MAIL_PASSWORD=.*/', 'MAIL_PASSWORD=' . $request->mail_password, $envContent);
            $envContent = preg_replace('/MAIL_ENCRYPTION=.*/', 'MAIL_ENCRYPTION=' . $request->mail_encryption, $envContent);
            $envContent = preg_replace('/MAIL_FROM_ADDRESS=.*/', 'MAIL_FROM_ADDRESS=' . $request->mail_from_address, $envContent);
            $envContent = preg_replace('/MAIL_FROM_NAME=.*/', 'MAIL_FROM_NAME="' . $request->mail_from_name . '"', $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return response()->json([
                'success' => true,
                'message' => 'Mail settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update storage settings.
     */
    public function updateStorage(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'storage_driver' => 'required|string',
            'storage_path' => 'required|string',
            'public_path' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/FILESYSTEM_DISK=.*/', 'FILESYSTEM_DISK=' . $request->storage_driver, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return response()->json([
                'success' => true,
                'message' => 'Storage settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update cache settings.
     */
    public function updateCache(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'cache_driver' => 'required|string',
            'session_driver' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/CACHE_STORE=.*/', 'CACHE_STORE=' . $request->cache_driver, $envContent);
            $envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER=' . $request->session_driver, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return response()->json([
                'success' => true,
                'message' => 'Cache settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear application cache.
     */
    public function clearCache(): JsonResponse
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing cache: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Optimize application.
     */
    public function optimize(): JsonResponse
    {
        try {
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');

            return response()->json([
                'success' => true,
                'message' => 'Application optimized successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error optimizing application: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system information.
     */
    public function systemInfo(): JsonResponse
    {
        $info = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'server_os' => PHP_OS,
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'disk_space' => $this->getDiskSpace(),
            'database_size' => $this->getDatabaseSize(),
        ];

        return response()->json([
            'success' => true,
            'data' => $info
        ]);
    }

    /**
     * Get disk space information.
     */
    private function getDiskSpace()
    {
        $total = disk_total_space(storage_path());
        $free = disk_free_space(storage_path());
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percentage' => round(($used / $total) * 100, 2),
        ];
    }

    /**
     * Get database size.
     */
    private function getDatabaseSize()
    {
        try {
            $database = config('database.connections.' . config('database.default'));
            
            if ($database['driver'] === 'sqlite') {
                $path = $database['database'];
                if (File::exists($path)) {
                    return $this->formatBytes(File::size($path));
                }
            }
            
            return 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Format bytes to human readable format.
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Test email configuration.
     */
    public function testEmail(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Send test email
            \Mail::raw('This is a test email from your business management system.', function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Test Email');
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error sending test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test database connection.
     */
    public function testDatabase(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            
            return response()->json([
                'success' => true,
                'message' => 'Database connection successful'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database connection error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export settings.
     */
    public function export(): JsonResponse
    {
        $settings = [
            'general' => [
                'app_name' => config('app.name'),
                'app_url' => config('app.url'),
                'app_timezone' => config('app.timezone'),
                'app_locale' => config('app.locale'),
            ],
            'database' => [
                'db_connection' => config('database.default'),
                'db_host' => config('database.connections.' . config('database.default') . '.host'),
                'db_database' => config('database.connections.' . config('database.default') . '.database'),
            ],
            'mail' => [
                'mail_driver' => config('mail.default'),
                'mail_host' => config('mail.mailers.smtp.host'),
                'mail_port' => config('mail.mailers.smtp.port'),
                'mail_username' => config('mail.mailers.smtp.username'),
            ],
        ];

        $filename = 'settings_' . date('Y-m-d_H-i-s') . '.json';
        
        $headers = [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->json($settings, 200, $headers);
    }

    /**
     * Import settings.
     */
    public function import(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'settings_file' => 'required|file|mimes:json',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $content = File::get($request->file('settings_file')->getPathname());
            $settings = json_decode($content, true);

            // Update settings based on imported data
            if (isset($settings['general'])) {
                $this->updateGeneralSettings($settings['general']);
            }

            if (isset($settings['database'])) {
                $this->updateDatabaseSettings($settings['database']);
            }

            if (isset($settings['mail'])) {
                $this->updateMailSettings($settings['mail']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Settings imported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update general settings from import.
     */
    private function updateGeneralSettings($settings)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);
        
        foreach ($settings as $key => $value) {
            $envKey = strtoupper($key);
            $envContent = preg_replace("/{$envKey}=.*/", "{$envKey}=\"{$value}\"", $envContent);
        }
        
        File::put($envPath, $envContent);
    }

    /**
     * Update database settings from import.
     */
    private function updateDatabaseSettings($settings)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);
        
        foreach ($settings as $key => $value) {
            $envKey = 'DB_' . strtoupper($key);
            $envContent = preg_replace("/{$envKey}=.*/", "{$envKey}={$value}", $envContent);
        }
        
        File::put($envPath, $envContent);
    }

    /**
     * Update mail settings from import.
     */
    private function updateMailSettings($settings)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);
        
        foreach ($settings as $key => $value) {
            $envKey = 'MAIL_' . strtoupper($key);
            $envContent = preg_replace("/{$envKey}=.*/", "{$envKey}={$value}", $envContent);
        }
        
        File::put($envPath, $envContent);
    }
}