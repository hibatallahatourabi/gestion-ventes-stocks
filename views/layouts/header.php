<?php
/**
 * layouts/header.php
 * Usage : require_once ROOT . '/views/layouts/header.php';
 * Fournit : sidebar + topbar + début du <body>
 *
 * Variables attendues dans la page appelante :
 *   $pageTitle   (string) — titre affiché dans le topbar
 *   $pageSubtitle (string, opt.) — sous-titre mono
 *   $activeNav   (string) — slug de l'élément actif (ex. 'dashboard', 'produits')
 */

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['utilisateur'])) {
    header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/', strpos($_SERVER['PHP_SELF'], 'pages'))) . 'index.php');
    exit();
}

$user  = $_SESSION['utilisateur'];
$role  = $user['role'];
$initiales = mb_strtoupper(mb_substr($user['nom'], 0, 1));

// Chemins relatifs selon la profondeur
// $depth  = substr_count(str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']), '/') - 1;
// $base   = str_repeat('../', $depth);
// Utilise un chemin fixe basé sur le nom de ton dossier projet
$assets = "/gestion-ventes-stocks/views/assets/";
$base   = "/gestion-ventes-stocks/";
$assets = $base . 'views/assets/';

// Menus selon le rôle
$menus = [
    'administrateur' => [
        ['Tableau de bord', 'dashboard.php',     '📊', 'dashboard'],
        ['Utilisateurs',    'utilisateurs.php',  '👥', 'utilisateurs'],
        ['Produits',        'produits.php',      '📦', 'produits'],
        ['Stocks',          'stocks.php',        '🏭', 'stocks'],
        ['Catégories',      'categories.php',    '🏷️',  'categories'],
        ['Ventes',          'ventes.php',        '💰', 'ventes'],
    ],
    'vendeur' => [
        ['Caisse',          'caisse.php',        '🛒', 'caisse'],
        ['Mes Ventes',      'historique.php',    '📋', 'historique'],
        ['Catalogue',       'catalogue.php',     '📦', 'catalogue'],
    ],
    'fournisseur' => [
        ['Mes Produits',    'produits.php',      '📦', 'produits'],
        ['Stocks',          'stocks.php',        '🏭', 'stocks'],
    ],
    'client' => [
        ['Mes Achats',      'historique.php',    '📋', 'historique'],
    ],
];

$navItems   = $menus[$role] ?? [];
$activeNav  = $activeNav ?? '';
$pageTitle  = $pageTitle ?? 'Tableau de bord';
$pageSubtitle = $pageSubtitle ?? '';

$roleBadge = [
    'administrateur' => ['🔑', '#4f8ef7'],
    'vendeur'        => ['💼', '#2dd98f'],
    'fournisseur'    => ['🚚', '#f7c04f'],
    'client'         => ['👤', '#f74f4f'],
];
$rb = $roleBadge[$role] ?? ['👤', '#8b93a8'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> — GVS</title>
  <link rel="stylesheet" href="<?= $assets ?>css/main.css">
  <?php if (!empty($extraCss)): ?>
    <link rel="stylesheet" href="<?= $assets ?>css/<?= $extraCss ?>">
  <?php endif; ?>
</head>
<body>
<div class="app-layout">

  <!-- ══ SIDEBAR ════════════════════════════════════════════ -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">⚡</div>
      <h1>Gestion Ventes<br>&amp; Stocks</h1>
      <span>MAGASIN TECH</span>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Navigation</div>
      <?php foreach ($navItems as [$label, $href, $icon, $slug]): ?>
        <a class="nav-item <?= $activeNav === $slug ? 'active' : '' ?>"
           href="<?= $href ?>">
          <span class="nav-icon"><?= $icon ?></span>
          <?= htmlspecialchars($label) ?>
        </a>
      <?php endforeach; ?>

      <div class="nav-section-label" style="margin-top:16px;">Compte</div>
      <a class="nav-item" href="<?= $base ?>index.php?action=logout">
        <span class="nav-icon">🚪</span>
        Se déconnecter
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="user-card">
        <div class="user-avatar"><?= $initiales ?></div>
        <div class="user-info">
          <div class="user-name"><?= htmlspecialchars($user['nom']) ?></div>
          <div class="user-role"><?= $rb[0] ?> <?= $role ?></div>
        </div>
      </div>
    </div>
  </aside>

  <!-- ══ CONTENU PRINCIPAL ══════════════════════════════════ -->
  <div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
      <div>
        <div class="page-title"><?= htmlspecialchars($pageTitle) ?></div>
        <?php if ($pageSubtitle): ?>
          <div class="page-subtitle"><?= htmlspecialchars($pageSubtitle) ?></div>
        <?php endif; ?>
      </div>
      <div class="topbar-actions">
        <?php if (!empty($topbarActions)) echo $topbarActions; ?>
        <div style="display:flex;align-items:center;gap:8px;padding:7px 12px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);">
          <span style="font-size:.85rem;color:var(--text-secondary);"><?= htmlspecialchars($user['nom']) ?></span>
          <span style="font-size:.7rem;font-family:var(--font-mono);color:var(--text-muted);"><?= $rb[0] ?></span>
        </div>
      </div>
    </header>

    <!-- Corps de page -->
    <main class="page-body">
