<?php
// ============================================================
//  actions/modifier.php
//  Action : modifier la quantité d'un produit dans le panier
// ============================================================

require_once '../includes/panier.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit_id = (int) ($_POST['produit_id'] ?? 0);
    $quantite   = (int) ($_POST['quantite']   ?? 0);

    if ($produit_id > 0) {
        modifierQuantite($produit_id, $quantite);
    }
}

header('Location: ../panier.php?modifie=ok');
exit;
