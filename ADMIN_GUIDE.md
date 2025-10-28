# Guide d'Administration - Business Management System

## 🎯 Vue d'ensemble

L'espace d'administration permet de gérer les comptes utilisateurs, les rôles et les permissions dans l'application Business Management System.

## 🔐 Accès à l'Administration

### Identifiants par défaut
- **Email**: `admin@entreprise.com`
- **Mot de passe**: `password` (ou mot de passe défini lors de l'installation)

### Permissions requises
L'accès à l'administration nécessite la permission `admin.access`.

## 👥 Gestion des Utilisateurs

### Créer un nouvel utilisateur
1. Aller dans **Administration > Utilisateurs**
2. Cliquer sur **Nouvel Utilisateur**
3. Remplir les informations :
   - Nom complet (obligatoire)
   - Email (obligatoire, unique)
   - Mot de passe (minimum 8 caractères)
   - Téléphone (optionnel)
   - Statut actif/inactif
   - Rôles à assigner

### Modifier un utilisateur
1. Dans la liste des utilisateurs, cliquer sur l'icône **Modifier**
2. Modifier les informations nécessaires
3. Sauvegarder les modifications

### Activer/Désactiver un utilisateur
- Utiliser le bouton **Activer/Désactiver** dans la liste des utilisateurs
- Un utilisateur désactivé ne peut plus se connecter

### Supprimer un utilisateur
- Cliquer sur l'icône **Supprimer** (rouge)
- Confirmer la suppression
- ⚠️ **Attention** : Un utilisateur ne peut pas supprimer son propre compte

## 🏷️ Gestion des Rôles

### Rôles disponibles par défaut
- **admin** : Accès complet au système
- **manager** : Gestion des opérations commerciales
- **employee** : Accès limité aux fonctionnalités
- **accountant** : Gestion financière et comptable

### Créer un nouveau rôle
1. Aller dans **Administration > Rôles**
2. Cliquer sur **Nouveau Rôle**
3. Définir le nom et la description
4. Sélectionner les permissions à assigner

### Modifier un rôle
1. Dans la liste des rôles, cliquer sur **Modifier**
2. Modifier le nom, la description ou les permissions
3. Sauvegarder

## 🔑 Gestion des Permissions

### Permissions disponibles
Le système inclut 41 permissions couvrant tous les modules :
- Gestion des clients (view, create, edit, delete)
- Gestion des produits (view, create, edit, delete)
- Gestion des devis (view, create, edit, delete)
- Gestion des factures (view, create, edit, delete)
- Gestion des commandes (view, create, edit, delete)
- Gestion des livraisons (view, create, edit, delete)
- Gestion des employés (view, create, edit, delete)
- Gestion des salaires (view, create, edit, delete)
- Gestion des paiements (view, create, edit, delete)
- Administration (manage_users, admin.access)
- Rapports et paramètres

### Créer une nouvelle permission
1. Aller dans **Administration > Permissions**
2. Cliquer sur **Nouvelle Permission**
3. Définir le nom et la description

## 🔍 Fonctionnalités de Recherche et Filtrage

### Filtres disponibles
- **Recherche** : Par nom, email ou téléphone
- **Statut** : Actifs/Inactifs
- **Rôle** : Filtrer par rôle assigné

### Recherche globale
- Utiliser la barre de recherche dans la sidebar
- Recherche en temps réel dans tous les modules

## 📊 Tableau de bord d'administration

### Statistiques affichées
- Nombre total d'utilisateurs
- Utilisateurs actifs/inactifs
- Nombre de rôles
- Nombre de permissions
- Utilisateurs récents

### Actions rapides
- Accès direct à la gestion des utilisateurs
- Accès direct à la gestion des rôles
- Accès direct à la gestion des permissions
- Création rapide d'un nouvel utilisateur

## 🛡️ Sécurité

### Bonnes pratiques
1. **Changer le mot de passe par défaut** de l'administrateur
2. **Créer des rôles spécifiques** selon les besoins de l'organisation
3. **Assigner les permissions minimales** nécessaires à chaque rôle
4. **Désactiver les comptes** au lieu de les supprimer
5. **Vérifier régulièrement** les utilisateurs actifs

### Restrictions de sécurité
- Un utilisateur ne peut pas modifier son propre statut
- Un utilisateur ne peut pas supprimer son propre compte
- Un rôle ne peut pas être supprimé s'il est assigné à des utilisateurs
- Une permission ne peut pas être supprimée si elle est assignée à des rôles

## 🚀 Accès à l'Administration

1. Se connecter avec un compte administrateur
2. Cliquer sur **Administration** dans la sidebar
3. Utiliser les sous-menus pour naviguer :
   - **Utilisateurs** : Gestion des comptes
   - **Rôles** : Gestion des rôles
   - **Permissions** : Gestion des permissions

## 📞 Support

En cas de problème avec l'espace d'administration, vérifier :
1. Les permissions de l'utilisateur connecté
2. La configuration des rôles et permissions
3. Les logs d'erreur dans `storage/logs/laravel.log`


