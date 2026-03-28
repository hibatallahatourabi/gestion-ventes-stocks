<?php
/**
 * views/vendeur/historique.php
 *
 * Variables attendues :
 *   $ventes (array) — ventes du vendeur avec client_nom
 *   $lignesParVente (array associatif, opt.) — id_vente => [lignes]
 */

$pageTitle    = "Mes Ventes";
$pageSubtitle = "Historique de ventes";
$activeNav    = "historique";
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- ══ KPI VENDEUR ════════════════════════════════════════════ -->
<?php
  $totalVendeur = array_sum(array_column($ventes ?? [], 'montantTotal'));
?>
<div class="stats-grid fade-in" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
  <div class="stat-card blue">
    <div class="stat-icon">🧾</div>
    <div class="stat-value"><?= count($ventes ?? []) ?></div>
    <div class="stat-label">Ventes effectuées</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon">💰</div>
    <div class="stat-value"><?= number_format($totalVendeur, 2, ',', ' ') ?> MAD</div>
    <div class="stat-label">Mon chiffre d'affaires</div>
  </div>
  <div class="stat-card yellow">
    <div class="stat-icon">📈</div>
    <?php $moy = count($ventes ?? []) > 0 ? $totalVendeur / count($ventes) : 0; ?>
    <div class="stat-value"><?= number_format($moy, 2, ',', ' ') ?> MAD</div>
    <div class="stat-label">Panier moyen</div>
  </div>
</div>

<!-- ══ TABLEAU ══════════════════════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">📋 Historique de ventes</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher…" style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#Vente</th>
          <th>Client</th>
          <th>Date</th>
          <th>Montant TTC</th>
          <th>Détail</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($ventes)): ?>
          <?php foreach ($ventes as $v): ?>
            <tr>
              <td class="text-mono text-muted">#<?= $v['id'] ?></td>
              <td><?= htmlspecialchars($v['client_nom'] ?? 'Anonyme') ?></td>
              <td class="text-mono text-muted" style="font-size:.8rem;"><?= $v['dateVente'] ?></td>
              <td>
                <span style="font-family:var(--font-display);font-weight:700;color:var(--success);">
                  <?= number_format($v['montantTotal'], 2, ',', ' ') ?> MAD
                </span>
              </td>
              <td>
                <a href="?action=detail&id=<?= $v['id'] ?>" class="btn btn-secondary btn-sm">👁 Voir</a>
              </td>
            </tr>

            <!-- Lignes détail si chargées -->
            <?php if (!empty($lignesParVente[$v['id']])): ?>
              <tr style="background:var(--bg-secondary);">
                <td colspan="5" style="padding:0 16px 12px 40px;">
                  <div style="font-size:.78rem;color:var(--text-muted);margin-bottom:6px;font-family:var(--font-mono);">
                    DÉTAIL DE LA VENTE :
                  </div>
                  <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <?php foreach ($lignesParVente[$v['id']] as $ligne): ?>
                      <span style="background:var(--bg-card);border:1px solid var(--border);border-radius:6px;padding:4px 10px;font-size:.78rem;">
                        <?= htmlspecialchars($ligne['produit_nom']) ?>
                        × <?= $ligne['quantite'] ?>
                        <span style="color:var(--accent-light);font-family:var(--font-mono);">
                          = <?= number_format($ligne['sousTotal'], 2, ',', ' ') ?> MAD
                        </span>
                      </span>
                    <?php endforeach; ?>
                  </div>
                </td>
              </tr>
            <?php endif; ?>

          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">
              Vous n'avez effectué aucune vente pour le moment.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Lien vers la caisse -->
<div class="mt-16 fade-in fade-in-2">
  <a href="caisse.php" class="btn btn-primary">🛒 Nouvelle vente</a>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
