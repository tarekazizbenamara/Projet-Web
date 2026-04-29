-- ============================================================
--  BASE DE DONNÉES : boutique_db
--  Application Web de Gestion de Panier d'Achat
--  Langage : PostgreSQL
-- ============================================================

-- Créer la base de données (à exécuter depuis psql en dehors de la base)
-- CREATE DATABASE boutique_db;
-- \c boutique_db

-- ============================================================
-- TABLE 1 : produits
-- ============================================================
CREATE TABLE IF NOT EXISTS produits (
    id          SERIAL PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    description TEXT,
    prix        NUMERIC(10, 2) NOT NULL CHECK (prix >= 0),
    stock       INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image       VARCHAR(255) DEFAULT 'default.jpg',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 2 : commandes
-- ============================================================
CREATE TABLE IF NOT EXISTS commandes (
    id          SERIAL PRIMARY KEY,
    nom_client  VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    total       NUMERIC(10, 2) NOT NULL DEFAULT 0,
    statut      VARCHAR(20) NOT NULL DEFAULT 'en_attente'
                CHECK (statut IN ('en_attente', 'confirmee', 'annulee')),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 3 : details_commande
-- ============================================================
CREATE TABLE IF NOT EXISTS details_commande (
    id           SERIAL PRIMARY KEY,
    commande_id  INTEGER NOT NULL REFERENCES commandes(id) ON DELETE CASCADE,
    produit_id   INTEGER NOT NULL REFERENCES produits(id) ON DELETE RESTRICT,
    quantite     INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire NUMERIC(10, 2) NOT NULL,
    sous_total   NUMERIC(10, 2) GENERATED ALWAYS AS (quantite * prix_unitaire) STORED
);

-- ============================================================
-- DONNÉES DE TEST : produits
-- ============================================================
INSERT INTO produits (nom, description, prix, stock) VALUES
    ('Ordinateur Portable', 'Laptop 15 pouces, 16GB RAM, 512GB SSD', 899.99, 10),
    ('Souris Sans Fil',     'Souris ergonomique Bluetooth 3 boutons', 29.99,  50),
    ('Clavier Mécanique',   'Clavier gaming RGB switches Cherry MX',  79.99,  30),
    ('Écran 24 pouces',     'Moniteur Full HD IPS 75Hz',             199.99,  15),
    ('Webcam HD',           'Caméra 1080p avec micro intégré',        49.99,  25),
    ('Casque Audio',        'Casque stéréo avec réduction de bruit',  59.99,  20),
    ('Disque SSD 1TB',      'SSD externe USB 3.0 haute vitesse',      89.99,  35),
    ('Hub USB-C',           'Hub 7-en-1 USB-C avec HDMI et SD',       39.99,  40);
