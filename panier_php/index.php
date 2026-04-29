<?php
// ============================================================
//  index.php — Page principale : produits + best sellers
// ============================================================
$page_title = 'TechShop – Nos Produits';
require_once 'includes/connexion.php';
require_once 'includes/header.php';

$pdo      = getConnexion();
$produits = $pdo->query("SELECT * FROM produits ORDER BY id ASC")->fetchAll();
$emojis   = ['💻', '🖱️', '⌨️', '🖥️', '📷', '🎧', '💾', '🔌'];

// Best sellers simulés (top 4 par ventes fictives décroissantes)
$bestsellers = [
    ['id'=>1, 'nom'=>'Ordinateur Portable', 'prix'=>899.99, 'emoji'=>'💻', 'ventes'=>342],
    ['id'=>4, 'nom'=>'Écran 24 pouces',     'prix'=>199.99, 'emoji'=>'🖥️', 'ventes'=>289],
    ['id'=>3, 'nom'=>'Clavier Mécanique',   'prix'=>79.99,  'emoji'=>'⌨️', 'ventes'=>215],
    ['id'=>6, 'nom'=>'Casque Audio',         'prix'=>59.99,  'emoji'=>'🎧', 'ventes'=>198],
];
?>

<div class="container">

    <!-- HERO -->
    <div class="page-hero reveal">
        <p class="section-tag">Bienvenue</p>
        <h1 class="page-title">Nos <span>Produits</span></h1>
        <p class="page-subtitle">
            <?= count($produits) ?> articles disponibles &nbsp;·&nbsp;
            Prix en <strong><?= $config_actuel['devise'] ?></strong>
            <?= $config_actuel['drapeau'] ?> <?= $config_actuel['nom'] ?>
        </p>
    </div>

    <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'ok'): ?>
        <div class="alert alert-success">✅ Produit ajouté au panier avec succès !</div>
    <?php endif; ?>

    <!-- PRODUITS -->
    <?php if (empty($produits)): ?>
        <div class="alert alert-error">⚠️ Aucun produit disponible. Vérifiez la base de données.</div>
    <?php else: ?>
        <div class="produits-grid">
            <?php foreach ($produits as $index => $produit): ?>
                <div class="card-produit reveal reveal-delay-<?= ($index % 4) + 1 ?>">
                    <div class="card-img">
                        <?= $emojis[$index % count($emojis)] ?>
                    </div>
                    <div class="card-body">
                        <div class="card-nom"><?= htmlspecialchars($produit['nom']) ?></div>
                        <div class="card-desc"><?= htmlspecialchars($produit['description']) ?></div>
                        <div class="card-prix"><?= afficherPrix($produit['prix']) ?></div>
                        <div class="card-stock">✓ En stock : <?= $produit['stock'] ?> unités</div>

                        <?php if ($produit['stock'] > 0): ?>
                            <form method="POST" action="actions/ajouter.php">
                                <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                                <input type="hidden" name="nom"        value="<?= htmlspecialchars($produit['nom']) ?>">
                                <input type="hidden" name="prix"       value="<?= $produit['prix'] ?>">
                                <button type="submit" class="btn btn-primary">🛒 Ajouter au panier</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-outline" disabled>Rupture de stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ── BEST SELLERS ── -->
    <div class="bestsellers-section reveal">
        <div class="section-header">
            <div>
                <p class="section-tag">🏆 Top ventes</p>
                <h2 class="section-title">Meilleures <span>Ventes</span></h2>
            </div>
            <p style="color:rgba(255,255,255,0.4);font-size:13px;">Mis à jour en temps réel</p>
        </div>

        <div class="bestsellers-grid">
            <?php foreach ($bestsellers as $i => $bs): ?>
                <div class="card-bestseller">
                    <div class="bs-rank">#<?= $i + 1 ?></div>
                    <div class="bs-emoji"><?= $bs['emoji'] ?></div>
                    <div class="bs-nom"><?= htmlspecialchars($bs['nom']) ?></div>
                    <div class="bs-prix"><?= afficherPrix($bs['prix']) ?></div>
                    <div class="bs-ventes">🔥 <?= $bs['ventes'] ?> ventes ce mois</div>
                    <form method="POST" action="actions/ajouter.php">
                        <input type="hidden" name="produit_id" value="<?= $bs['id'] ?>">
                        <input type="hidden" name="nom"        value="<?= htmlspecialchars($bs['nom']) ?>">
                        <input type="hidden" name="prix"       value="<?= $bs['prix'] ?>">
                        <button type="submit" class="bs-btn">🛒 Ajouter au panier</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
