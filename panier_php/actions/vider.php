<?php
// ============================================================
//  actions/vider.php
//  Action : vider tout le panier
// ============================================================

require_once '../includes/panier.php';

viderPanier();

header('Location: ../panier.php');
exit;
