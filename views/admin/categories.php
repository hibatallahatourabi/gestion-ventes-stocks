<?php
/**
 * views/admin/categories.php
 *
 * Variables attendues :
 *   $categories (array)
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Catégories";
$pageSubtitle = "Gestion des catégories de produits";
$activeNav    = "categories";
$topbarActions = '<a href="?action=add_cat" class="btn btn-primary btn-sm">+ Nouvelle catégorie</a>';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<?php if (isset($_GET['action']) && in_array($_GET['action'], ['add_cat','edit_cat'])): ?>
  <?php
    $isEdit = $_GET['action'] === 'edit_cat';
    $cat    = $isEdit ? ($catEditee ?? []) : [];
  ?>
<div class="card mb-24 fade-in">
  <div class="card-title"><?= $isEdit ? '✏️ Modifier la catégorie' : '+ Nouvelle catégorie' ?></div>
  <form method="POST" action="?action=<?= $isEdit ? 'edit_cat&id='.$cat['id'] : 'add_cat' ?>">
    <div class="form-group">
      <label class="form-label">Nom de la catégorie</label>
      <input class="form-control" type="text" name="nom" required
             placeholder="Ex : Claviers mécaniques"
             value="<?= htmlspecialchars($cat['nom'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" placeholder="Description…"><?= htmlspecialchars($cat['description'] ?? '') ?></textarea>
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Mettre à jour' : 'Créer' ?></button>
      <a href="categories.php" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card fade-in fade-in-1">
  <div class="card-title">🏷️ Toutes les catégories</div>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#ID</th>
          <th>Nom</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($categories)): ?>
          <?php foreach ($categories as $c): ?>
            <tr>
              <td class="text-mono text-muted">#<?= $c['id'] ?></td>
              <td><span style="font-weight:600;"><?= htmlspecialchars($c['nom']) ?></span></td>
              <td class="text-muted" style="font-size:.82rem;"><?= htmlspecialchars($c['description'] ?? '—') ?></td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="?action=edit_cat&id=<?= $c['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                  <a href="?action=delete_cat&id=<?= $c['id'] ?>"
                     class="btn btn-danger btn-sm"
                     data-confirm="Supprimer «<?= htmlspecialchars($c['nom']) ?>» ?">🗑</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucune catégorie.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
