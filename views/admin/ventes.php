<?php
/**
 * views/admin/ventes.php
 *
 * Variables attendues :
 *   $ventes (array) — toutes les ventes avec vendeur_nom, client_nom
 *   $ca     (float) — chiffre d'affaires total
 *   $success / $erreur (opt.)
 */

$pageTitle    = "Ventes";
$pageSubtitle = "Historique complet";
$activeNav    = "ventes";
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- ══ KPI ═══════════════════════════════════════════════════ -->
<div class="stats-grid fade-in" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
  <div class="stat-card blue">
    <div class="stat-icon">💰</div>
    <div class="stat-value"><?= number_format($ca ?? 0, 2, ',', ' ') ?> MAD</div>
    <div class="stat-label">Chiffre d'affaires total</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon">🧾</div>
    <div class="stat-value"><?= count($ventes ?? []) ?></div>
    <div class="stat-label">Transactions</div>
  </div>
  <div class="stat-card yellow">
    <div class="stat-icon">📈</div>
    <?php $moy = count($ventes ?? []) > 0 ? ($ca / count($ventes)) : 0; ?>
    <div class="stat-value"><?= number_format($moy, 2, ',', ' ') ?> MAD</div>
    <div class="stat-label">Panier moyen</div>
  </div>
</div>

<!-- ══ TABLEAU VENTES ════════════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">🧾 Toutes les ventes</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher…" style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#Vente</th>
          <th>Vendeur</th>
          <th>Client</th>
          <th>Date</th>
          <th>Montant TTC</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($ventes)): ?>
          <?php foreach ($ventes as $v): ?>
            <tr>
              <td class="text-mono text-muted">#<?= $v['id'] ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:26px;height:26px;border-radius:50%;background:var(--accent-glow);border:1px solid var(--border-accent);display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:var(--accent-light);">
                    <?= mb_strtoupper(mb_substr($v['vendeur_nom'], 0, 1)) ?>
                  </div>
                  <?= htmlspecialchars($v['vendeur_nom']) ?>
                </div>
              </td>
              <td class="text-muted" style="font-size:.85rem;">
                <?= htmlspecialchars($v['client_nom'] ?? 'Client anonyme') ?>
              </td>
              <td class="text-mono text-muted" style="font-size:.8rem;"><?= $v['dateVente'] ?></td>
              <td>
                <span style="font-family:var(--font-display);font-weight:700;font-size:1rem;color:var(--success);">
                  <?= number_format($v['montantTotal'], 2, ',', ' ') ?> MAD
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="?action=detail_vente&id=<?= $v['id'] ?>" class="btn btn-secondary btn-sm">👁 Détail</a>
                  <a href="?action=annuler_vente&id=<?= $v['id'] ?>"
                     class="btn btn-danger btn-sm"
                     data-confirm="Annuler la vente #<?= $v['id'] ?> et restaurer le stock ?">↩</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucune vente enregistrée.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
