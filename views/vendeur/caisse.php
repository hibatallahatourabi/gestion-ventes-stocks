<?php
/**
 * views/vendeur/caisse.php — Interface de vente / panier
 *
 * Variables attendues :
 *   $produits  (array) — produits avec quantite (stock), categorie_nom
 *   $categories(array) — pour le filtre
 *   $clients   (array) — liste des clients pour associer la vente
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Caisse";
$pageSubtitle = "Interface de vente";
$activeNav    = "caisse";
$extraCss     = "vente.css";
$extraJs      = "vente.js";
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<div class="caisse-layout">

  <!-- ══ CATALOGUE ════════════════════════════════════════════ -->
  <div class="catalogue-panel">
    <div class="catalogue-search">
      <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" id="search-produit" class="search-input" placeholder="Rechercher un produit…">
      </div>
      <select id="filter-categorie" class="filter-select">
        <option value="">Toutes catégories</option>
        <?php foreach ($categories ?? [] as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="produits-grid">
      <?php if (!empty($produits)): ?>
        <?php foreach ($produits as $p): ?>
          <?php
            $outOfStock = $p['quantite'] <= 0;
            $lowStock   = !$outOfStock && $p['quantite'] <= 5;
          ?>
          <div class="produit-card <?= $outOfStock ? 'out-of-stock' : '' ?>"
               data-nom="<?= htmlspecialchars($p['nom']) ?>"
               data-cat="<?= htmlspecialchars($p['categorie_nom']) ?>"
               data-cat_id="<?= $p['categorie_id'] ?>"
               <?php if (!$outOfStock): ?>
               onclick="ajouterAuPanier(<?= $p['id'] ?>, <?= json_encode($p['nom']) ?>, <?= $p['prix'] ?>, <?= $p['quantite'] ?>)"
               <?php endif; ?>>

            <div class="produit-thumb">
              <?php
                $icons = ['Claviers'=>'⌨️','Souris'=>'🖱️','Ecrans'=>'🖥️','Casques'=>'🎧','Webcams'=>'📷','Stockage'=>'💾','Cartes'=>'🎮','Accessoires'=>'🔌'];
                $ico = '📦';
                foreach ($icons as $k => $v) {
                    if (stripos($p['categorie_nom'], $k) !== false) { $ico = $v; break; }
                }
                echo $ico;
              ?>
            </div>

            <span class="produit-card-stock <?= $outOfStock ? 'badge badge-danger' : ($lowStock ? 'badge badge-warning' : 'badge badge-success') ?>">
              <?= $outOfStock ? 'Rupture' : $p['quantite'].' restant' . ($p['quantite'] > 1 ? 's' : '') ?>
            </span>

            <div class="produit-card-name"><?= htmlspecialchars($p['nom']) ?></div>
            <div class="produit-card-cat"><?= htmlspecialchars($p['categorie_nom']) ?></div>
            <div class="produit-card-prix"><?= number_format($p['prix'], 2, ',', ' ') ?> MAD</div>

            <?php if (!$outOfStock): ?>
              <!-- <button class="add-btn">+ Ajouter au panier</button> -->
               <button type="button" class="add-btn" 
              onclick="ajouterAuPanier(<?= $p['id'] ?>, '<?= addslashes($p['nom']) ?>', <?= $p['prix'] ?>, <?= $p['quantite'] ?>)">
        + Ajouter au panier
      </button>
            <?php else: ?>
              <button class="add-btn" disabled style="opacity:.4;cursor:not-allowed;">Indisponible</button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
          Aucun produit disponible.
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ══ PANIER ════════════════════════════════════════════════ -->
  <div class="panier-panel">
    <div class="panier-header">
      <div class="panier-title">🛒 Panier</div>
      <span class="panier-count" id="panier-count">0</span>
    </div>

    <div class="panier-items" id="panier-items">
      <div class="panier-empty">
        <div class="empty-icon">🛒</div>
        <p>Panier vide</p>
        <small>Cliquez sur un produit pour l'ajouter</small>
      </div>
    </div>

    <div class="panier-footer">
      <!-- Sélection client -->
      <div class="panier-client-select">
        <label class="form-label" style="font-size:.68rem;">Client (optionnel)</label>
        <select class="form-control" id="select-client" style="padding:8px 12px;font-size:.82rem;">
          <option value="">— Client anonyme —</option>
          <?php foreach ($clients ?? [] as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Totaux -->
      <div class="total-row">
        <span class="total-label">Sous-total</span>
        <span style="font-family:var(--font-mono);font-size:.9rem;" id="panier-total">0,00 MAD</span>
      </div>

      <!-- Bouton valider -->
      <form method="POST" action="?action=valider_vente" id="form-vente">
        <input type="hidden" name="panier" id="input-panier">
        <input type="hidden" name="client_id" id="input-client">
        <input type="hidden" name="vendeur_id" value="<?= $_SESSION['utilisateur']['id'] ?>">
        <button type="submit" class="btn-valider" id="btn-valider" disabled>
          ✅ Valider la vente
        </button>
      </form>

      <button onclick="viderPanier()"
              style="width:100%;margin-top:8px;padding:7px;background:transparent;border:1px solid var(--border);border-radius:var(--radius);color:var(--text-muted);font-size:.78rem;cursor:pointer;transition:all .18s;"
              onmouseover="this.style.borderColor='var(--danger)';this.style.color='var(--danger)'"
              onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
        🗑 Vider le panier
      </button>
    </div>
  </div>

</div>

<script>
  // Sync select client → champ hidden avant soumission
  document.getElementById('form-vente').addEventListener('submit', function() {
    document.getElementById('input-client').value = document.getElementById('select-client').value;
  });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
