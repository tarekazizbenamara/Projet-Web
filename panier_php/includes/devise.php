<?php
// ============================================================
//  includes/devise.php
//  Gestion des devises et pays
// ============================================================

if (session_status() === PHP_SESSION_NONE) session_start();

// Devise par défaut : Tunisie
if (!isset($_SESSION['pays'])) {
    $_SESSION['pays'] = 'TN';
}

// Changer le pays si demandé
if (isset($_GET['pays'])) {
    $_SESSION['pays'] = strtoupper($_GET['pays']);
}

// Configuration des pays : code, nom, drapeau, devise, symbole, taux par rapport à EUR
$pays_config = [
    'TN' => ['nom' => 'Tunisie',        'drapeau' => '🇹🇳', 'devise' => 'TND', 'symbole' => 'DT',  'taux' => 3.37],
    'FR' => ['nom' => 'France',         'drapeau' => '🇫🇷', 'devise' => 'EUR', 'symbole' => '€',   'taux' => 1.00],
    'US' => ['nom' => 'États-Unis',     'drapeau' => '🇺🇸', 'devise' => 'USD', 'symbole' => '$',   'taux' => 1.08],
    'GB' => ['nom' => 'Royaume-Uni',    'drapeau' => '🇬🇧', 'devise' => 'GBP', 'symbole' => '£',   'taux' => 0.85],
    'MA' => ['nom' => 'Maroc',          'drapeau' => '🇲🇦', 'devise' => 'MAD', 'symbole' => 'MAD', 'taux' => 10.80],
    'DZ' => ['nom' => 'Algérie',        'drapeau' => '🇩🇿', 'devise' => 'DZD', 'symbole' => 'DA',  'taux' => 145.0],
    'SA' => ['nom' => 'Arabie Saoudite','drapeau' => '🇸🇦', 'devise' => 'SAR', 'symbole' => 'SR',  'taux' => 4.05],
    'AE' => ['nom' => 'Émirats Arabes', 'drapeau' => '🇦🇪', 'devise' => 'AED', 'symbole' => 'AED', 'taux' => 3.97],
    'CA' => ['nom' => 'Canada',         'drapeau' => '🇨🇦', 'devise' => 'CAD', 'symbole' => 'CA$', 'taux' => 1.47],
    'DE' => ['nom' => 'Allemagne',      'drapeau' => '🇩🇪', 'devise' => 'EUR', 'symbole' => '€',   'taux' => 1.00],
];

// Pays actuel
$pays_actuel = $_SESSION['pays'];
if (!isset($pays_config[$pays_actuel])) {
    $pays_actuel = 'TN';
    $_SESSION['pays'] = 'TN';
}

$config_actuel = $pays_config[$pays_actuel];

// Fonction pour convertir et afficher un prix
function afficherPrix(float $prix_eur): string {
    global $config_actuel;
    $prix_converti = $prix_eur * $config_actuel['taux'];
    return number_format($prix_converti, 2) . ' ' . $config_actuel['symbole'];
}

// Fonction pour convertir un prix (retourne le float)
function convertirPrix(float $prix_eur): float {
    global $config_actuel;
    return round($prix_eur * $config_actuel['taux'], 2);
}
