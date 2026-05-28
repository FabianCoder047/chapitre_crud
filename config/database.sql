-- ============================================================
--  SCRIPT DE CRÉATION DE LA BASE DE DONNÉES
--  À exécuter dans phpMyAdmin ou MySQL CLI
-- ============================================================

-- 1. Création de la base de données
CREATE DATABASE IF NOT EXISTS crud_boutique
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

USE crud_boutique;

-- 2. Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100)  NOT NULL,
    description TEXT,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table des produits (liée aux catégories)
CREATE TABLE IF NOT EXISTS produits (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(150)   NOT NULL,
    description  TEXT,
    prix         DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock        INT            NOT NULL DEFAULT 0,
    categorie_id INT            NOT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,

    -- Clé étrangère : un produit appartient à une catégorie
    CONSTRAINT fk_categorie
        FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE CASCADE      -- Si on supprime une catégorie, ses produits sont supprimés
        ON UPDATE CASCADE
);

-- ============================================================
--  DONNÉES DE TEST (optionnel)
-- ============================================================

INSERT INTO categories (nom, description) VALUES
('Électronique',  'Smartphones, ordinateurs, accessoires'),
('Vêtements',     'Mode homme, femme et enfant'),
('Alimentation',  'Produits frais et épicerie');

INSERT INTO produits (nom, description, prix, stock, categorie_id) VALUES
('iPhone 15',       'Smartphone Apple 128Go',      850000.00, 10, 1),
('Laptop Dell',     'Ordinateur portable 15 pouces', 650000.00, 5,  1),
('T-shirt Coton',   'T-shirt blanc 100% coton',     5000.00,  50, 2),
('Jean Slim',       'Jean bleu taille 42',           15000.00, 30, 2),
('Riz Local 5kg',   'Riz parfumé du pays',           3500.00, 100, 3);
