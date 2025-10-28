# Guide d'Installation - Business Management System

## Problème Identifié
Si vous ne pouvez pas ajouter, modifier ou supprimer des produits, c'est probablement dû à un problème de permissions ou de configuration de la base de données.

## Solution

### 1. Exécuter les Migrations
```bash
php artisan migrate
```

### 2. Exécuter les Seeders
```bash
php artisan db:seed
```

### 3. Créer un Utilisateur Admin
```bash
php artisan user:create-admin
```

Ou avec des paramètres personnalisés :
```bash
php artisan user:create-admin --name="Votre Nom" --email="votre@email.com" --password="votre_mot_de_passe"
```

### 4. Vérifier les Permissions
Connectez-vous avec l'utilisateur admin créé. Vous devriez maintenant avoir accès à toutes les fonctionnalités.

## Vérification

### Tester les Permissions
```bash
php artisan test --filter=ProductManagementTest
```

### Vérifier les Routes
```bash
php artisan route:list --name=products
```

## Structure des Permissions

### Rôles Disponibles
- **Admin** : Accès complet
- **Manager** : Gestion des opérations
- **Employee** : Accès limité
- **Accountant** : Gestion financière

### Permissions Produits
- `view_products` : Voir les produits
- `create_products` : Créer des produits
- `edit_products` : Modifier les produits
- `delete_products` : Supprimer les produits

## Dépannage

### Si les permissions ne fonctionnent pas
1. Vérifiez que les tables `permissions`, `roles`, `role_permissions`, `user_roles` existent
2. Vérifiez que le seeder a été exécuté
3. Vérifiez que l'utilisateur a le bon rôle assigné

### Si les vues ne s'affichent pas
1. Vérifiez que les routes sont correctement définies
2. Vérifiez que les contrôleurs existent
3. Vérifiez que les vues existent dans `resources/views/products/`

### Commandes Utiles
```bash
# Vider et recréer la base de données
php artisan migrate:fresh --seed

# Créer un nouvel utilisateur admin
php artisan user:create-admin

# Vérifier les routes
php artisan route:list

# Vérifier les permissions
php artisan tinker
>>> App\Models\User::find(1)->hasPermission('create_products')
```

## Structure des Fichiers

### Contrôleurs
- `app/Http/Controllers/ProductController.php` - Gestion des produits
- `app/Http/Controllers/PricingRuleController.php` - Règles de prix

### Modèles
- `app/Models/Product.php` - Modèle produit
- `app/Models/User.php` - Modèle utilisateur avec permissions
- `app/Models/Role.php` - Modèle rôle
- `app/Models/Permission.php` - Modèle permission

### Vues
- `resources/views/products/index.blade.php` - Liste des produits
- `resources/views/products/create.blade.php` - Créer un produit
- `resources/views/products/edit.blade.php` - Modifier un produit
- `resources/views/products/show.blade.php` - Voir un produit

### Routes
- `routes/web.php` - Routes web avec permissions

## Support

Si vous rencontrez encore des problèmes :
1. Vérifiez les logs dans `storage/logs/laravel.log`
2. Vérifiez que toutes les dépendances sont installées
3. Vérifiez la configuration de la base de données dans `.env`






