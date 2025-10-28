<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_settings');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = [
            'general' => [
                'title' => 'Paramètres Généraux',
                'description' => 'Configuration générale de l\'application',
                'settings' => [
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
                    'app_timezone' => config('app.timezone'),
                    'app_locale' => config('app.locale'),
                ]
            ],
            'database' => [
                'title' => 'Base de Données',
                'description' => 'Configuration de la base de données',
                'settings' => [
            'db_connection' => config('database.default'),
                    'db_host' => config('database.connections.' . config('database.default') . '.host'),
                    'db_database' => config('database.connections.' . config('database.default') . '.database'),
                ]
            ],
            'mail' => [
                'title' => 'Configuration Email',
                'description' => 'Paramètres d\'envoi d\'emails',
                'settings' => [
            'mail_driver' => config('mail.default'),
                    'mail_host' => config('mail.mailers.smtp.host'),
                    'mail_port' => config('mail.mailers.smtp.port'),
                    'mail_username' => config('mail.mailers.smtp.username'),
                ]
            ],
            'storage' => [
                'title' => 'Stockage',
                'description' => 'Configuration du stockage des fichiers',
                'settings' => [
                    'storage_driver' => config('filesystems.default'),
                    'storage_path' => storage_path(),
                    'public_path' => public_path(),
                ]
            ],
            'cache' => [
                'title' => 'Cache',
                'description' => 'Configuration du cache',
                'settings' => [
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
                ]
            ],
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:100',
            'app_url' => 'required|url',
            'app_timezone' => 'required|string',
            'app_locale' => 'required|string',
        ]);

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

            return redirect()->back()
                ->with('success', 'Paramètres généraux mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Update database settings.
     */
    public function updateDatabase(Request $request)
    {
        $request->validate([
            'db_connection' => 'required|string',
            'db_host' => 'required|string',
            'db_port' => 'required|integer',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
        ]);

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

            return redirect()->back()
                ->with('success', 'Paramètres de base de données mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Update mail settings.
     */
    public function updateMail(Request $request)
    {
        $request->validate([
            'mail_driver' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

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

            return redirect()->back()
                ->with('success', 'Paramètres email mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Update storage settings.
     */
    public function updateStorage(Request $request)
    {
        $request->validate([
            'storage_driver' => 'required|string',
            'storage_path' => 'required|string',
            'public_path' => 'required|string',
        ]);

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/FILESYSTEM_DISK=.*/', 'FILESYSTEM_DISK=' . $request->storage_driver, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return redirect()->back()
                ->with('success', 'Paramètres de stockage mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Update cache settings.
     */
    public function updateCache(Request $request)
    {
        $request->validate([
            'cache_driver' => 'required|string',
            'session_driver' => 'required|string',
        ]);

        try {
            // Update .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            
            $envContent = preg_replace('/CACHE_STORE=.*/', 'CACHE_STORE=' . $request->cache_driver, $envContent);
            $envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER=' . $request->session_driver, $envContent);
            
            File::put($envPath, $envContent);

            // Clear config cache
            Artisan::call('config:clear');

            return redirect()->back()
                ->with('success', 'Paramètres de cache mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Clear application cache.
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            return redirect()->back()
                ->with('success', 'Cache vidé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du vidage du cache: ' . $e->getMessage());
        }
    }

    /**
     * Optimize application.
     */
    public function optimize()
    {
        try {
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');

            return redirect()->back()
                ->with('success', 'Application optimisée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'optimisation: ' . $e->getMessage());
        }
    }

    /**
     * Get system information.
     */
    public function systemInfo()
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
    public function testEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            // Send test email
            \Mail::raw('This is a test email from your business management system.', function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Test Email');
            });

            return redirect()->back()
                ->with('success', 'Email de test envoyé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }
    }

    /**
     * Test database connection.
     */
    public function testDatabase()
    {
        try {
            DB::connection()->getPdo();
            
            return redirect()->back()
                ->with('success', 'Connexion à la base de données réussie.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur de connexion à la base de données: ' . $e->getMessage());
        }
    }

    /**
     * Export settings.
     */
    public function export()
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
    public function import(Request $request)
    {
        $request->validate([
            'settings_file' => 'required|file|mimes:json',
        ]);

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

            return redirect()->back()
                ->with('success', 'Paramètres importés avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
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

    /**
     * API index for settings.
     */
    public function apiIndex()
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
}