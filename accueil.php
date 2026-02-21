<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quincaillerie Pro — Accueil</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary:    #f97316;
      --primary-dk: #ea6b05;
      --dark:       #111827;
      --dark2:      #1f2937;
      --white:      #ffffff;
      --light:      #f9fafb;
      --gray:       #e5e7eb;
      --text-dim:   rgba(255,255,255,0.6);
    }

    * { margin:0; padding:0; box-sizing:border-box; }

    body {
      font-family: 'Outfit', sans-serif;
      background: var(--dark);
      color: white;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ---- FOND ANIMÉ ---- */
    .bg-pattern {
      position: fixed;
      inset: 0;
      z-index: 0;
      background:
        radial-gradient(ellipse at 10% 20%, rgba(249,115,22,0.15) 0%, transparent 50%),
        radial-gradient(ellipse at 90% 80%, rgba(249,115,22,0.10) 0%, transparent 50%),
        radial-gradient(ellipse at 50% 50%, rgba(31,41,55,0.8) 0%, transparent 80%),
        var(--dark);
    }

    .grid-bg {
      position: fixed;
      inset: 0;
      z-index: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 50px 50px;
    }

    /* ---- HEADER ---- */
    header {
      position: relative;
      z-index: 10;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 24px 60px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
    }

    .logo {
      font-family: 'Syne', sans-serif;
      font-size: 1.5em;
      font-weight: 800;
    }

    .logo span { color: var(--primary); }

    .header-nav { display: flex; gap: 10px; align-items: center; }

    .btn {
      padding: 10px 22px;
      border-radius: 8px;
      font-family: 'Outfit', sans-serif;
      font-weight: 600;
      font-size: 0.9em;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-outline {
      background: transparent;
      border: 1px solid rgba(255,255,255,0.2);
      color: white;
    }

    .btn-outline:hover {
      background: rgba(255,255,255,0.08);
      border-color: rgba(255,255,255,0.4);
    }

    .btn-primary {
      background: var(--primary);
      border: none;
      color: white;
      box-shadow: 0 4px 20px rgba(249,115,22,0.35);
    }

    .btn-primary:hover {
      background: var(--primary-dk);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(249,115,22,0.45);
    }

    .btn-lg {
      padding: 16px 36px;
      font-size: 1.05em;
      border-radius: 12px;
    }

    /* ---- HERO ---- */
    .hero {
      position: relative;
      z-index: 5;
      text-align: center;
      padding: 100px 40px 80px;
      max-width: 900px;
      margin: 0 auto;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(249,115,22,0.15);
      border: 1px solid rgba(249,115,22,0.3);
      color: var(--primary);
      padding: 6px 18px;
      border-radius: 20px;
      font-size: 0.82em;
      font-weight: 600;
      letter-spacing: 0.5px;
      margin-bottom: 28px;
      animation: fadeDown 0.6s ease both;
    }

    .hero h1 {
      font-family: 'Syne', sans-serif;
      font-size: 4em;
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 24px;
      animation: fadeDown 0.6s 0.1s ease both;
    }

    .hero h1 span { color: var(--primary); }

    .hero p {
      font-size: 1.15em;
      color: var(--text-dim);
      max-width: 600px;
      margin: 0 auto 40px;
      line-height: 1.7;
      animation: fadeDown 0.6s 0.2s ease both;
    }

    .hero-actions {
      display: flex;
      gap: 14px;
      justify-content: center;
      flex-wrap: wrap;
      animation: fadeDown 0.6s 0.3s ease both;
    }

    /* ---- STATS ---- */
    .stats-bar {
      position: relative;
      z-index: 5;
      display: flex;
      justify-content: center;
      gap: 0;
      max-width: 800px;
      margin: 0 auto 80px;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 16px;
      overflow: hidden;
      animation: fadeUp 0.6s 0.4s ease both;
    }

    .stats-bar-item {
      flex: 1;
      padding: 24px;
      text-align: center;
      border-right: 1px solid rgba(255,255,255,0.08);
    }

    .stats-bar-item:last-child { border-right: none; }

    .stats-bar-num {
      font-family: 'Syne', sans-serif;
      font-size: 2em;
      font-weight: 800;
      color: var(--primary);
    }

    .stats-bar-label {
      font-size: 0.78em;
      color: var(--text-dim);
      margin-top: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ---- MODULES ---- */
    .modules-section {
      position: relative;
      z-index: 5;
      padding: 0 40px 80px;
      max-width: 1100px;
      margin: 0 auto;
    }

    .section-title {
      font-family: 'Syne', sans-serif;
      font-size: 1.8em;
      font-weight: 800;
      text-align: center;
      margin-bottom: 10px;
    }

    .section-sub {
      text-align: center;
      color: var(--text-dim);
      margin-bottom: 45px;
      font-size: 0.95em;
    }

    .modules-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 18px;
    }

    .module-card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 16px;
      padding: 28px;
      text-decoration: none;
      color: white;
      transition: all 0.3s;
      display: block;
      position: relative;
      overflow: hidden;
    }

    .module-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: var(--primary);
      transform: scaleX(0);
      transition: transform 0.3s;
    }

    .module-card:hover {
      background: rgba(249,115,22,0.08);
      border-color: rgba(249,115,22,0.25);
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(0,0,0,0.3);
    }

    .module-card:hover::before { transform: scaleX(1); }

    .module-icon {
      font-size: 2.2em;
      margin-bottom: 14px;
      display: block;
    }

    .module-title {
      font-family: 'Syne', sans-serif;
      font-size: 1.05em;
      font-weight: 800;
      margin-bottom: 8px;
    }

    .module-desc {
      font-size: 0.83em;
      color: var(--text-dim);
      line-height: 1.6;
    }

    .module-arrow {
      position: absolute;
      top: 24px; right: 24px;
      color: rgba(255,255,255,0.2);
      font-size: 1.2em;
      transition: all 0.3s;
    }

    .module-card:hover .module-arrow {
      color: var(--primary);
      transform: translate(3px,-3px);
    }

    /* ---- CTA ---- */
    .cta-section {
      position: relative;
      z-index: 5;
      text-align: center;
      padding: 60px 40px 80px;
      background: linear-gradient(135deg, rgba(249,115,22,0.12), rgba(249,115,22,0.05));
      border-top: 1px solid rgba(249,115,22,0.15);
      border-bottom: 1px solid rgba(249,115,22,0.15);
      margin-bottom: 60px;
    }

    .cta-section h2 {
      font-family: 'Syne', sans-serif;
      font-size: 2.2em;
      font-weight: 800;
      margin-bottom: 14px;
    }

    .cta-section p {
      color: var(--text-dim);
      margin-bottom: 30px;
      font-size: 1em;
    }

    /* ---- FOOTER ---- */
    footer {
      position: relative;
      z-index: 5;
      text-align: center;
      padding: 30px 40px;
      border-top: 1px solid rgba(255,255,255,0.08);
      color: var(--text-dim);
      font-size: 0.85em;
    }

    footer .footer-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 12px;
      flex-wrap: wrap;
    }

    footer a {
      color: var(--text-dim);
      text-decoration: none;
      transition: color 0.2s;
    }

    footer a:hover { color: var(--primary); }

    /* ---- ANIMATIONS ---- */
    @keyframes fadeDown {
      from { opacity:0; transform:translateY(-20px); }
      to   { opacity:1; transform:translateY(0); }
    }

    @keyframes fadeUp {
      from { opacity:0; transform:translateY(20px); }
      to   { opacity:1; transform:translateY(0); }
    }

    /* ---- RESPONSIVE ---- */
    @media (max-width: 768px) {
      header { padding: 18px 24px; }
      .hero h1 { font-size: 2.5em; }
      .stats-bar { flex-wrap: wrap; }
      .stats-bar-item { min-width: 50%; border-bottom: 1px solid rgba(255,255,255,0.08); }
      .modules-section { padding: 0 20px 60px; }
    }
  </style>
