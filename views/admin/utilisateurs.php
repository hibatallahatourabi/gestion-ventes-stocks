<?php
/**
 * views/admin/utilisateurs.php
 *
 * Variables attendues :
 *   $utilisateurs (array) — liste de tous les utilisateurs
 *   $success      (string, opt.)
 *   $erreur       (string, opt.)
 */

$pageTitle    = "Utilisateurs";
$pageSubtitle = "Gestion des comptes";
$activeNav    = "utilisateurs";
$topbarActions = '<a href="?action=add_user" class="btn btn-primary btn-sm">+ Nouvel utilisateur</a>';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" data-auto-hide>✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-error">⚠️ <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- ══ FORMULAIRE AJOUT / ÉDITION ════════════════════════════ -->
<?php if (isset($_GET['action']) && $_GET['action'] === 'add_user'): ?>
<div class="card mb-24 fade-in">
  <div class="card-title">+ Créer un utilisateur</div>
  <form method="POST" action="?action=add_user">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nom complet</label>
        <input class="form-control" type="text" name="nom" required placeholder="Ex : Youssef Vendeur">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required placeholder="email@exemple.com">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <input class="form-control" type="password" name="mdp" required placeholder="••••••••">
      </div>
      <div class="form-group">
        <label class="form-label">Rôle</label>
        <select class="form-control" name="role" required>
          <option value="">— Sélectionner —</option>
          <option value="administrateur">🔑 Administrateur</option>
          <option value="vendeur">💼 Vendeur</option>
          <option value="fournisseur">🚚 Fournisseur</option>
          <option value="client">👤 Client</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input class="form-control" type="text" name="telephone" placeholder="06XXXXXXXX">
      </div>
      <div class="form-group">
        <label class="form-label">Adresse</label>
        <input class="form-control" type="text" name="adresse" placeholder="Casablanca">
      </div>
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
      <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<?php endif; ?>

<!-- ══ TABLEAU UTILISATEURS ══════════════════════════════════ -->
<div class="card fade-in fade-in-1">
  <div class="section-header">
    <div class="card-title" style="margin-bottom:0;">👥 Tous les utilisateurs</div>
    <input type="text" id="table-search" class="form-control"
           placeholder="🔍 Rechercher..." style="max-width:240px;">
  </div>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#ID</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Rôle</th>
          <th>Téléphone</th>
          <th>Adresse</th>
          <th>Date création</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($utilisateurs)): ?>
          <?php foreach ($utilisateurs as $u): ?>
            <?php
              $roleIcon  = ['administrateur'=>'🔑','vendeur'=>'💼','fournisseur'=>'🚚','client'=>'👤'];
              $roleBadge = ['administrateur'=>'badge-blue','vendeur'=>'badge-success','fournisseur'=>'badge-warning','client'=>'badge-danger'];
            ?>
            <tr>
              <td class="text-mono text-muted">#<?= $u['id'] ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:30px;height:30px;border-radius:50%;background:var(--accent-glow);border:1px solid var(--border-accent);display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:var(--accent-light);">
                    <?= mb_strtoupper(mb_substr($u['nom'], 0, 1)) ?>
                  </div>
                  <?= htmlspecialchars($u['nom']) ?>
                </div>
              </td>
              <td class="text-muted" style="font-size:.82rem;"><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <span class="badge <?= $roleBadge[$u['role']] ?? 'badge-blue' ?>">
                  <?= ($roleIcon[$u['role']] ?? '') ?> <?= $u['role'] ?>
                </span>
              </td>
              <td class="text-muted" style="font-size:.82rem;"><?= htmlspecialchars($u['telephone'] ?? '—') ?></td>
              <td class="text-muted" style="font-size:.82rem;"><?= htmlspecialchars($u['adresse'] ?? '—') ?></td>
              <td class="text-muted text-mono" style="font-size:.75rem;"><?= $u['dateCreation'] ?></td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="?action=delete_user&id=<?= $u['id'] ?>"
                     class="btn btn-danger btn-sm"
                     data-confirm="Supprimer l'utilisateur «<?= htmlspecialchars($u['nom']) ?>» ?">
                    🗑
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">
              Aucun utilisateur trouvé.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
