<?php
/**
 * views/admin/stocks.php
 *
 * Variables attendues :
 *   $stocks   (array) — tous les stocks avec produit_nom, prix, quantite, seuilAlerte
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Gestion des Stocks";
$pageSubtitle = "Niveaux et alertes";
$activeNav    = "stocks";
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- ══ LÉGENDE ═══════════════════════════════════════════════ -->
<div style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;" class="fade-in">
  <span class="badge badge-success">● Stock OK</span>
  <span class="badge badge-warning">● Proche du seuil</span>
  <span class="badge badge-danger">● Rupture / Alerte</span>
</div>

<!-- ══ TABLEAU STOCKS ════════════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">🏭 État du stock</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher…" style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Produit</th>
          <th>Prix unitaire</th>
          <th>Quantité</th>
          <th>Seuil alerte</th>
          <th>Niveau</th>
          <th>Statut</th>
          <th>Modifier</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($stocks)): ?>
          <?php foreach ($stocks as $s): ?>
            <?php
              $pct  = $s['seuilAlerte'] > 0 ? min(100, round($s['quantite'] / ($s['seuilAlerte'] * 2) * 100)) : 100;
              $pct  = max(0, $pct);
              if ($s['quantite'] == 0) {
                  $statut = ['Rupture', 'badge-danger', 'stock-danger'];
              } elseif ($s['quantite'] <= $s['seuilAlerte']) {
                  $statut = ['Alerte', 'badge-warning', 'stock-warning'];
              } else {
                  $statut = ['OK', 'badge-success', 'stock-ok'];
              }
            ?>
            <tr>
              <td>
                <div style="font-weight:600;"><?= htmlspecialchars($s['product_name']) ?></div>
              </td>
              <td class="text-mono" style="color:var(--accent-light);">
                <?= number_format($s['prix'] ?? 0, 2, ',', ' ') ?> MAD
              </td>
              <td>
                <span style="font-family:var(--font-display);font-weight:700;font-size:1.1rem;">
                  <?= $s['quantite'] ?>
                </span>
              </td>
              <td class="text-muted text-mono"><?= $s['seuilAlerte'] ?></td>
              <td>
                <div class="<?= $statut[2] ?>" style="display:inline-flex;align-items:center;">
                  <div class="stock-bar">
                    <div class="stock-bar-fill" style="width:<?= $pct ?>%"></div>
                  </div>
                  <span style="font-size:.75rem;font-family:var(--font-mono);color:var(--text-muted);"><?= $pct ?>%</span>
                </div>
              </td>
              <td><span class="badge <?= $statut[1] ?>"><?= $statut[0] ?></span></td>
              <td>
                <form method="POST" action="?action=update_stock" style="display:flex;gap:6px;align-items:center;">
                  <input type="hidden" name="produit_id" value="<?= $s['produit_id'] ?>">
                  <input class="form-control" type="number" name="quantite" value="<?= $s['quantite'] ?>"
                         min="0" style="width:70px;padding:5px 8px;">
                  <input class="form-control" type="number" name="seuilAlerte" value="<?= $s['seuilAlerte'] ?>"
                         min="0" style="width:70px;padding:5px 8px;" title="Seuil d'alerte">
                  <button type="submit" class="btn btn-primary btn-sm">✔</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucun stock trouvé.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
