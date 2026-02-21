<?php
/* =============================================
   nav.php — Sidebar navigation (include)
   ============================================= */

// Déterminer la page active
$page_actuelle = basename($_SERVER['PHP_SELF']);
function isActive($p) {
    global $page_actuelle;
    return $page_actuelle === $p ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Quincaillerie Pro' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <h2>⚙️ <span>Quinc.</span>Pro</h2>
    <p>Système de gestion</p>
  </div>

  <nav class="sidebar-nav">

    <div class="nav-section-title">Principal</div>
    <a href="dashboard.php" class="<?= isActive('dashboard.php') ?>">
      <span class="nav-icon">📊</span><span>Tableau de bord</span>
    </a>

    <div class="nav-section-title">Catalogue</div>
    <a href="produits.php" class="<?= isActive('produits.php') ?>">
      <span class="nav-icon">📦</span><span>Produits</span>
    </a>
    <a href="marques.php" class="<?= isActive('marques.php') ?>">
      <span class="nav-icon">🏷️</span><span>Marques</span>
    </a>

    <div class="nav-section-title">Gestion</div>
    <a href="clients.php" class="<?= isActive('clients.php') ?>">
      <span class="nav-icon">👤</span><span>Clients</span>
    </a>
    <a href="fournisseurs.php" class="<?= isActive('fournisseurs.php') ?>">
      <span class="nav-icon">🚚</span><span>Fournisseurs</span>
    </a>
    <a href="employes.php" class="<?= isActive('employes.php') ?>">
      <span class="nav-icon">👷</span><span>Employés</span>
    </a>

    <div class="nav-section-title">Commercial</div>
    <a href="commandes.php" class="<?= isActive('commandes.php') ?>">
      <span class="nav-icon">🛒</span><span>Commandes</span>
    </a>
    <a href="factures.php" class="<?= isActive('factures.php') ?>">
      <span class="nav-icon">🧾</span><span>Factures</span>
    </a>
    <a href="paiements.php" class="<?= isActive('paiements.php') ?>">
      <span class="nav-icon">💳</span><span>Paiements</span>
    </a>

  </nav>

  <div class="sidebar-footer">
    &copy; <?= date('Y') ?> Quinc. Pro
  </div>
</aside>

<!-- CONTENU PRINCIPAL -->
<div class="main-content">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-title"><?= $page_title ?? 'Tableau de bord' ?></div>
    <div class="topbar-right">
      <div class="topbar-date">📅 <?= date('d/m/Y — H:i') ?></div>
    </div>
  </div>

  <div class="page-content">
