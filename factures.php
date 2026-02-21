<?php
$page_title = "Factures";
require_once 'connection.php';

// Créer une facture depuis une commande
if (isset($_GET['creer'])) {
    $cmd_id = intval($_GET['creer']);
    $cmd = $con->prepare("
        SELECT c.*, cl.client_nom, cl.client_prenom, p.produit_nom, p.produit_prix
        FROM commande c
        JOIN client cl ON c.commande_client_id=cl.client_id
        JOIN produit p  ON c.commande_produit_id=p.produit_id
        WHERE c.commande_id=?
    ");
    $cmd->execute([$cmd_id]);
    $cmd_data = $cmd->fetch();

    if ($cmd_data) {
        $total = $cmd_data['commande_quantite'] * $cmd_data['produit_prix'];
        // Vérifier si facture existe déjà
        $exists = $con->prepare("SELECT facture_id FROM facture WHERE facture_commande_id=?");
        $exists->execute([$cmd_id]);
        if (!$exists->fetch()) {
            $con->prepare("INSERT INTO facture (facture_commande_id,facture_client_id,facture_date,facture_total) VALUES (?,?,?,?)")
                ->execute([$cmd_id, $cmd_data['commande_client_id'], date('Y-m-d'), $total]);
        }
    }
    header("Location: factures.php");
    exit;
}

// Imprimer une facture
$facture_print = null;
if (isset($_GET['imprimer'])) {
    $fid = intval($_GET['imprimer']);
    $stmt = $con->prepare("
        SELECT f.*, c.commande_quantite, c.commande_date, c.commande_statut,
               cl.client_nom, cl.client_prenom, cl.client_adresse, cl.client_tel, cl.client_email,
               p.produit_nom, p.produit_prix
        FROM facture f
        JOIN commande c  ON f.facture_commande_id=c.commande_id
        JOIN client cl   ON f.facture_client_id=cl.client_id
        JOIN produit p   ON c.commande_produit_id=p.produit_id
        WHERE f.facture_id=?
    ");
    $stmt->execute([$fid]);
    $facture_print = $stmt->fetch();
}

include 'nav.php';

// Récupérer toutes les factures
$factures = $con->query("
    SELECT f.*, cl.client_nom, cl.client_prenom, p.produit_nom,
           c.commande_quantite, pay.paiement_mode, pay.paiement_statut
    FROM facture f
    JOIN commande c  ON f.facture_commande_id=c.commande_id
    JOIN client cl   ON f.facture_client_id=cl.client_id
    JOIN produit p   ON c.commande_produit_id=p.produit_id
    LEFT JOIN paiement pay ON pay.paiement_facture_id=f.facture_id
    ORDER BY f.facture_id DESC
")->fetchAll();
?>

<?php if ($facture_print): ?>
<!-- MODE IMPRESSION -->
<div class="facture-print" id="facturePrint">
  <div class="facture-header">
    <div>
      <div class="facture-logo">⚙️ <span>Quinc.</span>Pro</div>
      <div style="font-size:0.8em;color:var(--text-dim);margin-top:8px;">
        📍 Kigobe Nord, Avenue de l'ambassade n°15<br>
        📞 +257 71 00 00 00
      </div>
    </div>
    <div class="facture-num">
      <strong>FACTURE #<?= str_pad($facture_print['facture_id'],4,'0',STR_PAD_LEFT) ?></strong>
      <div>Date : <?= date('d/m/Y', strtotime($facture_print['facture_date'])) ?></div>
      <div>Commande : #<?= $facture_print['facture_commande_id'] ?></div>
    </div>
  </div>

  <div class="facture-parties">
    <div class="facture-party">
      <h4>🏢 Émetteur</h4>
      <p><strong>Quincaillerie Pro</strong><br>
         Kigobe Nord, Avenue de l'ambassade n°15<br>
         📞 +257 71 00 00 00</p>
    </div>
    <div class="facture-party">
      <h4>👤 Client</h4>
      <p><strong><?= htmlspecialchars($facture_print['client_nom'].' '.$facture_print['client_prenom']) ?></strong><br>
         <?= htmlspecialchars($facture_print['client_adresse'] ?: '') ?><br>
         <?= $facture_print['client_tel'] ?><br>
         <?= $facture_print['client_email'] ?></p>
    </div>
  </div>

  <div class="facture-table">
    <table>
      <thead>
        <tr><th>Description</th><th>Qté</th><th>Prix unitaire</th><th>Total</th></tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($facture_print['produit_nom']) ?></td>
          <td><?= $facture_print['commande_quantite'] ?></td>
          <td><?= number_format($facture_print['produit_prix'],2) ?> €</td>
          <td><strong><?= number_format($facture_print['commande_quantite'] * $facture_print['produit_prix'],2) ?> €</strong></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="facture-total">
    <div class="total-line"><span>Sous-total HT</span><span><?= number_format($facture_print['facture_total'],2) ?> €</span></div>
    <div class="total-line"><span>TVA (20%)</span><span><?= number_format($facture_print['facture_total']*0.20,2) ?> €</span></div>
    <div class="total-final"><span>TOTAL TTC</span><span><?= number_format($facture_print['facture_total']*1.20,2) ?> €</span></div>
  </div>

  <div style="margin-top:30px;text-align:center;">
    <span class="paiement-badge paiement-especes">💵 Merci pour votre paiement</span>
  </div>

  <div style="margin-top:30px;font-size:0.78em;color:var(--text-dim);text-align:center;border-top:1px solid var(--gray);padding-top:15px;">
    Facture générée le <?= date('d/m/Y à H:i') ?> — Quincaillerie Pro — Tous droits réservés
  </div>
</div>

<div class="no-print" style="text-align:center;margin-top:20px;display:flex;gap:12px;justify-content:center;">
  <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimer / Enregistrer PDF</button>
  <a href="factures.php" class="btn btn-info">← Retour aux factures</a>
</div>

<?php else: ?>

<!-- LISTE DES FACTURES -->
<div class="card">
  <div class="card-header"><div class="card-title">🧾 Toutes les factures (<?= count($factures) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Client</th><th>Produit</th><th>Qté</th><th>Total HT</th><th>Total TTC</th><th>Date</th><th>Paiement</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($factures)): ?>
          <tr class="empty-row"><td colspan="9">Aucune facture. Créez-en depuis les commandes.</td></tr>
        <?php else: ?>
          <?php foreach ($factures as $f): ?>
            <tr>
              <td><strong>#<?= str_pad($f['facture_id'],4,'0',STR_PAD_LEFT) ?></strong></td>
              <td><?= htmlspecialchars($f['client_nom'].' '.$f['client_prenom']) ?></td>
              <td><?= htmlspecialchars($f['produit_nom']) ?></td>
              <td><?= $f['commande_quantite'] ?></td>
              <td><?= number_format($f['facture_total'],2) ?> €</td>
              <td><strong><?= number_format($f['facture_total']*1.20,2) ?> €</strong></td>
              <td><?= date('d/m/Y', strtotime($f['facture_date'])) ?></td>
              <td>
                <?php if ($f['paiement_mode']): ?>
                  <?php
                    $mode_icon = match($f['paiement_mode']) {
                      'carte'=>'💳','virement'=>'🏦','cheque'=>'📝',default=>'💵'
                    };
                    $pay_class = $f['paiement_statut']==='paye' ? 'badge-success' : 'badge-warning';
                  ?>
                  <span class="badge <?= $pay_class ?>"><?= $mode_icon ?> <?= ucfirst($f['paiement_mode']) ?></span>
                <?php else: ?>
                  <a href="paiements.php?facture=<?= $f['facture_id'] ?>" class="badge badge-danger" style="text-decoration:none;">⚠️ Non payé</a>
                <?php endif; ?>
              </td>
              <td>
                <div class="td-actions">
                  <a href="factures.php?imprimer=<?= $f['facture_id'] ?>" class="btn btn-sm btn-primary">🖨️ Imprimer</a>
                  <a href="paiements.php?facture=<?= $f['facture_id'] ?>" class="btn btn-sm btn-success">💳 Payer</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-body" style="text-align:center;color:var(--text-dim);font-size:0.9em;">
    💡 Pour créer une facture, va dans <a href="commandes.php" style="color:var(--primary);">Commandes</a> et clique sur <strong>🧾 Facture</strong> sur une commande.
  </div>
</div>

<?php endif; ?>

<?php include 'footer.php'; ?>
