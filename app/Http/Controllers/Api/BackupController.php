<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_backups');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $backups = $this->getBackups();
        
        // Filter backups if search is provided
        if ($request->filled('search')) {
            $search = $request->search;
            $backups = $backups->filter(function ($backup) use ($search) {
                return str_contains(strtolower($backup['name']), strtolower($search));
            });
        }

        // Sort by date (newest first)
        $backups = $backups->sortByDesc('date');

        // Paginate manually
        $perPage = $request->get('per_page', 20);
        $currentPage = $request->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedBackups = $backups->slice($offset, $perPage);
        
        $total = $backups->count();
        $lastPage = ceil($total / $perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'backups' => $paginatedBackups->values(),
                'pagination' => [
                    'current_page' => $currentPage,
                    'last_page' => $lastPage,
                    'per_page' => $perPage,
                    'total' => $total,
                ]
            ]
        ]);
    }

    /**
     * Create a new backup.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'type' => 'required|in:database,files,full',
            'name' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $type = $request->type;
            $name = $request->name ?: 'backup_' . date('Y-m-d_H-i-s');
            
            $backupPath = $this->createBackup($type, $name);

            return response()->json([
                'success' => true,
                'message' => "Backup '{$name}' created successfully",
                'data' => [
                    'path' => $backupPath,
                    'type' => $type,
                    'name' => $name,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download a backup.
     */
    public function download($filename): JsonResponse
    {
        try {
            $backupPath = storage_path('app/backups/' . $filename);
            
            if (!File::exists($backupPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Backup file found',
                'data' => [
                    'filename' => $filename,
                    'path' => $backupPath,
                    'size' => File::size($backupPath),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error accessing backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore a backup.
     */
    public function restore(Request $request, $filename): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'confirm' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $backupPath = storage_path('app/backups/' . $filename);
            
            if (!File::exists($backupPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found'
                ], 404);
            }

            $this->restoreBackup($backupPath);

            return response()->json([
                'success' => true,
                'message' => "Backup '{$filename}' restored successfully"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error restoring backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a backup.
     */
    public function destroy($filename): JsonResponse
    {
        try {
            $backupPath = storage_path('app/backups/' . $filename);
            
            if (!File::exists($backupPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found'
                ], 404);
            }

            File::delete($backupPath);

            return response()->json([
                'success' => true,
                'message' => "Backup '{$filename}' deleted successfully"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on backups.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = \Validator::make($request->all(), [
            'action' => 'required|in:delete',
            'backup_files' => 'required|array|min:1',
            'backup_files.*' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $backupFiles = $request->backup_files;
        $action = $request->action;
        $count = 0;

        try {
            switch ($action) {
                case 'delete':
                    foreach ($backupFiles as $filename) {
                        $backupPath = storage_path('app/backups/' . $filename);
                        if (File::exists($backupPath)) {
                            File::delete($backupPath);
                            $count++;
                        }
                    }
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} backup(s) successfully"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error performing bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get backup statistics.
     */
    public function statistics(): JsonResponse
    {
        $backups = $this->getBackups();
        
        $stats = [
            'total_backups' => $backups->count(),
            'total_size' => $backups->sum('size'),
            'by_type' => $backups->groupBy('type')->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'size' => $group->sum('size'),
                ];
            }),
            'recent_backups' => $backups->take(5),
            'oldest_backup' => $backups->sortBy('date')->first(),
            'newest_backup' => $backups->sortByDesc('date')->first(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get all backups.
     */
    private function getBackups()
    {
        $backupDir = storage_path('app/backups');
        
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = File::files($backupDir);
        $backups = collect();

        foreach ($files as $file) {
            $filename = $file->getFilename();
            $backups->push([
                'name' => $filename,
                'path' => $file->getPathname(),
                'size' => $file->getSize(),
                'date' => Carbon::createFromTimestamp($file->getMTime()),
                'type' => $this->getBackupType($filename),
            ]);
        }

        return $backups;
    }

    /**
     * Get backup type from filename.
     */
    private function getBackupType($filename)
    {
        if (str_contains($filename, 'database')) {
            return 'database';
        } elseif (str_contains($filename, 'files')) {
            return 'files';
        } elseif (str_contains($filename, 'full')) {
            return 'full';
        }
        
        return 'unknown';
    }

    /**
     * Create a backup.
     */
    private function createBackup($type, $name)
    {
        $backupDir = storage_path('app/backups');
        
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = date('Y-m-d_H-i-s');
        $filename = "{$name}_{$type}_{$timestamp}";

        switch ($type) {
            case 'database':
                return $this->createDatabaseBackup($filename);
            case 'files':
                return $this->createFilesBackup($filename);
            case 'full':
                return $this->createFullBackup($filename);
        }
    }

    /**
     * Create database backup.
     */
    private function createDatabaseBackup($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename . '.sql');
        
        // Get database configuration
        $database = config('database.connections.' . config('database.default'));
        
        if ($database['driver'] === 'sqlite') {
            // For SQLite, just copy the database file
            $sourcePath = $database['database'];
            File::copy($sourcePath, $backupPath);
        } else {
            // For other databases, use mysqldump or similar
            $command = "mysqldump -h {$database['host']} -u {$database['username']} -p{$database['password']} {$database['database']} > {$backupPath}";
            exec($command);
        }

        return $backupPath;
    }

    /**
     * Create files backup.
     */
    private function createFilesBackup($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename . '.zip');
        
        // Create a zip archive of the storage directory
        $zip = new \ZipArchive();
        $zip->open($backupPath, \ZipArchive::CREATE);
        
        $this->addDirectoryToZip($zip, storage_path('app'), 'storage');
        
        $zip->close();

        return $backupPath;
    }

    /**
     * Create full backup.
     */
    private function createFullBackup($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename . '.zip');
        
        // Create a zip archive of the entire application
        $zip = new \ZipArchive();
        $zip->open($backupPath, \ZipArchive::CREATE);
        
        // Add database
        $this->createDatabaseBackup($filename . '_temp');
        $zip->addFile(storage_path('app/backups/' . $filename . '_temp.sql'), 'database.sql');
        
        // Add storage directory
        $this->addDirectoryToZip($zip, storage_path('app'), 'storage');
        
        // Add public directory
        $this->addDirectoryToZip($zip, public_path(), 'public');
        
        $zip->close();
        
        // Clean up temporary database file
        File::delete(storage_path('app/backups/' . $filename . '_temp.sql'));

        return $backupPath;
    }

    /**
     * Add directory to zip archive.
     */
    private function addDirectoryToZip($zip, $dir, $zipDir = '')
    {
        $files = File::allFiles($dir);
        
        foreach ($files as $file) {
            $relativePath = $zipDir . '/' . $file->getRelativePathname();
            $zip->addFile($file->getPathname(), $relativePath);
        }
    }

    /**
     * Restore a backup.
     */
    private function restoreBackup($backupPath)
    {
        $filename = basename($backupPath);
        $type = $this->getBackupType($filename);

        switch ($type) {
            case 'database':
                $this->restoreDatabaseBackup($backupPath);
                break;
            case 'files':
                $this->restoreFilesBackup($backupPath);
                break;
            case 'full':
                $this->restoreFullBackup($backupPath);
                break;
        }
    }

    /**
     * Restore database backup.
     */
    private function restoreDatabaseBackup($backupPath)
    {
        $database = config('database.connections.' . config('database.default'));
        
        if ($database['driver'] === 'sqlite') {
            // For SQLite, just copy the database file
            File::copy($backupPath, $database['database']);
        } else {
            // For other databases, use mysql or similar
            $command = "mysql -h {$database['host']} -u {$database['username']} -p{$database['password']} {$database['database']} < {$backupPath}";
            exec($command);
        }
    }

    /**
     * Restore files backup.
     */
    private function restoreFilesBackup($backupPath)
    {
        $zip = new \ZipArchive();
        $zip->open($backupPath);
        $zip->extractTo(storage_path('app'));
        $zip->close();
    }

    /**
     * Restore full backup.
     */
    private function restoreFullBackup($backupPath)
    {
        $zip = new \ZipArchive();
        $zip->open($backupPath);
        
        // Extract database
        $zip->extractTo(storage_path('app/backups'), 'database.sql');
        $this->restoreDatabaseBackup(storage_path('app/backups/database.sql'));
        
        // Extract storage
        $zip->extractTo(storage_path('app'), 'storage');
        
        // Extract public
        $zip->extractTo(public_path(), 'public');
        
        $zip->close();
        
        // Clean up temporary database file
        File::delete(storage_path('app/backups/database.sql'));
    }
}