</head>
<body>

<div class="bg-pattern"></div>
<div class="grid-bg"></div>

<!-- HEADER -->
<header>
  <div class="logo">⚙️ <span>Quinc.</span>Pro</div>
  <div class="header-nav">
    <a href="dashboard.php" class="btn btn-outline">📊 Tableau de bord</a>
    <a href="dashboard.php" class="btn btn-primary">🚀 Accéder au système</a>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge">⚙️ Système de gestion complet</div>
  <h1>Gérez votre<br><span>Quincaillerie</span><br>efficacement</h1>
  <p>Un système tout-en-un pour gérer vos produits, clients, commandes, factures et paiements. Simple, rapide et professionnel.</p>
  <div class="hero-actions">
    <a href="dashboard.php" class="btn btn-primary btn-lg">🚀 Accéder au système →</a>
    <a href="commandes.php" class="btn btn-outline btn-lg">🛒 Nouvelle commande</a>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <?php
    require_once 'connection.php';
    $nb_produits  = $con->query("SELECT COUNT(*) FROM produit")->fetchColumn();
    $nb_clients   = $con->query("SELECT COUNT(*) FROM client")->fetchColumn();
    $nb_commandes = $con->query("SELECT COUNT(*) FROM commande")->fetchColumn();
    $ca_total     = $con->query("SELECT COALESCE(SUM(facture_total),0) FROM facture")->fetchColumn();
  ?>
  <div class="stats-bar-item">
    <div class="stats-bar-num"><?= $nb_produits ?></div>
    <div class="stats-bar-label">📦 Produits</div>
  </div>
  <div class="stats-bar-item">
    <div class="stats-bar-num"><?= $nb_clients ?></div>
    <div class="stats-bar-label">👤 Clients</div>
  </div>
  <div class="stats-bar-item">
    <div class="stats-bar-num"><?= $nb_commandes ?></div>
    <div class="stats-bar-label">🛒 Commandes</div>
  </div>
  <div class="stats-bar-item">
    <div class="stats-bar-num"><?= number_format($ca_total,0,',',' ') ?> €</div>
    <div class="stats-bar-label">💰 Chiffre d'affaires</div>
  </div>
