<?php
// ============================================================
//  includes/panier.php
//  Gestion du panier avec les sessions PHP
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialiser le panier dans la session s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// ─── Ajouter un produit au panier ────────────────────────────
function ajouterAuPanier(int $produit_id, string $nom, float $prix, int $quantite = 1): void {
    if (isset($_SESSION['panier'][$produit_id])) {
        $_SESSION['panier'][$produit_id]['quantite'] += $quantite;
    } else {
        $_SESSION['panier'][$produit_id] = [
            'produit_id' => $produit_id,
            'nom'        => $nom,
            'prix'       => $prix,
            'quantite'   => $quantite,
        ];
    }
}

// ─── Modifier la quantité d'un produit ───────────────────────
function modifierQuantite(int $produit_id, int $quantite): void {
    if ($quantite <= 0) {
        supprimerDuPanier($produit_id);
        return;
    }
    if (isset($_SESSION['panier'][$produit_id])) {
        $_SESSION['panier'][$produit_id]['quantite'] = $quantite;
    }
}

// ─── Supprimer un produit du panier ──────────────────────────
function supprimerDuPanier(int $produit_id): void {
    unset($_SESSION['panier'][$produit_id]);
}

// ─── Vider le panier ─────────────────────────────────────────
function viderPanier(): void {
    $_SESSION['panier'] = [];
}

// ─── Calculer le total du panier ─────────────────────────────
function calculerTotal(): float {
    $total = 0;
    foreach ($_SESSION['panier'] as $item) {
        $total += $item['prix'] * $item['quantite'];
    }
    return round($total, 2);
}

// ─── Nombre d'articles dans le panier ────────────────────────
function nombreArticles(): int {
    $total = 0;
    foreach ($_SESSION['panier'] as $item) {
        $total += $item['quantite'];
    }
    return $total;
}

// ─── Récupérer le contenu du panier ──────────────────────────
function getPanier(): array {
    return $_SESSION['panier'] ?? [];
}
