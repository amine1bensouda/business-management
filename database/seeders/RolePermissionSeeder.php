<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer les permissions
        $permissions = [
            // Dashboard
            ['name' => 'view_dashboard', 'display_name' => 'Voir le Dashboard', 'description' => 'Accès au tableau de bord'],
            
            // Clients
            ['name' => 'view_clients', 'display_name' => 'Voir les Clients', 'description' => 'Consulter la liste des clients'],
            ['name' => 'create_clients', 'display_name' => 'Créer des Clients', 'description' => 'Ajouter de nouveaux clients'],
            ['name' => 'edit_clients', 'display_name' => 'Modifier les Clients', 'description' => 'Modifier les informations clients'],
            ['name' => 'delete_clients', 'display_name' => 'Supprimer les Clients', 'description' => 'Supprimer des clients'],
            
            // Produits
            ['name' => 'view_products', 'display_name' => 'Voir les Produits', 'description' => 'Consulter le catalogue produits'],
            ['name' => 'create_products', 'display_name' => 'Créer des Produits', 'description' => 'Ajouter de nouveaux produits'],
            ['name' => 'edit_products', 'display_name' => 'Modifier les Produits', 'description' => 'Modifier les informations produits'],
            ['name' => 'delete_products', 'display_name' => 'Supprimer les Produits', 'description' => 'Supprimer des produits'],
            
            // Devis
            ['name' => 'view_quotes', 'display_name' => 'Voir les Devis', 'description' => 'Consulter les devis'],
            ['name' => 'create_quotes', 'display_name' => 'Créer des Devis', 'description' => 'Créer de nouveaux devis'],
            ['name' => 'edit_quotes', 'display_name' => 'Modifier les Devis', 'description' => 'Modifier les devis'],
            ['name' => 'delete_quotes', 'display_name' => 'Supprimer les Devis', 'description' => 'Supprimer des devis'],
            
            // Factures
            ['name' => 'view_invoices', 'display_name' => 'Voir les Factures', 'description' => 'Consulter les factures'],
            ['name' => 'create_invoices', 'display_name' => 'Créer des Factures', 'description' => 'Créer de nouvelles factures'],
            ['name' => 'edit_invoices', 'display_name' => 'Modifier les Factures', 'description' => 'Modifier les factures'],
            ['name' => 'delete_invoices', 'display_name' => 'Supprimer les Factures', 'description' => 'Supprimer des factures'],
            
            // Commandes
            ['name' => 'view_orders', 'display_name' => 'Voir les Commandes', 'description' => 'Consulter les commandes'],
            ['name' => 'create_orders', 'display_name' => 'Créer des Commandes', 'description' => 'Créer de nouvelles commandes'],
            ['name' => 'edit_orders', 'display_name' => 'Modifier les Commandes', 'description' => 'Modifier les commandes'],
            ['name' => 'delete_orders', 'display_name' => 'Supprimer les Commandes', 'description' => 'Supprimer des commandes'],
            
            // Livraisons
            ['name' => 'view_deliveries', 'display_name' => 'Voir les Livraisons', 'description' => 'Consulter les livraisons'],
            ['name' => 'create_deliveries', 'display_name' => 'Créer des Livraisons', 'description' => 'Créer de nouvelles livraisons'],
            ['name' => 'edit_deliveries', 'display_name' => 'Modifier les Livraisons', 'description' => 'Modifier les livraisons'],
            ['name' => 'delete_deliveries', 'display_name' => 'Supprimer les Livraisons', 'description' => 'Supprimer des livraisons'],
            
            // Employés
            ['name' => 'view_employees', 'display_name' => 'Voir les Employés', 'description' => 'Consulter les employés'],
            ['name' => 'create_employees', 'display_name' => 'Créer des Employés', 'description' => 'Ajouter de nouveaux employés'],
            ['name' => 'edit_employees', 'display_name' => 'Modifier les Employés', 'description' => 'Modifier les informations employés'],
            ['name' => 'delete_employees', 'display_name' => 'Supprimer les Employés', 'description' => 'Supprimer des employés'],
            
            // Salaires
            ['name' => 'view_salaries', 'display_name' => 'Voir les Salaires', 'description' => 'Consulter les salaires'],
            ['name' => 'create_salaries', 'display_name' => 'Créer des Salaires', 'description' => 'Gérer les salaires'],
            ['name' => 'edit_salaries', 'display_name' => 'Modifier les Salaires', 'description' => 'Modifier les salaires'],
            ['name' => 'delete_salaries', 'display_name' => 'Supprimer les Salaires', 'description' => 'Supprimer des salaires'],
            
            // Paiements
            ['name' => 'view_payments', 'display_name' => 'Voir les Paiements', 'description' => 'Consulter les paiements'],
            ['name' => 'create_payments', 'display_name' => 'Créer des Paiements', 'description' => 'Enregistrer des paiements'],
            ['name' => 'edit_payments', 'display_name' => 'Modifier les Paiements', 'description' => 'Modifier les paiements'],
            ['name' => 'delete_payments', 'display_name' => 'Supprimer les Paiements', 'description' => 'Supprimer des paiements'],
            
            // Administration
            ['name' => 'manage_users', 'display_name' => 'Gérer les Utilisateurs', 'description' => 'Gestion des utilisateurs et rôles'],
            ['name' => 'view_reports', 'display_name' => 'Voir les Rapports', 'description' => 'Accès aux rapports et statistiques'],
            ['name' => 'manage_settings', 'display_name' => 'Gérer les Paramètres', 'description' => 'Configuration du système'],
        ];

        foreach ($permissions as $permission) {
            \App\Models\Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }

        // Créer les rôles
        $adminRole = \App\Models\Role::firstOrCreate(['name' => 'admin'], [
            'display_name' => 'Administrateur',
            'description' => 'Accès complet au système'
        ]);

        $managerRole = \App\Models\Role::firstOrCreate(['name' => 'manager'], [
            'display_name' => 'Manager',
            'description' => 'Gestion des opérations commerciales'
        ]);

        $employeeRole = \App\Models\Role::firstOrCreate(['name' => 'employee'], [
            'display_name' => 'Employé',
            'description' => 'Accès limité aux fonctionnalités'
        ]);

        $accountantRole = \App\Models\Role::firstOrCreate(['name' => 'accountant'], [
            'display_name' => 'Comptable',
            'description' => 'Gestion financière et comptable'
        ]);

        // Assigner toutes les permissions à l'admin
        $adminRole->permissions()->sync(\App\Models\Permission::all());

        // Permissions pour le manager
        $managerPermissions = [
            'view_dashboard', 'view_clients', 'create_clients', 'edit_clients',
            'view_products', 'create_products', 'edit_products',
            'view_quotes', 'create_quotes', 'edit_quotes',
            'view_invoices', 'create_invoices', 'edit_invoices',
            'view_orders', 'create_orders', 'edit_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries',
            'view_employees', 'view_salaries', 'view_payments',
            'view_reports'
        ];
        $managerRole->permissions()->sync(\App\Models\Permission::whereIn('name', $managerPermissions)->get());

        // Permissions pour l'employé
        $employeePermissions = [
            'view_dashboard', 'view_clients', 'view_products',
            'view_quotes', 'create_quotes', 'edit_quotes',
            'view_orders', 'create_orders', 'edit_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries'
        ];
        $employeeRole->permissions()->sync(\App\Models\Permission::whereIn('name', $employeePermissions)->get());

        // Permissions pour le comptable
        $accountantPermissions = [
            'view_dashboard', 'view_clients', 'view_products',
            'view_quotes', 'view_invoices', 'create_invoices', 'edit_invoices',
            'view_orders', 'view_deliveries', 'view_employees', 'view_salaries',
            'create_salaries', 'edit_salaries', 'view_payments', 'create_payments', 'edit_payments',
            'view_reports'
        ];
        $accountantRole->permissions()->sync(\App\Models\Permission::whereIn('name', $accountantPermissions)->get());
    }
}