</div>

<!-- MODULES -->
<section class="modules-section">
  <div class="section-title">Tous vos modules en un clic</div>
  <div class="section-sub">Accédez directement au module dont vous avez besoin</div>

  <div class="modules-grid">

    <a href="dashboard.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">📊</span>
      <div class="module-title">Tableau de bord</div>
      <div class="module-desc">Vue d'ensemble de votre activité, statistiques en temps réel et alertes de stock.</div>
    </a>

    <a href="produits.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">📦</span>
      <div class="module-title">Produits & Stock</div>
      <div class="module-desc">Gérez votre catalogue, suivez les niveaux de stock et recevez des alertes de rupture.</div>
    </a>

    <a href="clients.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">👤</span>
      <div class="module-title">Clients</div>
      <div class="module-desc">Gérez vos clients, leurs coordonnées et consultez l'historique de leurs commandes.</div>
    </a>

    <a href="commandes.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">🛒</span>
      <div class="module-title">Commandes</div>
      <div class="module-desc">Créez et suivez les commandes. Gérez les statuts : en attente, confirmée, livrée.</div>
    </a>

    <a href="factures.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">🧾</span>
      <div class="module-title">Facturation</div>
      <div class="module-desc">Générez des factures professionnelles et imprimez-les en PDF en un seul clic.</div>
    </a>

    <a href="paiements.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">💳</span>
      <div class="module-title">Paiements</div>
      <div class="module-desc">Enregistrez les paiements : espèces, carte bancaire, virement ou chèque.</div>
    </a>

    <a href="fournisseurs.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">🚚</span>
      <div class="module-title">Fournisseurs</div>
      <div class="module-desc">Gérez vos fournisseurs et leurs coordonnées pour faciliter vos approvisionnements.</div>
    </a>

    <a href="employes.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">👷</span>
      <div class="module-title">Employés</div>
      <div class="module-desc">Gérez votre équipe, les postes et les informations de chaque employé.</div>
    </a>

    <a href="marques.php" class="module-card">
      <span class="module-arrow">↗</span>
      <span class="module-icon">🏷️</span>
      <div class="module-title">Marques</div>
      <div class="module-desc">Gérez les marques de vos produits pour une organisation optimale de votre catalogue.</div>
    </a>

  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Prêt à commencer ? 🚀</h2>
  <p>Accédez au tableau de bord pour gérer votre quincaillerie</p>
  <a href="dashboard.php" class="btn btn-primary btn-lg">📊 Aller au tableau de bord →</a>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-links">
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="produits.php">📦 Produits</a>
    <a href="clients.php">👤 Clients</a>
    <a href="commandes.php">🛒 Commandes</a>
    <a href="factures.php">🧾 Factures</a>
    <a href="paiements.php">💳 Paiements</a>
  </div>
  <div>📍 Kigobe Nord, Avenue de l'ambassade n°15 &nbsp;|&nbsp; 📞 +257 71 00 00 00</div>
  <div style="margin-top:8px;">&copy; <?= date('Y') ?> Quincaillerie Pro — Tous droits réservés</div>
</footer>

</body>
</html>
