# 📚 Cours CRUD — PHP & MySQL (mysqli)
## Projet : Gestion des Catégories et Produits

---

## 🗂️ Arborescence du projet

```
crud_php/
├── index.php                    ← Tableau de bord (accueil)
│
├── config/
│   ├── database.php             ← Connexion mysqli (getConnexion())
│   └── database.sql             ← Script SQL : créer BDD + tables
│
├── includes/
│   ├── header.php               ← En-tête HTML commun (nav)
│   └── footer.php               ← Pied de page HTML commun
│
├── categories/                  ← CRUD complet des catégories
│   ├── lister.php               ← R : SELECT toutes les catégories
│   ├── ajouter.php              ← C : INSERT une nouvelle catégorie
│   ├── modifier.php             ← U : UPDATE une catégorie
│   └── supprimer.php            ← D : DELETE une catégorie
│
├── products/                    ← CRUD complet des produits
│   ├── lister.php               ← R : SELECT avec JOIN catégories
│   ├── ajouter.php              ← C : INSERT un produit
│   ├── modifier.php             ← U : UPDATE un produit
│   └── supprimer.php            ← D : DELETE un produit
│
└── assets/
    ├── css/style.css            ← Mise en page et styles
    └── js/script.js             ← Interactions JS légères
```

---

## ⚙️ Installation

### 1. Prérequis
- XAMPP / WAMP / MAMP (PHP 7.4+ et MySQL)
- ou un serveur Apache+PHP+MySQL

### 2. Base de données
1. Ouvrez **phpMyAdmin**
2. Importez le fichier `config/database.sql`  
   *(ou copiez-collez son contenu dans l'onglet SQL)*

### 3. Configuration
Ouvrez `config/database.php` et ajustez si nécessaire :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // votre mot de passe MySQL
define('DB_NAME', 'crud_boutique');
```

### 4. Accès
Placez le dossier `crud_php/` dans `htdocs/` (XAMPP) ou `www/` (WAMP),  
puis ouvrez : **http://localhost/crud_php/**

---

## 🎓 Les 4 opérations CRUD

| Lettre | Opération | SQL          | Fichier         |
|--------|-----------|--------------|-----------------|
| **C**  | Create    | `INSERT INTO`| ajouter.php     |
| **R**  | Read      | `SELECT`     | lister.php      |
| **U**  | Update    | `UPDATE`     | modifier.php    |
| **D**  | Delete    | `DELETE`     | supprimer.php   |

---

## 🔐 Sécurité — Requêtes préparées

Toutes les requêtes utilisent `prepare()` + `bind_param()` pour éviter les **injections SQL**.

```php
// ❌ DANGEREUX (injection SQL possible)
$conn->query("SELECT * FROM produits WHERE id = " . $_GET['id']);

// ✅ SÉCURISÉ (requête préparée)
$stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
```

### Types bind_param()
| Code | Type PHP  | Type MySQL          |
|------|-----------|---------------------|
| `i`  | integer   | INT, BIGINT         |
| `d`  | float     | DECIMAL, FLOAT      |
| `s`  | string    | VARCHAR, TEXT       |
| `b`  | binary    | BLOB                |

---

## 🔗 Relation entre les tables

```
categories          produits
──────────          ────────────────────────────
id   (PK) ◄──────── categorie_id (FK)
nom                  id (PK)
description          nom
created_at           description
                     prix
                     stock
                     created_at
```

La contrainte `ON DELETE CASCADE` fait que supprimer une catégorie  
**supprime automatiquement tous ses produits**.

---

## 🔄 Pattern PRG (Post-Redirect-Get)

Pour éviter la re-soumission du formulaire au rechargement de la page :

```
[Formulaire POST] → [Traitement PHP] → [header("Location: ...")] → [Page GET]
```

C'est ce pattern qui est utilisé dans tous les fichiers `ajouter.php` et `modifier.php`.
