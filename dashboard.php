<?php
$page_title = "Tableau de bord";
require_once 'connection.php';
include 'nav.php';

// Statistiques
$nb_produits    = $con->query("SELECT COUNT(*) FROM produit")->fetchColumn();
$nb_clients     = $con->query("SELECT COUNT(*) FROM client")->fetchColumn();
$nb_commandes   = $con->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$nb_employes    = $con->query("SELECT COUNT(*) FROM employe")->fetchColumn();
$nb_fournisseurs= $con->query("SELECT COUNT(*) FROM fournisseur")->fetchColumn();
$ca_total       = $con->query("SELECT COALESCE(SUM(facture_total),0) FROM facture")->fetchColumn();

// Commandes récentes
$commandes_recentes = $con->query("
  SELECT c.commande_id, c.commande_date, c.commande_statut,
         cl.client_nom, cl.client_prenom,
         p.produit_nom, c.commande_quantite
  FROM commande c
  JOIN client cl ON c.commande_client_id = cl.client_id
  JOIN produit p  ON c.commande_produit_id = p.produit_id
  ORDER BY c.commande_id DESC LIMIT 6
")->fetchAll();

// Produits stock faible
$stock_faible = $con->query("
  SELECT produit_nom, produit_quantite FROM produit
  WHERE produit_quantite <= 10 ORDER BY produit_quantite ASC LIMIT 5
")->fetchAll();

// Paiements récents
$paiements_recents = $con->query("
  SELECT p.*, cl.client_nom, cl.client_prenom
  FROM paiement p
  JOIN facture f ON p.paiement_facture_id = f.facture_id
  JOIN client cl ON f.facture_client_id = cl.client_id
  ORDER BY p.paiement_id DESC LIMIT 5
")->fetchAll();
?>

<!-- STATS -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon-box orange">📦</div>
    <div><div class="stat-value"><?= $nb_produits ?></div><div class="stat-label">Produits</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box blue">👤</div>
    <div><div class="stat-value"><?= $nb_clients ?></div><div class="stat-label">Clients</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box green">🛒</div>
    <div><div class="stat-value"><?= $nb_commandes ?></div><div class="stat-label">Commandes</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box purple">💰</div>
    <div><div class="stat-value"><?= number_format($ca_total, 0, ',', ' ') ?> €</div><div class="stat-label">Chiffre d'affaires</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box red">👷</div>
    <div><div class="stat-value"><?= $nb_employes ?></div><div class="stat-label">Employés</div></div>
  </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:22px;">

  <!-- Commandes récentes -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">🛒 Commandes récentes</div>
      <a href="commandes.php" class="btn btn-sm btn-info">Voir tout</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Client</th><th>Produit</th><th>Qté</th><th>Date</th><th>Statut</th></tr>
        </thead>
        <tbody>
          <?php if (empty($commandes_recentes)): ?>
            <tr class="empty-row"><td colspan="6">Aucune commande</td></tr>
          <?php else: ?>
            <?php foreach ($commandes_recentes as $c): ?>
              <?php
                $statut_badge = match($c['commande_statut']) {
                  'livree'     => 'badge-success',
                  'confirmee'  => 'badge-info',
                  'annulee'    => 'badge-danger',
                  default      => 'badge-warning'
                };
                $statut_label = match($c['commande_statut']) {
                  'livree'     => '✅ Livrée',
                  'confirmee'  => '✔️ Confirmée',
                  'annulee'    => '❌ Annulée',
                  default      => '⏳ En attente'
                };
              ?>
              <tr>
                <td><strong>#<?= $c['commande_id'] ?></strong></td>
                <td><?= htmlspecialchars($c['client_nom'].' '.$c['client_prenom']) ?></td>
                <td><?= htmlspecialchars($c['produit_nom']) ?></td>
                <td><?= $c['commande_quantite'] ?></td>
                <td><?= date('d/m/Y', strtotime($c['commande_date'])) ?></td>
                <td><span class="badge <?= $statut_badge ?>"><?= $statut_label ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Alertes stock + paiements -->
  <div>
    <!-- Stock faible -->
    <div class="card" style="margin-bottom:22px;">
      <div class="card-header">
        <div class="card-title">⚠️ Stock faible</div>
        <a href="produits.php" class="btn btn-sm btn-danger">Voir</a>
      </div>
      <div class="card-body" style="padding:0;">
        <?php if (empty($stock_faible)): ?>
          <p style="padding:20px;color:var(--text-dim);font-size:0.85em;">✅ Tous les stocks sont OK</p>
        <?php else: ?>
          <?php foreach ($stock_faible as $p): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-bottom:1px solid var(--gray);">
              <span style="font-size:0.88em;"><?= htmlspecialchars($p['produit_nom']) ?></span>
              <span class="badge <?= $p['produit_quantite'] == 0 ? 'badge-danger' : 'badge-warning' ?>">
                <?= $p['produit_quantite'] ?> restant(s)
              </span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Paiements récents -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">💳 Paiements récents</div>
        <a href="paiements.php" class="btn btn-sm btn-info">Voir</a>
      </div>
      <div class="card-body" style="padding:0;">
        <?php if (empty($paiements_recents)): ?>
          <p style="padding:20px;color:var(--text-dim);font-size:0.85em;">Aucun paiement enregistré</p>
        <?php else: ?>
          <?php foreach ($paiements_recents as $p): ?>
            <?php
              $mode_icon = match($p['paiement_mode']) {
                'carte'    => '💳',
                'virement' => '🏦',
                'cheque'   => '📝',
                default    => '💵'
              };
            ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-bottom:1px solid var(--gray);">
              <div>
                <div style="font-size:0.85em;font-weight:600;"><?= htmlspecialchars($p['client_nom'].' '.$p['client_prenom']) ?></div>
                <div style="font-size:0.75em;color:var(--text-dim);"><?= $mode_icon ?> <?= ucfirst($p['paiement_mode']) ?></div>
              </div>
              <span style="font-weight:700;color:var(--success);"><?= number_format($p['paiement_montant'],2) ?> €</span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>
