<?php
// ============================================================
//  sav.php — Service Après-Vente (SAV)
//  Formulaire de contact + FAQ interactive
// ============================================================
$page_title = 'TechShop – Service Après-Vente';
require_once 'includes/header.php';
?>

<div class="container">

    <!-- HERO -->
    <div class="page-hero reveal">
        <p class="section-tag">Support client</p>
        <h1 class="page-title">Service <span>Après-Vente</span></h1>
        <p class="page-subtitle">
            Notre équipe est disponible du <strong>Lundi au Vendredi</strong>,
            de <strong>9h à 18h</strong>. Réponse garantie sous 24h.
        </p>
    </div>

    <!-- ALERTE RÉSULTAT FORMULAIRE -->
    <div id="sav-result" class="alert" style="display:none;"></div>

    <div class="sav-section">
        <div class="sav-grid">

            <!-- ── FORMULAIRE DE CONTACT ── -->
            <div class="reveal">
                <p class="section-tag">📨 Nous contacter</p>
                <h2 class="section-title" style="margin-bottom:24px;">
                    Envoyer un <span>message</span>
                </h2>

                <div class="contact-card">
                    <form id="form-sav" novalidate>

                        <div class="form-group">
                            <label for="sav-nom">Votre nom complet</label>
                            <input type="text" id="sav-nom" name="nom"
                                   placeholder="ex : Ahmed Ben Ali" autocomplete="name">
                        </div>

                        <div class="form-group">
                            <label for="sav-email">Adresse email</label>
                            <input type="email" id="sav-email" name="email"
                                   placeholder="ex : ahmed@mail.com" autocomplete="email">
                        </div>

                        <div class="form-group">
                            <label for="sav-sujet">Sujet</label>
                            <select id="sav-sujet" name="sujet">
                                <option value="">— Choisir un sujet —</option>
                                <option value="retour">Retour produit</option>
                                <option value="livraison">Problème de livraison</option>
                                <option value="garantie">Garantie / Réparation</option>
                                <option value="remboursement">Remboursement</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="sav-message">Votre message</label>
                            <textarea id="sav-message" name="message"
                                      placeholder="Décrivez votre problème en détail…"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="font-size:15px;padding:14px;">
                            📨 Envoyer le message
                        </button>

                    </form>
                </div>

                <!-- Infos de contact -->
                <div style="margin-top:24px;">
                    <div class="contact-card">
                        <div class="contact-info-row">
                            <div class="contact-info-icon">📧</div>
                            <div>
                                <div style="font-weight:600;font-size:14px;color:var(--text);">Email</div>
                                <div>support@techshop.tn</div>
                            </div>
                        </div>
                        <div class="contact-info-row">
                            <div class="contact-info-icon">📞</div>
                            <div>
                                <div style="font-weight:600;font-size:14px;color:var(--text);">Téléphone</div>
                                <div>+216 71 000 000</div>
                            </div>
                        </div>
                        <div class="contact-info-row">
                            <div class="contact-info-icon">🕐</div>
                            <div>
                                <div style="font-weight:600;font-size:14px;color:var(--text);">Horaires</div>
                                <div>Lun–Ven : 9h–18h · Sam : 9h–13h</div>
                            </div>
                        </div>
                        <div class="contact-info-row">
                            <div class="contact-info-icon">📍</div>
                            <div>
                                <div style="font-weight:600;font-size:14px;color:var(--text);">Adresse</div>
                                <div>Tunis, Tunisie</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── FAQ ── -->
            <div class="reveal reveal-delay-2">
                <p class="section-tag">❓ Questions fréquentes</p>
                <h2 class="section-title" style="margin-bottom:24px;">
                    FAQ
                </h2>

                <div class="faq-list">

                    <div class="faq-item">
                        <button class="faq-question">
                            Comment retourner un produit ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Vous disposez de <strong>14 jours</strong> après réception pour retourner un produit.
                            Il doit être dans son emballage d'origine, non utilisé. Contactez-nous par email
                            ou via le formulaire pour obtenir un bon de retour gratuit.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Quels sont les délais de livraison ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            La livraison standard prend <strong>2 à 5 jours ouvrables</strong> en Tunisie.
                            Pour les commandes internationales, comptez 7 à 14 jours.
                            Un email de confirmation avec numéro de suivi vous est envoyé dès l'expédition.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Ma commande est-elle garantie ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Tous nos produits bénéficient d'une <strong>garantie fabricant de 12 mois minimum</strong>.
                            Certains produits (ordinateurs, écrans) ont une garantie étendue de 24 mois.
                            En cas de panne, contactez notre SAV pour une prise en charge rapide.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Comment suivre ma commande ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Après validation de votre commande, vous recevez un email avec votre
                            <strong>numéro de suivi</strong>. Vous pouvez suivre votre colis en temps réel
                            sur le site du transporteur. En cas de problème, notre équipe est disponible.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Puis-je modifier ou annuler ma commande ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Vous pouvez modifier ou annuler votre commande <strong>dans les 2 heures</strong>
                            suivant la validation. Passé ce délai, si la commande est expédiée,
                            vous devrez effectuer un retour après réception.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Quels modes de paiement acceptez-vous ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Nous acceptons : <strong>carte bancaire</strong> (Visa, Mastercard),
                            <strong>virement bancaire</strong>, <strong>paiement à la livraison</strong>
                            (disponible en Tunisie uniquement), et <strong>chèque</strong> pour les entreprises.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Proposez-vous des remboursements ?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Oui, en cas de produit défectueux ou non conforme, nous procédons à un
                            <strong>remboursement intégral</strong> sous 5 à 10 jours ouvrables.
                            Le remboursement s'effectue par le même moyen de paiement utilisé lors de l'achat.
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
