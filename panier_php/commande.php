<?php
// ============================================================
//  commande.php — Validation et enregistrement de la commande
// ============================================================
$page_title = 'TechShop – Valider ma commande';
require_once 'includes/connexion.php';
require_once 'includes/panier.php';
require_once 'includes/header.php';

$articles = getPanier();
$total    = calculerTotal();
$erreurs  = [];
$succes   = false;
$commande_id = null;

if (empty($articles)) { header('Location: panier.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom']   ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($nom))                                    $erreurs[] = "Le nom est obligatoire.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'email est invalide.";

    if (empty($erreurs)) {
        $pdo = getConnexion();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO commandes (nom_client, email, total, statut) VALUES (:nom, :email, :total, 'confirmee') RETURNING id");
            $stmt->execute([':nom' => $nom, ':email' => $email, ':total' => $total]);
            $commande_id = $stmt->fetchColumn();

            $stmt2 = $pdo->prepare("INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (:cid, :pid, :qty, :prix)");
            foreach ($articles as $item) {
                $stmt2->execute([':cid' => $commande_id, ':pid' => $item['produit_id'], ':qty' => $item['quantite'], ':prix' => $item['prix']]);
                $pdo->prepare("UPDATE produits SET stock = stock - :q WHERE id = :id")->execute([':q' => $item['quantite'], ':id' => $item['produit_id']]);
            }

            $pdo->commit();
            viderPanier();
            $succes = true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<div class="container">

    <?php if ($succes): ?>
        <div class="confirmation-box">
            <div class="check">🎉</div>
            <h1>Commande confirmée !</h1>
            <p>Merci <strong><?= htmlspecialchars($nom) ?></strong> pour votre achat.</p>
            <p>Numéro de commande : <strong>#<?= $commande_id ?></strong></p>
            <p style="margin-top:8px;">
                Total : <strong style="color:var(--accent);"><?= afficherPrix($total) ?></strong>
            </p>
            <p style="font-size:13px;color:var(--text-light);margin-top:6px;">
                Récapitulatif envoyé à <?= htmlspecialchars($email) ?>
            </p>
            <a href="index.php" class="btn btn-primary" style="margin-top:32px;display:inline-flex;width:auto;">
                Retour à la boutique
            </a>
        </div>

    <?php else: ?>
        <div class="page-hero reveal">
            <p class="section-tag">Paiement</p>
            <h1 class="page-title">Valider ma <span>commande</span></h1>
            <p class="page-subtitle">Remplissez vos informations pour finaliser l'achat</p>
        </div>

        <?php foreach ($erreurs as $err): ?>
            <div class="alert alert-error">❌ <?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>

        <div style="display:grid;grid-template-columns:1fr 380px;gap:32px;align-items:start;flex-wrap:wrap;">

            <div class="form-section reveal">
                <h2 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:24px;">
                    Vos informations
                </h2>
                <form method="POST" action="commande.php">
                    <div class="form-group">
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                               placeholder="ex : Ahmed Ben Ali" required autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" id="email" name="email"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                               placeholder="ex : ahmed@mail.com" required autocomplete="email">
                    </div>
                    <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap;">
                        <a href="panier.php" class="btn btn-outline">← Retour au panier</a>
                        <button type="submit" class="btn btn-success">✅ Confirmer la commande</button>
                    </div>
                </form>
            </div>

            <div class="total-box reveal reveal-delay-2">
                <p style="font-family:var(--font-head);font-size:1rem;font-weight:700;margin-bottom:16px;">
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
            </div>

        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
