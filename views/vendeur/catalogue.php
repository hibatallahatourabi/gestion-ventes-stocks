<?php
/**
 * views/vendeur/catalogue.php
 *
 * Variables attendues :
 *   $produits   (array)
 *   $categories (array)
 */

$pageTitle    = "Catalogue";
$pageSubtitle = "Tous les produits disponibles";
$activeNav    = "catalogue";
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Recherche et filtres -->
<div style="display:flex;gap:12px;margin-bottom:20px;" class="fade-in">
  <div style="position:relative;flex:1;">
    <span style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);">🔍</span>
    <input type="text" id="table-search" class="form-control"
           placeholder="Rechercher un produit…"
           style="padding-left:40px;">
  </div>
  <select id="filter-cat" class="form-control" style="max-width:200px;">
    <option value="">Toutes catégories</option>
    <?php foreach ($categories ?? [] as $cat): ?>
      <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
    <?php endforeach; ?>
  </select>
</div>

<!-- Grille produits -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;" class="fade-in fade-in-1">
  <?php if (!empty($produits)): ?>
    <?php foreach ($produits as $p): ?>
      <?php
        $outOfStock = $p['quantite'] <= 0;
        $lowStock   = !$outOfStock && $p['quantite'] <= 5;
        $icons = ['Claviers'=>'⌨️','Souris'=>'🖱️','Ecrans'=>'🖥️','Casques'=>'🎧','Webcams'=>'📷','Stockage'=>'💾','Cartes'=>'🎮','Accessoires'=>'🔌'];
        $ico = '📦';
        foreach ($icons as $k => $v) {
            if (stripos($p['categorie_nom'], $k) !== false) { $ico = $v; break; }
        }
      ?>
      <div class="card" style="<?= $outOfStock ? 'opacity:.55' : '' ?>"
           data-nom="<?= htmlspecialchars($p['nom']) ?>"
           data-cat_id="<?= $p['categorie_id'] ?>">
        <div style="text-align:center;font-size:2.5rem;margin-bottom:14px;padding:16px;background:var(--bg-secondary);border-radius:var(--radius);">
          <?= $ico ?>
        </div>
        <div style="font-weight:700;font-size:.95rem;margin-bottom:4px;"><?= htmlspecialchars($p['nom']) ?></div>
        <div style="font-size:.78rem;color:var(--text-muted);margin-bottom:12px;">
          <?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 60, '…')) ?>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
          <span style="font-family:var(--font-display);font-weight:700;font-size:1.1rem;color:var(--accent-light);">
            <?= number_format($p['prix'], 2, ',', ' ') ?> MAD
          </span>
          <span class="badge <?= $outOfStock ? 'badge-danger' : ($lowStock ? 'badge-warning' : 'badge-success') ?>">
            <?= $outOfStock ? 'Rupture' : $p['quantite'].' en stock' ?>
          </span>
        </div>
        <span class="badge badge-blue" style="font-size:.68rem;"><?= htmlspecialchars($p['categorie_nom']) ?></span>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
      Aucun produit trouvé.
    </div>
  <?php endif; ?>
</div>

<script>
const filterCat = document.getElementById('filter-cat');
const tableSearch = document.getElementById('table-search');

function filterProduits() {
  const term = tableSearch.value.toLowerCase();
  const cat  = filterCat.value;
  document.querySelectorAll('[data-nom]').forEach(card => {
    const matchNom = card.dataset.nom.toLowerCase().includes(term);
    const matchCat = !cat || card.dataset.cat_id === cat;
    card.style.display = matchNom && matchCat ? '' : 'none';
  });
}

tableSearch.addEventListener('input', filterProduits);
filterCat.addEventListener('change', filterProduits);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
