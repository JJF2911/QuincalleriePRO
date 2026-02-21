<?php
$page_title = "Gestion des Paiements";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';
$facture_preselect = isset($_GET['facture']) ? intval($_GET['facture']) : null;

// Enregistrer paiement
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['payer'])) {
    $facture_id = intval($_POST['paiement_facture_id']);
    $mode       = $_POST['paiement_mode'];
    $montant    = floatval($_POST['paiement_montant']);
    $date       = $_POST['paiement_date'];
    $note       = trim($_POST['paiement_note'] ?? '');

    $modes_valides = ['especes','carte','virement','cheque'];
    if ($facture_id && in_array($mode,$modes_valides) && $montant>0 && $date) {
        // Vérifier si déjà payé
        $already = $con->prepare("SELECT paiement_id FROM paiement WHERE paiement_facture_id=?");
        $already->execute([$facture_id]);
        if ($already->fetch()) {
            $message = '⚠️ Cette facture est déjà payée.'; $msg_type='warning';
        } else {
            $con->prepare("INSERT INTO paiement (paiement_facture_id,paiement_mode,paiement_montant,paiement_date,paiement_note,paiement_statut) VALUES (?,?,?,?,?,'paye')")
                ->execute([$facture_id,$mode,$montant,$date,$note]);
            $message = '✅ Paiement enregistré avec succès !';
        }
    } else { $message='⚠️ Remplis tous les champs.'; $msg_type='danger'; }
}

// Récupérer factures non payées
$factures_nonpayees = $con->query("
    SELECT f.facture_id, f.facture_total, f.facture_date,
           cl.client_nom, cl.client_prenom
    FROM facture f
    JOIN client cl ON f.facture_client_id=cl.client_id
    WHERE f.facture_id NOT IN (SELECT paiement_facture_id FROM paiement)
    ORDER BY f.facture_id DESC
")->fetchAll();

// Récupérer tous les paiements
$paiements = $con->query("
    SELECT p.*, f.facture_total, f.facture_date,
           cl.client_nom, cl.client_prenom
    FROM paiement p
    JOIN facture f  ON p.paiement_facture_id=f.facture_id
    JOIN client cl  ON f.facture_client_id=cl.client_id
    ORDER BY p.paiement_id DESC
")->fetchAll();

// Stats paiements
$total_encaisse = $con->query("SELECT COALESCE(SUM(paiement_montant),0) FROM paiement WHERE paiement_statut='paye'")->fetchColumn();
$nb_especes     = $con->query("SELECT COUNT(*) FROM paiement WHERE paiement_mode='especes'")->fetchColumn();
$nb_carte       = $con->query("SELECT COUNT(*) FROM paiement WHERE paiement_mode='carte'")->fetchColumn();
$nb_virement    = $con->query("SELECT COUNT(*) FROM paiement WHERE paiement_mode='virement'")->fetchColumn();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<!-- Stats paiements -->
<div class="stats-row" style="grid-template-columns:repeat(4,1fr);margin-bottom:22px;">
  <div class="stat-card">
    <div class="stat-icon-box green">💰</div>
    <div><div class="stat-value"><?= number_format($total_encaisse,0,',',' ') ?> €</div><div class="stat-label">Total encaissé</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box orange">💵</div>
    <div><div class="stat-value"><?= $nb_especes ?></div><div class="stat-label">Espèces</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box blue">💳</div>
    <div><div class="stat-value"><?= $nb_carte ?></div><div class="stat-label">Carte</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-box purple">🏦</div>
    <div><div class="stat-value"><?= $nb_virement ?></div><div class="stat-label">Virement</div></div>
  </div>
</div>

<!-- Formulaire paiement -->
<div class="card">
  <div class="card-header"><div class="card-title">💳 Enregistrer un paiement</div></div>
  <div class="card-body">
    <?php if (empty($factures_nonpayees)): ?>
      <div class="alert alert-success">✅ Toutes les factures sont payées !</div>
    <?php else: ?>
    <form method="POST">
      <div class="form-grid">
        <div class="form-group">
          <label>Facture *</label>
          <select name="paiement_facture_id" required>
            <option value="">— Choisir une facture —</option>
            <?php foreach ($factures_nonpayees as $f): ?>
              <option value="<?= $f['facture_id'] ?>" <?= $facture_preselect==$f['facture_id']?'selected':'' ?>>
                Facture #<?= str_pad($f['facture_id'],4,'0',STR_PAD_LEFT) ?> — <?= htmlspecialchars($f['client_nom'].' '.$f['client_prenom']) ?> — <?= number_format($f['facture_total']*1.20,2) ?> € TTC
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Mode de paiement *</label>
          <select name="paiement_mode" required>
            <option value="">— Choisir —</option>
            <option value="especes">💵 Espèces</option>
            <option value="carte">💳 Carte bancaire</option>
            <option value="virement">🏦 Virement bancaire</option>
            <option value="cheque">📝 Chèque</option>
          </select>
        </div>
        <div class="form-group">
          <label>Montant reçu (€) *</label>
          <input type="number" name="paiement_montant" step="0.01" min="0.01" placeholder="0.00" required>
        </div>
        <div class="form-group">
          <label>Date de paiement *</label>
          <input type="date" name="paiement_date" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group" style="grid-column:1/-1">
          <label>Note (optionnel)</label>
          <input type="text" name="paiement_note" placeholder="Ex: Réf. virement XYZ123">
        </div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" name="payer" class="btn btn-success">💳 Enregistrer le paiement</button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>

<!-- Historique des paiements -->
<div class="card">
  <div class="card-header"><div class="card-title">📋 Historique des paiements (<?= count($paiements) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Facture</th><th>Client</th><th>Mode</th><th>Montant</th><th>Date</th><th>Note</th><th>Statut</th></tr>
      </thead>
      <tbody>
        <?php if (empty($paiements)): ?>
          <tr class="empty-row"><td colspan="8">Aucun paiement enregistré</td></tr>
        <?php else: ?>
          <?php foreach ($paiements as $p):
            $mode_icon = match($p['paiement_mode']) {
              'carte'=>'💳','virement'=>'🏦','cheque'=>'📝',default=>'💵'
            };
            $mode_class = match($p['paiement_mode']) {
              'carte'=>'badge-info','virement'=>'badge-orange','cheque'=>'badge-warning',default=>'badge-success'
            };
          ?>
            <tr>
              <td><?= $p['paiement_id'] ?></td>
              <td><strong>#<?= str_pad($p['paiement_facture_id'],4,'0',STR_PAD_LEFT) ?></strong></td>
              <td><?= htmlspecialchars($p['client_nom'].' '.$p['client_prenom']) ?></td>
              <td><span class="badge <?= $mode_class ?>"><?= $mode_icon ?> <?= ucfirst($p['paiement_mode']) ?></span></td>
              <td><strong style="color:var(--success);"><?= number_format($p['paiement_montant'],2) ?> €</strong></td>
              <td><?= date('d/m/Y', strtotime($p['paiement_date'])) ?></td>
              <td style="color:var(--text-dim);font-size:0.85em;"><?= htmlspecialchars($p['paiement_note'] ?: '—') ?></td>
              <td><span class="badge badge-success">✅ Payé</span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
