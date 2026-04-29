<?php
// ============================================================
//  panier.php — Page d'affichage et gestion du panier
// ============================================================
$page_title = 'TechShop – Mon Panier';
require_once 'includes/connexion.php';
require_once 'includes/panier.php';
require_once 'includes/header.php';

$articles = getPanier();
$total    = calculerTotal();
?>

<div class="container">

    <!-- HERO -->
    <div class="page-hero reveal">
        <p class="section-tag">Mon Panier</p>
        <h1 class="page-title">🛒 Mon <span>Panier</span></h1>
        <p class="page-subtitle">
            <?= nombreArticles() ?> article(s) · Total :
            <strong><?= afficherPrix($total) ?></strong>
        </p>
    </div>

    <!-- ALERTES -->
    <?php if (isset($_GET['supprime']) && $_GET['supprime'] === 'ok'): ?>
        <div class="alert alert-success">🗑️ Article supprimé du panier.</div>
    <?php endif; ?>
    <?php if (isset($_GET['modifie']) && $_GET['modifie'] === 'ok'): ?>
        <div class="alert alert-success">✅ Quantité mise à jour.</div>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <!-- PANIER VIDE -->
        <div class="panier-vide reveal">
            <div class="panier-vide-icon">🛒</div>
            <h2>Votre panier est vide</h2>
            <p>Vous n'avez pas encore ajouté de produits à votre panier.</p>
            <a href="index.php" class="btn btn-primary" style="margin-top:24px;display:inline-flex;width:auto;">
                🛍️ Découvrir nos produits
            </a>
        </div>

    <?php else: ?>

        <div class="panier-layout">

            <!-- TABLEAU DES ARTICLES -->
            <div class="panier-table-wrapper reveal">
                <table class="panier-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $item): ?>
                            <tr>
                                <td>
                                    <div class="produit-nom-cell">
                                        <span class="produit-emoji">📦</span>
                                        <span><?= htmlspecialchars($item['nom']) ?></span>
                                    </div>
                                </td>
                                <td class="prix-cell"><?= afficherPrix($item['prix']) ?></td>
                                <td>
                                    <form method="POST" action="actions/modifier.php" class="form-quantite">
                                        <input type="hidden" name="produit_id" value="<?= $item['produit_id'] ?>">
                                        <div class="quantite-group">
                                            <input type="number" name="quantite"
                                                   value="<?= $item['quantite'] ?>"
                                                   min="1" max="99"
                                                   class="quantite-input">
                                            <button type="submit" class="btn-quantite" title="Mettre à jour">↻</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="sous-total-cell">
                                    <?= afficherPrix($item['prix'] * $item['quantite']) ?>
                                </td>
                                <td>
                                    <button
                                        onclick="afficherConfirm(
                                            'Supprimer « <?= htmlspecialchars(addslashes($item['nom'])) ?> » du panier ?',
                                            'actions/supprimer.php?id=<?= $item['produit_id'] ?>'
                                        )"
                                        class="btn-supprimer"
                                        title="Supprimer">
                                        🗑️
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- ACTIONS BAS DU TABLEAU -->
                <div class="panier-actions">
                    <a href="index.php" class="btn btn-outline">← Continuer les achats</a>
                    <button
                        onclick="afficherConfirm('Vider tout le panier ?', 'actions/vider.php')"
                        class="btn btn-danger">
                        🗑️ Vider le panier
                    </button>
                </div>
            </div>

            <!-- RÉCAPITULATIF & COMMANDE -->
            <div class="total-box reveal reveal-delay-2">
                <p style="font-family:var(--font-head);font-size:1.1rem;font-weight:700;margin-bottom:20px;">
                    Récapitulatif
                </p>

                <?php foreach ($articles as $item): ?>
                    <div class="total-row">
                        <span><?= htmlspecialchars($item['nom']) ?> ×<?= $item['quantite'] ?></span>
                        <span><?= afficherPrix($item['prix'] * $item['quantite']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="total-final">
                    <span class="label">Total</span>
                    <span class="amount"><?= afficherPrix($total) ?></span>
                </div>

                <a href="commande.php" class="btn btn-success" style="margin-top:24px;width:100%;justify-content:center;">
                    ✅ Passer la commande
                </a>
            </div>

        </div>

    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
