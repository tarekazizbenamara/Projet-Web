# 🛒 TechShop – Application Web de Gestion de Panier
**PHP + PostgreSQL | Architecture 3-Tiers**

---

## 📁 Structure du projet

```
panier_php/
│
├── index.php              ← Page liste des produits
├── panier.php             ← Page affichage du panier
├── commande.php           ← Page validation et enregistrement commande
│
├── actions/
│   ├── ajouter.php        ← Ajouter un produit au panier
│   ├── modifier.php       ← Modifier la quantité
│   ├── supprimer.php      ← Supprimer un produit du panier
│   └── vider.php          ← Vider tout le panier
│
├── includes/
│   ├── connexion.php      ← Connexion PDO à PostgreSQL
│   ├── panier.php         ← Fonctions de gestion du panier (sessions)
│   ├── header.php         ← En-tête commun (navbar)
│   └── footer.php         ← Pied de page commun
│
├── css/
│   └── style.css          ← Feuille de style principale
│
└── database.sql           ← Script SQL de création de la BDD
```

---

## ⚙️ Installation et lancement

### Prérequis
- PHP 8.0 ou supérieur
- PostgreSQL 13 ou supérieur
- Extension PHP `pdo_pgsql` activée

### Étape 1 – Créer la base de données

Ouvrez `psql` et exécutez :

```sql
CREATE DATABASE boutique_db;
\c boutique_db
\i database.sql
```

Ou en ligne de commande :
```bash
psql -U postgres -c "CREATE DATABASE boutique_db;"
psql -U postgres -d boutique_db -f database.sql
```

### Étape 2 – Configurer la connexion

Ouvrez `includes/connexion.php` et modifiez :

```php
define('DB_USER', 'postgres');           // Votre utilisateur PostgreSQL
define('DB_PASS', 'votre_mot_de_passe'); // Votre mot de passe
```

### Étape 3 – Lancer le serveur PHP

```bash
cd panier_php
php -S localhost:8000
```

Puis ouvrez votre navigateur sur : **http://localhost:8000**

---

## 🗄️ Structure de la base de données

### Table `produits`
| Colonne     | Type           | Description          |
|-------------|----------------|----------------------|
| id          | SERIAL PK      | Identifiant unique   |
| nom         | VARCHAR(100)   | Nom du produit       |
| description | TEXT           | Description          |
| prix        | NUMERIC(10,2)  | Prix en euros        |
| stock       | INTEGER        | Quantité en stock    |
| image       | VARCHAR(255)   | Nom du fichier image |
| created_at  | TIMESTAMP      | Date de création     |

### Table `commandes`
| Colonne     | Type           | Description              |
|-------------|----------------|--------------------------|
| id          | SERIAL PK      | Identifiant unique       |
| nom_client  | VARCHAR(100)   | Nom du client            |
| email       | VARCHAR(150)   | Email du client          |
| total       | NUMERIC(10,2)  | Montant total            |
| statut      | VARCHAR(20)    | en_attente/confirmee/... |
| created_at  | TIMESTAMP      | Date de la commande      |

### Table `details_commande`
| Colonne       | Type          | Description              |
|---------------|---------------|--------------------------|
| id            | SERIAL PK     | Identifiant unique       |
| commande_id   | INTEGER FK    | Référence à commandes    |
| produit_id    | INTEGER FK    | Référence à produits     |
| quantite      | INTEGER       | Quantité commandée       |
| prix_unitaire | NUMERIC(10,2) | Prix au moment de l'achat|
| sous_total    | NUMERIC(10,2) | Calculé automatiquement  |

---

## ✅ Fonctionnalités

- [x] Consulter la liste des produits (depuis BDD)
- [x] Ajouter un produit au panier (session PHP)
- [x] Modifier la quantité d'un article
- [x] Supprimer un article du panier
- [x] Voir le total du panier en temps réel
- [x] Vider tout le panier
- [x] Valider la commande (enregistrement en BDD)
- [x] Mise à jour automatique du stock
- [x] Interface HTML/CSS responsive et moderne
- [x] Connexion PDO sécurisée avec requêtes préparées

---

## 🛡️ Sécurité

- Toutes les entrées utilisateur sont échappées avec `htmlspecialchars()`
- Les requêtes SQL utilisent des **requêtes préparées PDO** (protection injection SQL)
- Les transactions sont utilisées pour la validation de commande
