<?php
/**
 * views/fournisseur/stocks.php
 *
 * Variables attendues :
 *   $stocks (array) — produit_nom, quantite, seuilAlerte
 */

$pageTitle    = "État des Stocks";
$pageSubtitle = "Suivi des niveaux de mes produits";
$activeNav    = "stocks";
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- ══ RÉSUMÉ RAPIDE ═════════════════════════════════════════ -->
<?php
  $nbOk      = count(array_filter($stocks ?? [], fn($s) => $s['quantite'] > $s['seuilAlerte']));
  $nbAlerte  = count(array_filter($stocks ?? [], fn($s) => $s['quantite'] > 0 && $s['quantite'] <= $s['seuilAlerte']));
  $nbRupture = count(array_filter($stocks ?? [], fn($s) => $s['quantite'] == 0));
?>
<div class="stats-grid fade-in" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
  <div class="stat-card green">
    <div class="stat-icon">✅</div>
    <div class="stat-value"><?= $nbOk ?></div>
    <div class="stat-label">Stocks OK</div>
  </div>
  <div class="stat-card yellow">
    <div class="stat-icon">⚠️</div>
    <div class="stat-value"><?= $nbAlerte ?></div>
    <div class="stat-label">En alerte</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon">🚨</div>
    <div class="stat-value"><?= $nbRupture ?></div>
    <div class="stat-label">En rupture</div>
  </div>
</div>

<!-- ══ TABLEAU STOCKS ════════════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="card-title">🏭 Niveaux de stock détaillés</div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Produit</th>
          <th>Quantité</th>
          <th>Seuil d'alerte</th>
          <th>Niveau visuel</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($stocks)): ?>
          <?php foreach ($stocks as $s): ?>
            <?php
              $pct = $s['seuilAlerte'] > 0
                ? min(100, round($s['quantite'] / ($s['seuilAlerte'] * 2) * 100))
                : 100;
              $pct = max(0, $pct);

              if ($s['quantite'] == 0) {
                  $cls = ['stock-danger',  'badge-danger',  'Rupture'];
              } elseif ($s['quantite'] <= $s['seuilAlerte']) {
                  $cls = ['stock-warning', 'badge-warning', 'Alerte'];
              } else {
                  $cls = ['stock-ok',      'badge-success', 'OK'];
              }
            ?>
            <tr>
              <td style="font-weight:600;"><?= htmlspecialchars($s['produit_nom']) ?></td>
              <td>
                <span style="font-family:var(--font-display);font-weight:700;font-size:1.15rem;">
                  <?= $s['quantite'] ?>
                </span>
                <span style="font-size:.75rem;color:var(--text-muted);"> unités</span>
              </td>
              <td class="text-mono text-muted"><?= $s['seuilAlerte'] ?></td>
              <td>
                <div class="<?= $cls[0] ?>" style="display:inline-flex;align-items:center;gap:8px;">
                  <div class="stock-bar">
                    <div class="stock-bar-fill" style="width:<?= $pct ?>%"></div>
                  </div>
                  <span style="font-size:.72rem;font-family:var(--font-mono);color:var(--text-muted);">
                    <?= $pct ?>%
                  </span>
                </div>
              </td>
              <td><span class="badge <?= $cls[1] ?>"><?= $cls[2] ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucun stock à afficher.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="mt-16 fade-in fade-in-2">
  <a href="produits.php" class="btn btn-primary">📦 Gérer mes produits</a>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
