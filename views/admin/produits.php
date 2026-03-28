<?php
/**
 * views/admin/produits.php
 *
 * Variables attendues :
 *   $produits    (array)
 *   $categories  (array)
 *   $fournisseurs(array)
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Produits";
$pageSubtitle = "Catalogue complet";
$activeNav    = "produits";
$topbarActions = '<a href="?action=add_produit" class="btn btn-primary btn-sm">+ Nouveau produit</a>';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- ══ FORMULAIRE ════════════════════════════════════════════ -->
<?php if (isset($_GET['action']) && in_array($_GET['action'], ['add_produit','edit_produit'])): ?>
  <?php
    $isEdit  = $_GET['action'] === 'edit_produit';
    $produit = $isEdit ? ($produitEdite ?? []) : [];
  ?>
<div class="card mb-24 fade-in">
  <div class="card-title"><?= $isEdit ? '✏️ Modifier le produit' : '+ Nouveau produit' ?></div>
  <form method="POST" action="?action=<?= $isEdit ? 'edit_produit' : 'add_produit' ?><?= $isEdit ? '&id='.$produit['id'] : '' ?>">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nom du produit</label>
        <input class="form-control" type="text" name="nom" required
               placeholder="Ex : Souris Logitech MX"
               value="<?= htmlspecialchars($produit['nom'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Prix (MAD)</label>
        <input class="form-control" type="number" name="prix" required step="0.01" min="0"
               placeholder="0.00"
               value="<?= htmlspecialchars($produit['prix'] ?? '') ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" placeholder="Description du produit…"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Catégorie</label>
        <select class="form-control" name="categorie_id" required>
          <option value="">— Sélectionner —</option>
          <?php foreach ($categories ?? [] as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($produit['categorie_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Fournisseur</label>
        <select class="form-control" name="fournisseur_id" required>
          <option value="">— Sélectionner —</option>
          <?php foreach ($fournisseurs ?? [] as $f): ?>
            <option value="<?= $f['id'] ?>" <?= ($produit['fournisseur_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($f['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Nom du fichier image</label>
      <input class="form-control" type="text" name="image" placeholder="produit.jpg"
             value="<?= htmlspecialchars($produit['image'] ?? '') ?>">
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Mettre à jour' : 'Créer le produit' ?></button>
      <a href="produits.php" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<?php endif; ?>

<!-- ══ TABLEAU PRODUITS ═══════════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">📦 Tous les produits</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher…" style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#ID</th>
          <th>Produit</th>
          <th>Catégorie</th>
          <th>Fournisseur</th>
          <th>Prix</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($produits)): ?>
          <?php foreach ($produits as $p): ?>
            <tr>
              <td class="text-mono text-muted">#<?= $p['id'] ?></td>
              <td>
                <div style="font-weight:600;"><?= htmlspecialchars($p['nom']) ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);margin-top:2px;">
                  <?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 50, '…')) ?>
                </div>
              </td>
              <td>
                <span class="badge badge-blue"><?= htmlspecialchars($p['categorie_nom'] ?? $p['categorie_name'] ?? '') ?></span>
              </td>
              <td class="text-muted" style="font-size:.82rem;"><?= htmlspecialchars($p['fournisseur_nom'] ?? $p['fournisseur_name'] ?? '') ?></td>
              <td>
                <span style="font-family:var(--font-display);font-weight:700;color:var(--accent-light);">
                  <?= number_format($p['prix'], 2, ',', ' ') ?> MAD
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="?action=edit_produit&id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                  <a href="?action=delete_produit&id=<?= $p['id'] ?>"
                     class="btn btn-danger btn-sm"
                     data-confirm="Supprimer «<?= htmlspecialchars($p['nom']) ?>» ?">🗑</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucun produit trouvé.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
