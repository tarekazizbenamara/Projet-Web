<?php
// ============================================================
//  includes/connexion.php
//  Connexion à PostgreSQL via PDO
// ============================================================

define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'boutique_db');
define('DB_USER', 'postgres');       // Changer selon votre config
define('DB_PASS', '55389100Aziz'); // Changer selon votre config

function getConnexion(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("<div style='font-family:Arial;color:red;padding:20px;'>
                    <h2>❌ Erreur de connexion à la base de données</h2>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                    <p>Vérifiez vos paramètres dans <code>includes/connexion.php</code></p>
                 </div>");
        }
    }

    return $pdo;
}
