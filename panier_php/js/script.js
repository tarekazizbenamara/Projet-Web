/**
 * script.js — TechShop
 * JavaScript ES6 — Animations, interactions, UX
 * Fichier externe lié à toutes les pages
 */

'use strict';

/* ============================================================
   1. PAGE LOADER
   ============================================================ */
function initLoader() {
  const loader = document.getElementById('loader');
  if (!loader) return;

  // Cacher le loader après 1.6s (fin de l'animation de la barre)
  setTimeout(() => {
    loader.classList.add('hidden');
  }, 1600);
}

/* ============================================================
   2. NAVBAR — shadow au scroll
   ============================================================ */
function initNavbar() {
  const nav = document.querySelector('nav');
  if (!nav) return;

  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
  }, { passive: true });
}

/* ============================================================
   3. SCROLL REVEAL — éléments apparaissent au scroll
   ============================================================ */
function initScrollReveal() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target); // Ne s'anime qu'une fois
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  elements.forEach(el => observer.observe(el));
}

/* ============================================================
   4. POPUP DE CONFIRMATION PERSONNALISÉE
   ============================================================ */
function afficherConfirm(message, url) {
  const overlay = document.getElementById('overlay');
  const msgEl   = document.getElementById('overlay-msg');
  const btnEl   = document.getElementById('overlay-btn');

  if (!overlay || !msgEl || !btnEl) return;

  msgEl.textContent = message;
  btnEl.href = url;
  overlay.style.display = 'flex';
}

function fermerConfirm() {
  const overlay = document.getElementById('overlay');
  if (overlay) overlay.style.display = 'none';
}

// Fermer en cliquant sur le fond
document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('overlay');
  if (overlay) {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) fermerConfirm();
    });
  }
});

/* ============================================================
   5. SÉLECTEUR DE PAYS
   ============================================================ */
function togglePays() {
  const dropdown = document.getElementById('pays-dropdown');
  if (!dropdown) return;
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

// Fermer le dropdown en cliquant ailleurs
document.addEventListener('click', (e) => {
  if (!e.target.closest('.pays-selector')) {
    const dropdown = document.getElementById('pays-dropdown');
    if (dropdown) dropdown.style.display = 'none';
  }
});

/* ============================================================
   6. FAQ ACCORDÉON
   ============================================================ */
function initFaq() {
  const questions = document.querySelectorAll('.faq-question');
  if (!questions.length) return;

  questions.forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const isOpen = item.classList.contains('open');

      // Fermer tous les autres
      document.querySelectorAll('.faq-item.open').forEach(el => {
        el.classList.remove('open');
      });

      // Ouvrir celui-ci si pas déjà ouvert
      if (!isOpen) item.classList.add('open');
    });
  });
}

/* ============================================================
   7. FORMULAIRE SAV — validation et animation
   ============================================================ */
function initFormSav() {
  const form = document.getElementById('form-sav');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    const nom     = form.querySelector('#sav-nom').value.trim();
    const email   = form.querySelector('#sav-email').value.trim();
    const message = form.querySelector('#sav-message').value.trim();
    const result  = document.getElementById('sav-result');

    // Validation simple
    if (!nom || !email || !message) {
      showFormResult(result, 'error', '❌ Veuillez remplir tous les champs.');
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showFormResult(result, 'error', '❌ Adresse email invalide.');
      return;
    }

    // Simulation envoi (succès)
    const btn = form.querySelector('button[type="submit"]');
    btn.textContent = 'Envoi en cours…';
    btn.disabled = true;

    setTimeout(() => {
      showFormResult(result, 'success', '✅ Message envoyé ! Notre équipe vous répondra dans 24h.');
      form.reset();
      btn.textContent = '📨 Envoyer le message';
      btn.disabled = false;
    }, 1200);
  });
}

function showFormResult(el, type, message) {
  if (!el) return;
  el.className = `alert alert-${type === 'error' ? 'error' : 'success'}`;
  el.textContent = message;
  el.style.display = 'flex';

  // Auto-cacher après 5s
  setTimeout(() => { el.style.display = 'none'; }, 5000);
}

/* ============================================================
   8. ANIMATION 3D SUR LES CARTES (mouse tilt)
   ============================================================ */
function initCard3D() {
  const cards = document.querySelectorAll('.card-produit, .card-bestseller');

  cards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width  - 0.5; // -0.5 à 0.5
      const y = (e.clientY - rect.top)  / rect.height - 0.5;

      const tiltX = (-y * 8).toFixed(2);
      const tiltY = ( x * 8).toFixed(2);

      card.style.transform = `perspective(800px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translateY(-6px)`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
      card.style.transition = 'transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
      setTimeout(() => { card.style.transition = ''; }, 500);
    });
  });
}

/* ============================================================
   9. BOUTON "AJOUTER AU PANIER" — feedback visuel
   ============================================================ */
function initAddToCartFeedback() {
  document.querySelectorAll('form[action*="ajouter"]').forEach(form => {
    form.addEventListener('submit', (e) => {
      const btn = form.querySelector('button[type="submit"]');
      if (!btn) return;

      const original = btn.textContent;
      btn.textContent = '✓ Ajouté !';
      btn.style.background = 'var(--success)';
      btn.disabled = true;

      setTimeout(() => {
        btn.textContent = original;
        btn.style.background = '';
        btn.disabled = false;
      }, 800);
    });
  });
}

/* ============================================================
   10. COMPTEUR ANIMÉ DES PRIX (best sellers)
   ============================================================ */
function animerPrix() {
  document.querySelectorAll('.bs-prix[data-target]').forEach(el => {
    const target = parseFloat(el.dataset.target);
    const suffix = el.dataset.suffix || '';
    let current = 0;
    const step = target / 40;
    const interval = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current.toFixed(2) + ' ' + suffix;
      if (current >= target) clearInterval(interval);
    }, 25);
  });
}

/* ============================================================
   INITIALISATION GLOBALE
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  initLoader();
  initNavbar();
  initScrollReveal();
  initFaq();
  initFormSav();
  initCard3D();
  initAddToCartFeedback();
});
