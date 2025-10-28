<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Permissions Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the permissions configuration for the application.
    | Each permission is defined with a key and a description.
    |
    */

    'permissions' => [
        // Client permissions
        'view_clients' => 'Voir les clients',
        'create_clients' => 'Créer des clients',
        'edit_clients' => 'Modifier les clients',
        'delete_clients' => 'Supprimer les clients',

        // Product permissions
        'view_products' => 'Voir les produits',
        'create_products' => 'Créer des produits',
        'edit_products' => 'Modifier les produits',
        'delete_products' => 'Supprimer les produits',

        // Quote permissions
        'view_quotes' => 'Voir les devis',
        'create_quotes' => 'Créer des devis',
        'edit_quotes' => 'Modifier les devis',
        'delete_quotes' => 'Supprimer les devis',
        'convert_quotes' => 'Convertir les devis en factures',

        // Invoice permissions
        'view_invoices' => 'Voir les factures',
        'create_invoices' => 'Créer des factures',
        'edit_invoices' => 'Modifier les factures',
        'delete_invoices' => 'Supprimer les factures',
        'mark_invoices_paid' => 'Marquer les factures comme payées',

        // Order permissions
        'view_orders' => 'Voir les commandes',
        'create_orders' => 'Créer des commandes',
        'edit_orders' => 'Modifier les commandes',
        'delete_orders' => 'Supprimer les commandes',
        'change_order_status' => 'Changer le statut des commandes',

        // Delivery permissions
        'view_deliveries' => 'Voir les livraisons',
        'create_deliveries' => 'Créer des livraisons',
        'edit_deliveries' => 'Modifier les livraisons',
        'delete_deliveries' => 'Supprimer les livraisons',
        'change_delivery_status' => 'Changer le statut des livraisons',

        // Employee permissions
        'view_employees' => 'Voir les employés',
        'create_employees' => 'Créer des employés',
        'edit_employees' => 'Modifier les employés',
        'delete_employees' => 'Supprimer les employés',
        'change_employee_status' => 'Changer le statut des employés',

        // Salary permissions
        'view_salaries' => 'Voir les salaires',
        'create_salaries' => 'Créer des salaires',
        'edit_salaries' => 'Modifier les salaires',
        'delete_salaries' => 'Supprimer les salaires',

        // Payment permissions
        'view_payments' => 'Voir les paiements',
        'create_payments' => 'Créer des paiements',
        'edit_payments' => 'Modifier les paiements',
        'delete_payments' => 'Supprimer les paiements',

        // Report permissions
        'view_reports' => 'Voir les rapports',
        'export_data' => 'Exporter les données',

        // Dashboard permissions
        'view_dashboard' => 'Voir le tableau de bord',

        // Notification permissions
        'view_notifications' => 'Voir les notifications',
        'manage_notifications' => 'Gérer les notifications',

        // User management permissions
        'view_users' => 'Voir les utilisateurs',
        'create_users' => 'Créer des utilisateurs',
        'edit_users' => 'Modifier les utilisateurs',
        'delete_users' => 'Supprimer les utilisateurs',
        'manage_roles' => 'Gérer les rôles et permissions',
        'admin.access' => 'Accès à l\'administration',
    ],

    /*
    |--------------------------------------------------------------------------
    | Role Permissions Mapping
    |--------------------------------------------------------------------------
    |
    | This array defines which permissions are assigned to each role.
    |
    */

    'role_permissions' => [
        'admin' => [
            'view_clients', 'create_clients', 'edit_clients', 'delete_clients',
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_quotes', 'create_quotes', 'edit_quotes', 'delete_quotes', 'convert_quotes',
            'view_invoices', 'create_invoices', 'edit_invoices', 'delete_invoices', 'mark_invoices_paid',
            'view_orders', 'create_orders', 'edit_orders', 'delete_orders', 'change_order_status',
            'view_deliveries', 'create_deliveries', 'edit_deliveries', 'delete_deliveries', 'change_delivery_status',
            'view_employees', 'create_employees', 'edit_employees', 'delete_employees', 'change_employee_status',
            'view_salaries', 'create_salaries', 'edit_salaries', 'delete_salaries',
            'view_payments', 'create_payments', 'edit_payments', 'delete_payments',
            'view_reports', 'export_data', 'view_dashboard',
            'view_notifications', 'manage_notifications',
            'view_users', 'create_users', 'edit_users', 'delete_users', 'manage_roles',
            'admin.access',
        ],
        'manager' => [
            'view_clients', 'create_clients', 'edit_clients',
            'view_products', 'create_products', 'edit_products',
            'view_quotes', 'create_quotes', 'edit_quotes', 'convert_quotes',
            'view_invoices', 'create_invoices', 'edit_invoices', 'mark_invoices_paid',
            'view_orders', 'create_orders', 'edit_orders', 'change_order_status',
            'view_deliveries', 'create_deliveries', 'edit_deliveries', 'change_delivery_status',
            'view_employees', 'create_employees', 'edit_employees', 'change_employee_status',
            'view_salaries', 'create_salaries', 'edit_salaries',
            'view_payments', 'create_payments', 'edit_payments',
            'view_reports', 'export_data', 'view_dashboard',
            'view_notifications',
        ],
        'employee' => [
            'view_clients', 'create_clients', 'edit_clients',
            'view_products', 'create_products', 'edit_products',
            'view_quotes', 'create_quotes', 'edit_quotes',
            'view_invoices', 'create_invoices', 'edit_invoices',
            'view_orders', 'create_orders', 'edit_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries',
            'view_employees', 'create_employees', 'edit_employees',
            'view_salaries', 'create_salaries', 'edit_salaries',
            'view_payments', 'create_payments', 'edit_payments',
            'view_dashboard', 'view_notifications',
        ],
    ],
];




