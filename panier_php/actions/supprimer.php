<?php
// ============================================================
//  actions/supprimer.php
//  Action : supprimer un produit du panier
// ============================================================

require_once '../includes/panier.php';

$produit_id = (int) ($_GET['id'] ?? 0);

if ($produit_id > 0) {
    supprimerDuPanier($produit_id);
}

header('Location: ../panier.php?supprime=ok');
exit;
