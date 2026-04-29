<?php
// ============================================================
//  includes/header.php — En-tête commun + loader + liens CSS/JS
// ============================================================
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/panier.php';
require_once __DIR__ . '/devise.php';

$nb_articles   = nombreArticles();
$page_courante = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'TechShop' ?></title>

    <!-- CSS externe -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Préconnexion Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- ── PAGE LOADER ── -->
<div id="loader">
    <div class="loader-logo">Tech<span>Shop</span></div>
    <div class="loader-bar"></div>
</div>

<!-- ── POPUP CONFIRMATION ── -->
<div id="overlay">
    <div class="overlay-box">
        <div class="icon">🗑️</div>
        <p id="overlay-msg"></p>
        <div class="overlay-actions">
            <button onclick="fermerConfirm()" class="btn btn-outline">Annuler</button>
            <a id="overlay-btn" href="#" class="btn btn-danger">Confirmer</a>
        </div>
    </div>
</div>

<!-- ── NAVBAR ── -->
<nav>
    <a href="index.php" class="nav-brand">Tech<span>Shop</span></a>

    <div class="nav-links">
        <a href="index.php" class="<?= $page_courante === 'index.php' ? 'active' : '' ?>">
            🛍️ Produits
        </a>
        <a href="sav.php" class="<?= $page_courante === 'sav.php' ? 'active' : '' ?>">
            🛠️ SAV
        </a>

        <!-- Sélecteur de pays / devise -->
        <div class="pays-selector">
            <button class="pays-btn" onclick="togglePays()">
                <?= $config_actuel['drapeau'] ?>
                <?= $config_actuel['nom'] ?>
                <span style="font-size:10px;">▼</span>
            </button>
            <div class="pays-dropdown" id="pays-dropdown">
                <?php foreach ($pays_config as $code => $info): ?>
                    <a href="?pays=<?= $code ?>" class="pays-option <?= $pays_actuel === $code ? 'selected' : '' ?>">
                        <span><?= $info['drapeau'] ?></span>
                        <span><?= $info['nom'] ?></span>
                        <span class="devise-tag"><?= $info['devise'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="panier.php" class="cart-badge">
            🛒 Panier
            <?php if ($nb_articles > 0): ?>
                <span style="background:white;color:var(--accent);border-radius:50%;width:22px;height:22px;
                             display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">
                    <?= $nb_articles ?>
                </span>
            <?php endif; ?>
        </a>
    </div>
</nav>
