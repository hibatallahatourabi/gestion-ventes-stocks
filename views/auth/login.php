<?php
/**
 * views/auth/login.php
 * Cette vue est incluse (require) depuis index.php
 * Variable disponible : $erreur (string)
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="views/assets/css/auth.css">


  <title>Connexion — Gestion Ventes &amp; Stocks</title>

</head>
<body>

  <!-- ══ PANNEAU GAUCHE ══════════════════════════════════════ -->
  <div class="auth-panel-left">
    <div class="left-brand">
      <div class="brand-icon">⚡ </div>
      <h1 class="brand-title">Gestion<br><span>Ventes &amp; Stocks</span></h1>
      <p class="brand-desc">
        Plateforme de gestion complète pour votre magasin de périphériques
        et électronique — stocks, ventes et analyses en temps réel.
      </p>

      <div class="feature-list">
        <div class="feature-item">
          <div class="feature-dot"></div>
          Suivi des stocks avec alertes automatiques
        </div>
        <div class="feature-item">
          <div class="feature-dot" style="background:var(--success);"></div>
          Interface caisse rapide et intuitive
        </div>
        <div class="feature-item">
          <div class="feature-dot" style="background:var(--warning);"></div>
          Tableau de bord &amp; chiffre d'affaires
        </div>
      </div>
    </div>
  </div>

  <!-- ══ PANNEAU DROIT — FORMULAIRE ══════════════════════════ -->
  <div class="auth-panel-right">
    <div class="auth-form-wrap">
      <h2 class="auth-form-title">Bon retour 👋</h2>
      <p class="auth-form-subtitle">// Connectez-vous à votre espace</p>

      <?php if (!empty($erreur)): ?>
        <div class="auth-error">
          ⚠️ <?= htmlspecialchars($erreur) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="index.php">
        <div class="form-group">
          <label class="form-label" for="email">Adresse email</label>
          <div class="input-wrap">
            <span class="input-icon">✉</span>
            <input
              class="form-control"
              type="email"
              id="email"
              name="email"
              placeholder="votre@email.com"
              required
              autocomplete="email"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            >
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="mdp">Mot de passe</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input
              class="form-control"
              type="password"
              id="mdp"
              name="mdp"
              placeholder="••••••••"
              required
              autocomplete="current-password"
            >
          </div>
        </div>

        <button type="submit" class="btn-login">
          Se connecter →
        </button>
      </form>

      <div class="auth-footer">
        <p>© <?= date('Y') ?> Gestion Ventes &amp; Stocks — Projet Ing3</p>
      </div>
    </div>
  </div>

</body>
</html>
