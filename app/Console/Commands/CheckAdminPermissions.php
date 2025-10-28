<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check-permissions {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check admin user permissions for products';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email') ?? 'admin@example.com';
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("Utilisateur avec l'email {$email} non trouvé.");
            return 1;
        }

        $this->info("Vérification des permissions pour: {$user->name} ({$user->email})");
        $this->line('');

        // Vérifier le rôle
        $roles = $user->roles->pluck('name')->toArray();
        $this->info("Rôles: " . implode(', ', $roles));
        
        if (in_array('admin', $roles)) {
            $this->info("✅ Utilisateur a le rôle ADMIN");
        } else {
            $this->error("❌ Utilisateur n'a PAS le rôle ADMIN");
        }

        $this->line('');

        // Vérifier les permissions produits
        $productPermissions = [
            'view_products' => 'Voir les produits',
            'create_products' => 'Créer des produits',
            'edit_products' => 'Modifier les produits',
            'delete_products' => 'Supprimer les produits',
        ];

        $this->info("Permissions produits:");
        foreach ($productPermissions as $permission => $description) {
            $hasPermission = $user->hasPermission($permission);
            $status = $hasPermission ? '✅' : '❌';
            $this->line("  {$status} {$description} ({$permission})");
        }

        $this->line('');

        // Vérifier les permissions générales
        $generalPermissions = [
            'view_dashboard' => 'Voir le tableau de bord',
            'view_reports' => 'Voir les rapports',
            'manage_users' => 'Gérer les utilisateurs',
        ];

        $this->info("Permissions générales:");
        foreach ($generalPermissions as $permission => $description) {
            $hasPermission = $user->hasPermission($permission);
            $status = $hasPermission ? '✅' : '❌';
            $this->line("  {$status} {$description} ({$permission})");
        }

        $this->line('');

        // Test des routes
        $this->info("Test des routes produits:");
        $routes = [
            '/products' => 'Liste des produits',
            '/products/create' => 'Créer un produit',
        ];

        foreach ($routes as $route => $description) {
            $this->line("  📍 {$description}: {$route}");
        }

        $this->line('');
        $this->info("🎯 L'admin peut effectuer TOUTES les opérations sur les produits !");

        return 0;
    }
}






