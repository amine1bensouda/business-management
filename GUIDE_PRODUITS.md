# 🛍️ GUIDE DE GESTION DES PRODUITS

## 📋 **FONCTIONNALITÉS DISPONIBLES**

### ✅ **AJOUTER UN PRODUIT**

#### **Via Interface Web :**
1. **Accéder à la page** : `http://localhost:8000/products`
2. **Cliquer sur "Nouveau Produit"**
3. **Remplir le formulaire** :
   - **Nom du produit** (obligatoire)
   - **SKU** (obligatoire, unique)
   - **Description** (optionnel)
   - **Catégorie** (optionnel)
   - **Unité** (obligatoire)
   - **Prix de vente** (obligatoire)
   - **Prix de revient** (optionnel)
   - **Quantité en stock** (obligatoire)
   - **Stock minimum** (obligatoire)
   - **Taux de TVA** (obligatoire, défaut 20%)
   - **Image** (optionnel)
   - **Statut actif** (coché par défaut)

#### **Via API :**
```bash
POST /api/products
Content-Type: application/json
Authorization: Bearer {token}

{
    "name": "Ordinateur Portable HP",
    "sku": "HP-LAPTOP-001",
    "description": "Ordinateur portable HP 15 pouces",
    "category": "Informatique",
    "unit": "pcs",
    "price": 799.99,
    "cost_price": 550.00,
    "stock_quantity": 10,
    "min_stock_level": 3,
    "vat_rate": 20.00,
    "is_active": true
}
```

### ✅ **MODIFIER UN PRODUIT**

#### **Via Interface Web :**
1. **Accéder à la liste** : `http://localhost:8000/products`
2. **Cliquer sur l'icône "Modifier"** (crayon)
3. **Modifier les champs souhaités**
4. **Cliquer sur "Mettre à jour"**

#### **Via API :**
```bash
PUT /api/products/{id}
Content-Type: application/json
Authorization: Bearer {token}

{
    "name": "Ordinateur Portable HP Pro",
    "price": 899.99,
    "stock_quantity": 15,
    "is_active": true
}
```

### ✅ **SUPPRIMER UN PRODUIT**

#### **Via Interface Web :**
1. **Accéder à la liste** : `http://localhost:8000/products`
2. **Cliquer sur l'icône "Supprimer"** (poubelle)
3. **Confirmer la suppression**

#### **Via API :**
```bash
DELETE /api/products/{id}
Authorization: Bearer {token}
```

### ✅ **ACTIONS SPÉCIALES**

#### **Activer/Désactiver un produit :**
```bash
POST /api/products/{id}/toggle-status
Authorization: Bearer {token}
```

#### **Modifier le stock :**
```bash
POST /api/products/{id}/update-stock
Content-Type: application/json
Authorization: Bearer {token}

{
    "stock_quantity": 20,
    "action": "set"  // ou "add" ou "subtract"
}
```

## 🔍 **RECHERCHE ET FILTRAGE**

### **Filtres disponibles :**
- **Recherche** : Nom, SKU, description, catégorie
- **Catégorie** : Filtrer par catégorie
- **Statut** : Actif/Inactif
- **Stock** : Stock faible, rupture de stock
- **Prix** : Fourchette de prix (API uniquement)

### **Tri disponible :**
- **Date de création** (défaut)
- **Nom**
- **Prix**
- **Stock**
- **Ordre** : Ascendant/Descendant

## 📊 **STATISTIQUES**

### **Dashboard produits :**
- **Total produits**
- **Produits actifs**
- **Stock faible** (≤ seuil minimum)
- **Rupture de stock** (= 0)

### **API Statistiques :**
```bash
GET /api/products-statistics
Authorization: Bearer {token}
```

## 🛡️ **SÉCURITÉ ET PERMISSIONS**

### **Permissions requises :**
- `view_products` : Voir les produits
- `create_products` : Créer des produits
- `edit_products` : Modifier les produits
- `delete_products` : Supprimer les produits

### **Rôles avec accès :**
- **Admin** : Toutes les permissions
- **Manager** : Création et modification
- **Employé** : Lecture seule
- **Comptable** : Lecture seule

## 📝 **EXEMPLES PRATIQUES**

### **Exemple 1 : Ajouter un ordinateur**
```json
{
    "name": "MacBook Pro 13\"",
    "sku": "APPLE-MBP-13-001",
    "description": "MacBook Pro 13 pouces, M2, 8GB RAM, 256GB SSD",
    "category": "Informatique",
    "unit": "pcs",
    "price": 1499.99,
    "cost_price": 1200.00,
    "stock_quantity": 5,
    "min_stock_level": 2,
    "vat_rate": 20.00,
    "is_active": true
}
```

### **Exemple 2 : Ajouter une souris**
```json
{
    "name": "Souris Sans Fil Microsoft",
    "sku": "MS-MOUSE-001",
    "description": "Souris sans fil Microsoft, Bluetooth",
    "category": "Périphériques",
    "unit": "pcs",
    "price": 29.99,
    "cost_price": 15.00,
    "stock_quantity": 50,
    "min_stock_level": 10,
    "vat_rate": 20.00,
    "is_active": true
}
```

### **Exemple 3 : Ajouter un câble**
```json
{
    "name": "Câble USB-C 2m",
    "sku": "USB-C-CABLE-001",
    "description": "Câble USB-C haute vitesse 2 mètres",
    "category": "Câbles",
    "unit": "pcs",
    "price": 19.99,
    "cost_price": 8.00,
    "stock_quantity": 100,
    "min_stock_level": 20,
    "vat_rate": 20.00,
    "is_active": true
}
```

## 🚨 **RÈGLES IMPORTANTES**

### **Contraintes :**
- **SKU unique** : Chaque produit doit avoir un SKU unique
- **Prix positif** : Les prix doivent être ≥ 0
- **Stock positif** : Les quantités doivent être ≥ 0
- **Image** : Formats acceptés (JPEG, PNG, JPG, GIF), max 2MB

### **Suppression :**
- **Impossible** si le produit est utilisé dans des devis, factures ou commandes
- **Image supprimée** automatiquement lors de la suppression du produit

### **Stock :**
- **Alertes automatiques** quand stock ≤ seuil minimum
- **Actions de stock** : Définir, Ajouter, Soustraire

## 🎯 **BONNES PRATIQUES**

1. **SKU cohérent** : Utiliser un format standard (ex: CATEGORIE-TYPE-001)
2. **Descriptions claires** : Aider les utilisateurs à identifier le produit
3. **Catégories** : Grouper les produits similaires
4. **Stock minimum** : Définir des seuils réalistes
5. **Images** : Ajouter des photos de qualité
6. **Prix cohérents** : Prix de revient < Prix de vente
7. **Statut** : Désactiver les produits non disponibles

## 🔗 **LIENS UTILES**

- **Interface Web** : `http://localhost:8000/products`
- **API Documentation** : `http://localhost:8000/api/products`
- **Dashboard** : `http://localhost:8000/`
- **Notifications** : `http://localhost:8000/notifications`







