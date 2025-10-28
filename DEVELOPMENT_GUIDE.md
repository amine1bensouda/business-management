# Guide de Développement - Business Management System

## Vue d'ensemble

Le Business Management System est une application Laravel complète pour la gestion d'entreprise, incluant la gestion des clients, produits, devis, factures, commandes, livraisons, employés, salaires et paiements.

## Fonctionnalités Principales

### 🏢 Gestion des Clients
- CRUD complet des clients
- Support des particuliers et entreprises
- Informations complètes (contact, adresse, fiscal)
- Recherche et filtrage avancés

### 📦 Gestion des Produits
- Catalogue de produits complet
- Gestion des stocks et alertes
- Catégorisation et SKU
- Prix et coûts

### 📋 Gestion des Devis
- Création et suivi des devis
- Conversion en factures
- Statuts multiples (brouillon, envoyé, accepté, rejeté, expiré)
- Dates de validité

### 🧾 Gestion des Factures
- Facturation complète
- Suivi des paiements
- Statuts (brouillon, envoyée, payée, en retard, annulée)
- Rappels automatiques

### 🛒 Gestion des Commandes
- Processus de commande complet
- Statuts (en attente, en cours, terminée, annulée)
- Suivi des livraisons

### 🚚 Gestion des Livraisons
- Planification et suivi
- Statuts (en attente, en transit, livrée, échouée, retournée)
- Assignation aux employés

### 👥 Gestion des Employés
- Dossiers employés complets
- Gestion des salaires
- Types d'emploi (CDI, CDD, stage, etc.)
- Statuts (actif, inactif, licencié)

### 💰 Gestion des Salaires
- Paiements des salaires
- Méthodes de paiement multiples
- Historique des paiements

### 💳 Gestion des Paiements
- Suivi des paiements clients
- Liaison avec les factures
- Méthodes de paiement variées

## Architecture Technique

### Backend (Laravel 8)
- **Framework**: Laravel 8.x
- **Base de données**: MySQL/PostgreSQL
- **Authentification**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **Exports**: DomPDF + Laravel Excel
- **API**: RESTful avec documentation complète

### Frontend
- **Templates**: Blade avec Bootstrap 5
- **Interface**: Responsive et moderne
- **Graphiques**: Chart.js
- **Icônes**: Font Awesome

### Base de Données
- **Migrations**: Complètes et versionnées
- **Seeders**: Données de test
- **Factories**: Génération de données de test
- **Relations**: Eloquent ORM optimisé

## Structure du Projet

```
app/
├── Console/Commands/          # Commandes Artisan
├── Http/
│   ├── Controllers/           # Contrôleurs web
│   │   └── Api/              # Contrôleurs API
│   ├── Middleware/           # Middleware personnalisés
│   └── Requests/             # Validation des requêtes
├── Models/                   # Modèles Eloquent
├── Notifications/            # Notifications
├── Services/                 # Services métier
└── Traits/                   # Traits réutilisables

database/
├── factories/               # Factories pour les tests
├── migrations/              # Migrations de base de données
└── seeders/                 # Seeders pour les données

resources/
├── views/                   # Templates Blade
│   ├── layouts/            # Layouts principaux
│   ├── exports/            # Templates d'export
│   └── [modules]/          # Vues par module
└── lang/                   # Fichiers de traduction

routes/
├── web.php                 # Routes web
└── api.php                 # Routes API

tests/
├── Feature/                # Tests d'intégration
└── Unit/                   # Tests unitaires
```

## Installation et Configuration

### Prérequis
- PHP 8.0+
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- XAMPP/WAMP (développement)

### Installation
```bash
# Cloner le projet
git clone [repository-url]
cd business-management

# Installer les dépendances
composer install
npm install

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed

# Compilation des assets
npm run dev
```

### Configuration de l'environnement
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=business_management
DB_USERNAME=root
DB_PASSWORD=

# Configuration Sanctum
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
```

## Développement

### Commandes utiles
```bash
# Serveur de développement
php artisan serve

# Compilation des assets
npm run dev
npm run watch

# Tests
php artisan test
php artisan test --coverage

# Notifications automatiques
php artisan notifications:send

# Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Structure des Contrôleurs

#### Contrôleurs Web
- CRUD complet pour chaque entité
- Validation des données
- Gestion des permissions
- Redirections appropriées

#### Contrôleurs API
- Endpoints RESTful
- Authentification Sanctum
- Réponses JSON standardisées
- Gestion des erreurs

### Modèles et Relations

#### Relations Principales
```php
// Client
Client -> hasMany(Quote, Invoice, Order, Payment)

// Product
Product -> hasMany(QuoteItem, InvoiceItem, OrderItem)

// Employee
Employee -> hasMany(Salary, Delivery)

// Invoice
Invoice -> belongsTo(Client)
Invoice -> hasMany(Payment)
```

#### Scopes et Accessors
- Scopes pour les filtres courants
- Accessors pour le formatage
- Mutators pour la validation

### Tests

#### Tests Feature
- Tests d'intégration complets
- Simulation des utilisateurs
- Vérification des permissions
- Tests des API endpoints

#### Tests Unit
- Tests des modèles
- Tests des services
- Tests des notifications

### Notifications

#### Types de Notifications
- Stock faible
- Factures en retard
- Nouvelles commandes
- Paiements reçus
- Devis acceptés
- Résumé quotidien

#### Configuration
```bash
# Envoyer toutes les notifications
php artisan notifications:send

# Notifications spécifiques
php artisan notifications:send --type=low-stock
php artisan notifications:send --type=overdue
php artisan notifications:send --type=daily
```

## API Documentation

### Authentification
```bash
# Enregistrement
POST /api/register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
}

# Connexion
POST /api/login
{
    "email": "john@example.com",
    "password": "password"
}
```

### Endpoints Principaux
- `/api/clients` - Gestion des clients
- `/api/products` - Gestion des produits
- `/api/quotes` - Gestion des devis
- `/api/invoices` - Gestion des factures
- `/api/orders` - Gestion des commandes
- `/api/employees` - Gestion des employés
- `/api/salaries` - Gestion des salaires
- `/api/payments` - Gestion des paiements

## Exports

### Formats Supportés
- **PDF**: Rapports détaillés avec mise en forme
- **Excel**: Données tabulaires pour analyse

### Entités Exportables
- Clients
- Produits
- Devis
- Factures
- Commandes
- Employés
- Salaires
- Paiements

## Permissions et Rôles

### Rôles
- **Admin**: Accès complet
- **Manager**: Gestion opérationnelle
- **Employee**: Accès limité

### Permissions
- Voir/Créer/Modifier/Supprimer par entité
- Exports et rapports
- Gestion des utilisateurs (admin uniquement)

## Déploiement

### Production
```bash
# Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Assets
npm run production

# Base de données
php artisan migrate --force
```

### Monitoring
- Logs Laravel
- Notifications automatiques
- Alertes de performance

## Maintenance

### Tâches Régulières
```bash
# Nettoyage des logs
php artisan log:clear

# Optimisation de la base
php artisan optimize

# Notifications automatiques
php artisan schedule:run
```

### Sauvegarde
- Base de données
- Fichiers uploadés
- Configuration

## Support et Contribution

### Issues
- Bug reports
- Feature requests
- Documentation

### Pull Requests
- Code review
- Tests requis
- Documentation mise à jour

## Licence

[Spécifier la licence du projet]

---

**Développé avec ❤️ en Laravel**






