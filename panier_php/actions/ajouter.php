<?php
// ============================================================
//  actions/ajouter.php
//  Action : ajouter un produit au panier
// ============================================================

require_once '../includes/panier.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit_id = (int)   ($_POST['produit_id'] ?? 0);
    $nom        = trim(    $_POST['nom']        ?? '');
    $prix       = (float) ($_POST['prix']       ?? 0);

    if ($produit_id > 0 && !empty($nom) && $prix > 0) {
        ajouterAuPanier($produit_id, $nom, $prix);
        header('Location: ../index.php?ajout=ok');
    } else {
        header('Location: ../index.php?ajout=erreur');
    }
} else {
    header('Location: ../index.php');
}
exit;
