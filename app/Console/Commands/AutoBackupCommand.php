<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AutoBackupCommand extends Command
{
    protected $signature = 'backup:auto';
    protected $description = 'Créer une sauvegarde automatique de l\'application';

    public function handle()
    {
        $this->info('Début de la sauvegarde automatique...');
        
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $backupPath = "backups/auto_backup_{$timestamp}";
        
        // Créer le dossier de sauvegarde
        Storage::makeDirectory($backupPath);
        
        // Sauvegarde de la base de données
        $this->backupDatabase($backupPath);
        
        // Sauvegarde des fichiers
        $this->backupFiles($backupPath);
        
        // Nettoyer les anciennes sauvegardes (garder seulement les 7 dernières)
        $this->cleanOldBackups();
        
        $this->info("Sauvegarde terminée: {$backupPath}");
        
        return 0;
    }
    
    private function backupDatabase($backupPath)
    {
        $dbPath = database_path('database.sqlite');
        if (file_exists($dbPath)) {
            Storage::put("{$backupPath}/database.sqlite", file_get_contents($dbPath));
            $this->info('Base de données sauvegardée');
        }
    }
    
    private function backupFiles($backupPath)
    {
        // Sauvegarder les fichiers de configuration
        $configFiles = [
            '.env',
            'composer.json',
            'composer.lock'
        ];
        
        foreach ($configFiles as $file) {
            if (file_exists(base_path($file))) {
                Storage::put("{$backupPath}/{$file}", file_get_contents(base_path($file)));
            }
        }
        
        $this->info('Fichiers de configuration sauvegardés');
    }
    
    private function cleanOldBackups()
    {
        $backups = Storage::directories('backups');
        $autoBackups = array_filter($backups, function($backup) {
            return strpos($backup, 'auto_backup_') === 0;
        });
        
        if (count($autoBackups) > 7) {
            // Trier par date et supprimer les plus anciens
            usort($autoBackups, function($a, $b) {
                return Storage::lastModified($a) - Storage::lastModified($b);
            });
            
            $toDelete = array_slice($autoBackups, 0, count($autoBackups) - 7);
            foreach ($toDelete as $backup) {
                Storage::deleteDirectory($backup);
                $this->info("Ancienne sauvegarde supprimée: {$backup}");
            }
        }
    }
}



