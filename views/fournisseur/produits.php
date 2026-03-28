<?php
/**
 * views/fournisseur/produits.php
 *
 * Variables attendues :
 *   $produits       (array) — produits du fournisseur avec stock
 *   $categories     (array)
 *   $fournisseur_id (int)
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Mes Produits";
$pageSubtitle = "Produits fournis & état du stock";
$activeNav    = "produits";
$topbarActions = '<a href="?action=add_produit" class="btn btn-primary btn-sm">+ Ajouter un produit</a>';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- ══ FORMULAIRE AJOUT PRODUIT ═══════════════════════════════ -->
<?php if (isset($_GET['action']) && $_GET['action'] === 'add_produit'): ?>
<div class="card mb-24 fade-in">
  <div class="card-title">+ Ajouter un produit</div>
  <form method="POST" action="?action=add_produit">
    <input type="hidden" name="fournisseur_id" value="<?= $fournisseur_id ?? $_SESSION['utilisateur']['id'] ?>">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nom</label>
        <input class="form-control" type="text" name="nom" required placeholder="Nom du produit">
      </div>
      <div class="form-group">
        <label class="form-label">Prix (MAD)</label>
        <input class="form-control" type="number" name="prix" required step="0.01" min="0">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" placeholder="Description…"></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Catégorie</label>
        <select class="form-control" name="categorie_id" required>
          <option value="">— Sélectionner —</option>
          <?php foreach ($categories ?? [] as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Quantité initiale</label>
        <input class="form-control" type="number" name="quantite" value="0" min="0">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Seuil d'alerte</label>
        <input class="form-control" type="number" name="seuilAlerte" value="5" min="0">
      </div>
      <div class="form-group">
        <label class="form-label">Image (nom de fichier)</label>
        <input class="form-control" type="text" name="image" placeholder="produit.jpg">
      </div>
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary">Ajouter le produit</button>
      <a href="produits.php" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<?php endif; ?>

<!-- ══ TABLEAU PRODUITS FOURNISSEUR ═══════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">📦 Mes produits référencés</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher…" style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Produit</th>
          <th>Catégorie</th>
          <th>Prix</th>
          <th>Stock</th>
          <th>Seuil</th>
          <th>Statut</th>
          <th>Réappro.</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($produits)): ?>
          <?php foreach ($produits as $p): ?>
            <?php
              if ($p['quantite'] == 0) {
                  $st = ['Rupture', 'badge-danger'];
              } elseif ($p['quantite'] <= $p['seuilAlerte']) {
                  $st = ['Alerte', 'badge-warning'];
              } else {
                  $st = ['OK', 'badge-success'];
              }
            ?>
            <tr>
              <td>
                <div style="font-weight:600;"><?= htmlspecialchars($p['nom']) ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);"><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 40, '…')) ?></div>
              </td>
              <td><span class="badge badge-blue"><?= htmlspecialchars($p['categorie_nom']) ?></span></td>
              <td class="text-mono" style="color:var(--accent-light);"><?= number_format($p['prix'], 2, ',', ' ') ?> MAD</td>
              <td style="font-family:var(--font-display);font-weight:700;"><?= $p['quantite'] ?></td>
              <td class="text-muted text-mono"><?= $p['seuilAlerte'] ?></td>
              <td><span class="badge <?= $st[1] ?>"><?= $st[0] ?></span></td>
              <td>
                <form method="POST" action="?action=reappro" style="display:flex;gap:6px;align-items:center;">
                  <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                  <input class="form-control" type="number" name="quantite_ajoutee"
                         placeholder="Qté" min="1" style="width:70px;padding:5px 8px;">
                  <button type="submit" class="btn btn-success btn-sm">+ Stock</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">
              Vous n'avez aucun produit référencé.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
