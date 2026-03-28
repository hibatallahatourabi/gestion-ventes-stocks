/* ============================================================
   VENTE.JS — Logique du panier côté client
   ============================================================ */

'use strict';

let panier = [];

// ── Ajouter un produit au panier ──────────────────────────────
function ajouterAuPanier(id, nom, prix, stockDispo) {
  const item = panier.find(p => p.produit_id === id);
  if (item) {
    if (item.quantite >= stockDispo) {
      afficherToast('Stock insuffisant !', 'warning');
      return;
    }
    item.quantite++;
  } else {
    panier.push({ produit_id: id, nom, prix, quantite: 1, stock: stockDispo });
  }
  renderPanier();
  afficherToast(`${nom} ajouté`, 'success');
}

// ── Modifier quantité ─────────────────────────────────────────
function modifierQty(id, delta) {
  const idx = panier.findIndex(p => p.produit_id === id);
  if (idx === -1) return;

  panier[idx].quantite += delta;

  if (panier[idx].quantite <= 0) {
    panier.splice(idx, 1);
  } else if (panier[idx].quantite > panier[idx].stock) {
    panier[idx].quantite = panier[idx].stock;
    afficherToast('Stock maximum atteint', 'warning');
  }
  renderPanier();
}

// ── Supprimer un article ──────────────────────────────────────
function supprimerItem(id) {
  panier = panier.filter(p => p.produit_id !== id);
  renderPanier();
}

// ── Vider panier ─────────────────────────────────────────────
function viderPanier() {
  panier = [];
  renderPanier();
}

// ── Calculer le total ─────────────────────────────────────────
function calculerTotal() {
  return panier.reduce((acc, item) => acc + item.prix * item.quantite, 0);
}

// ── Render panier ─────────────────────────────────────────────
function renderPanier() {
  const container = document.getElementById('panier-items');
  const totalEl   = document.getElementById('panier-total');
  const countEl   = document.getElementById('panier-count');
  const btnValider = document.getElementById('btn-valider');
  const inputPanier = document.getElementById('input-panier');

  if (!container) return;

  countEl.textContent = panier.reduce((a, i) => a + i.quantite, 0);

  if (panier.length === 0) {
    container.innerHTML = `
      <div class="panier-empty">
        <div class="empty-icon">🛒</div>
        <p>Panier vide</p>
        <small>Cliquez sur un produit pour l'ajouter</small>
      </div>`;
    totalEl.textContent  = '0,00 MAD';
    btnValider.disabled  = true;
    if (inputPanier) inputPanier.value = '';
    return;
  }

  container.innerHTML = panier.map(item => `
    <div class="panier-item">
      <div class="panier-item-icon">📦</div>
      <div class="panier-item-info">
        <div class="panier-item-name">${escapeHtml(item.nom)}</div>
        <div class="panier-item-price">${(item.prix * item.quantite).toFixed(2)} MAD</div>
      </div>
      <div class="qty-ctrl">
        <button class="qty-btn" onclick="modifierQty(${item.produit_id}, -1)">−</button>
        <span class="qty-val">${item.quantite}</span>
        <button class="qty-btn" onclick="modifierQty(${item.produit_id}, +1)">+</button>
      </div>
      <button class="remove-btn" onclick="supprimerItem(${item.produit_id})">✕</button>
    </div>
  `).join('');

  const total = calculerTotal();
  totalEl.textContent = total.toFixed(2) + ' MAD';
  btnValider.disabled = false;

  // Sync avec le champ hidden pour le POST
  if (inputPanier) inputPanier.value = JSON.stringify(panier);
}

// ── Recherche produits ────────────────────────────────────────
const searchInput = document.getElementById('search-produit');
if (searchInput) {
  searchInput.addEventListener('input', function () {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.produit-card').forEach(card => {
      const match = card.dataset.nom.toLowerCase().includes(term) ||
                    card.dataset.cat.toLowerCase().includes(term);
      card.style.display = match ? '' : 'none';
    });
  });
}

// ── Filtre catégorie ──────────────────────────────────────────
const catFilter = document.getElementById('filter-categorie');
if (catFilter) {
  catFilter.addEventListener('change', function () {
    const val = this.value;
    document.querySelectorAll('.produit-card').forEach(card => {
      card.style.display = (!val || card.dataset.cat_id === val) ? '' : 'none';
    });
  });
}

// ── Toast notification ────────────────────────────────────────
function afficherToast(msg, type = 'success') {
  const toast = document.createElement('div');
  const colors = { success: '#2dd98f', warning: '#f7c04f', error: '#f74f4f' };
  toast.style.cssText = `
    position:fixed; bottom:24px; right:24px; z-index:9999;
    background:#181c25; border:1px solid ${colors[type] || colors.success};
    color:${colors[type] || colors.success}; padding:10px 18px;
    border-radius:10px; font-size:.85rem; font-family:'Inter',sans-serif;
    box-shadow:0 6px 24px rgba(0,0,0,.4);
    animation: slideIn .2s ease;
  `;
  toast.textContent = msg;
  document.body.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .3s'; setTimeout(() => toast.remove(), 300); }, 2200);
}

// ── Escape HTML ───────────────────────────────────────────────
function escapeHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Style toast ───────────────────────────────────────────────
const style = document.createElement('style');
style.textContent = `@keyframes slideIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }`;
document.head.appendChild(style);
