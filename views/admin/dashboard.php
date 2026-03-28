<?php
/**
 * views/admin/dashboard.php
 * Appelé depuis pages/administrateur/dashboard.php (controller)
 *
 * Variables attendues :
 *   $ca          (float)  — chiffre d'affaires total
 *   $nbUsers     (int)    — nombre d'utilisateurs
 *   $nbProduits  (int)    — nombre de produits
 *   $nbAlertes   (int)    — produits sous seuil d'alerte
 *   $ventesRecentes (array) — dernières ventes
 *   $alertesStock   (array) — produits en alerte
 */

$pageTitle    = "Tableau de bord";
$pageSubtitle = "Vue d'ensemble — Administrateur";
$activeNav    = "dashboard";
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- ══ STATS ═══════════════════════════════════════════════ -->
<div class="stats-grid fade-in">
  <div class="stat-card blue">
    <div class="stat-icon">💰</div>
    <div class="stat-value"><?= number_format($ca ?? 0, 2, ',', ' ') ?> MAD</div>
    <div class="stat-label">Chiffre d'affaires</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon">📦</div>
    <div class="stat-value"><?= $nbProduits ?? 0 ?></div>
    <div class="stat-label">Produits référencés</div>
  </div>
  <div class="stat-card yellow">
    <div class="stat-icon">👥</div>
    <div class="stat-value"><?= $nbUsers ?? 0 ?></div>
    <div class="stat-label">Utilisateurs</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon">⚠️</div>
    <div class="stat-value"><?= $nbAlertes ?? 0 ?></div>
    <div class="stat-label">Alertes de stock</div>
  </div>
</div>

<!-- ══ CONTENU PRINCIPAL ════════════════════════════════════ -->
<div class="grid-2" style="align-items:start;">

  <!-- Ventes récentes -->
  <div class="card fade-in fade-in-1">
    <div class="card-title">📋 Ventes récentes</div>
    <?php if (!empty($ventesRecentes)): ?>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Vendeur</th>
              <th>Date</th>
              <th>Montant</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($ventesRecentes, 0, 8) as $v): ?>
              <tr>
                <td class="text-mono text-muted">#<?= $v['id'] ?></td>
                <td><?= htmlspecialchars($v['vendeur_nom']) ?></td>
                <td class="text-muted" style="font-size:.8rem;"><?= $v['dateVente'] ?></td>
                <td>
                  <span style="font-family:var(--font-display);font-weight:700;color:var(--accent-light);">
                    <?= number_format($v['montantTotal'], 2, ',', ' ') ?> MAD
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="mt-16">
        <a href="ventes.php" class="btn btn-secondary btn-sm">Voir toutes les ventes →</a>
      </div>
    <?php else: ?>
      <p class="text-muted" style="font-size:.875rem;">Aucune vente enregistrée.</p>
    <?php endif; ?>
  </div>

  <!-- Alertes de stock -->
  <div class="card fade-in fade-in-2">
    <div class="card-title">⚠️ Alertes de stock</div>
    <?php if (!empty($alertesStock)): ?>
      <div style="display:flex;flex-direction:column;gap:10px;">
        <?php foreach ($alertesStock as $s): ?>
          <?php
            $pct   = $s['seuilAlerte'] > 0 ? min(100, round($s['quantite'] / $s['seuilAlerte'] * 100)) : 0;
            $cls   = $s['quantite'] == 0 ? 'stock-danger' : 'stock-warning';
          ?>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:var(--bg-secondary);border:1px solid var(--border);border-radius:var(--radius);">
            <div>
              <div style="font-size:.85rem;font-weight:600;"><?= htmlspecialchars($s['produit_nom']) ?></div>
              <div style="font-size:.72rem;font-family:var(--font-mono);color:var(--text-muted);">
                Seuil : <?= $s['seuilAlerte'] ?>
              </div>
            </div>
            <div style="text-align:right;">
              <span class="badge <?= $s['quantite'] == 0 ? 'badge-danger' : 'badge-warning' ?>">
                <?= $s['quantite'] ?> unités
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-16">
        <a href="stocks.php" class="btn btn-secondary btn-sm">Gérer les stocks →</a>
      </div>
    <?php else: ?>
      <div class="alert alert-success" data-auto-hide>
        ✅ Tous les stocks sont au-dessus des seuils d'alerte.
      </div>
    <?php endif; ?>
  </div>

</div>

<!-- ══ ACTIONS RAPIDES ════════════════════════════════════════ -->
<div class="card mt-24 fade-in fade-in-3">
  <div class="card-title">⚡ Actions rapides</div>
  <div style="display:flex;flex-wrap:wrap;gap:12px;">
    <a href="utilisateurs.php" class="btn btn-secondary">👥 Gérer les utilisateurs</a>
    <a href="produits.php"     class="btn btn-secondary">📦 Gérer les produits</a>
    <a href="stocks.php"       class="btn btn-secondary">🏭 Gérer les stocks</a>
    <a href="categories.php"   class="btn btn-secondary">🏷️ Gérer les catégories</a>
    <a href="ventes.php"       class="btn btn-primary">💰 Voir les ventes</a>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
