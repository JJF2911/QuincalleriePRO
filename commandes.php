<?php
$page_title = "Gestion des Commandes";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

// Suppression
if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM commande WHERE commande_id=?")->execute([$_GET['sup']]);
        $message = '✅ Commande supprimée.';
    } catch (PDOException $e) {
        $message = '❌ Erreur suppression.'; $msg_type = 'danger';
    }
}

// Changement de statut
if (isset($_GET['statut']) && isset($_GET['id'])) {
    $statuts_valides = ['en_attente','confirmee','livree','annulee'];
    if (in_array($_GET['statut'], $statuts_valides)) {
        $con->prepare("UPDATE commande SET commande_statut=? WHERE commande_id=?")
            ->execute([$_GET['statut'], $_GET['id']]);
        $message = '✅ Statut mis à jour.';
    }
}

// Ajout
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $client_id  = intval($_POST['commande_client_id']);
    $produit_id = intval($_POST['commande_produit_id']);
    $quantite   = intval($_POST['commande_quantite']);
    $date       = $_POST['commande_date'];

    if ($client_id && $produit_id && $quantite > 0 && $date) {
        // Vérifier stock disponible
        $stock = $con->prepare("SELECT produit_quantite FROM produit WHERE produit_id=?");
        $stock->execute([$produit_id]);
        $stock_dispo = $stock->fetchColumn();

        if ($stock_dispo >= $quantite) {
            $con->prepare("INSERT INTO commande (commande_client_id,commande_produit_id,commande_quantite,commande_date,commande_statut) VALUES (?,?,?,?,'en_attente')")
                ->execute([$client_id,$produit_id,$quantite,$date]);
            // Mettre à jour le stock
            $con->prepare("UPDATE produit SET produit_quantite=produit_quantite-? WHERE produit_id=?")
                ->execute([$quantite,$produit_id]);
            $message = '✅ Commande créée avec succès.';
        } else {
            $message = "❌ Stock insuffisant. Stock disponible : $stock_dispo.";
            $msg_type = 'danger';
        }
    } else { $message = '⚠️ Remplis tous les champs.'; $msg_type='danger'; }
}

$clients  = $con->query("SELECT * FROM client ORDER BY client_nom")->fetchAll();
$produits = $con->query("SELECT * FROM produit ORDER BY produit_nom")->fetchAll();
$commandes= $con->query("
  SELECT c.*, cl.client_nom, cl.client_prenom, p.produit_nom, p.produit_prix
  FROM commande c
  JOIN client cl ON c.commande_client_id=cl.client_id
  JOIN produit p  ON c.commande_produit_id=p.produit_id
  ORDER BY c.commande_id DESC
")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<!-- Formulaire -->
<div class="card">
  <div class="card-header"><div class="card-title">🛒 Nouvelle commande</div></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-grid">
        <div class="form-group">
          <label>Client *</label>
          <select name="commande_client_id" required>
            <option value="">— Choisir —</option>
            <?php foreach ($clients as $cl): ?>
              <option value="<?= $cl['client_id'] ?>"><?= htmlspecialchars($cl['client_nom'].' '.$cl['client_prenom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Produit *</label>
          <select name="commande_produit_id" required>
            <option value="">— Choisir —</option>
            <?php foreach ($produits as $p): ?>
              <option value="<?= $p['produit_id'] ?>"><?= htmlspecialchars($p['produit_nom']) ?> (stock: <?= $p['produit_quantite'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Quantité *</label>
          <input type="number" name="commande_quantite" value="1" min="1" required>
        </div>
        <div class="form-group">
          <label>Date *</label>
          <input type="date" name="commande_date" value="<?= date('Y-m-d') ?>" required>
        </div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" name="ajouter" class="btn btn-primary">➕ Créer la commande</button>
      </div>
    </form>
  </div>
</div>

<!-- Liste commandes -->
<div class="card">
  <div class="card-header"><div class="card-title">📋 Toutes les commandes (<?= count($commandes) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Client</th><th>Produit</th><th>Qté</th><th>Total</th><th>Date</th><th>Statut</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($commandes)): ?>
          <tr class="empty-row"><td colspan="8">Aucune commande</td></tr>
        <?php else: ?>
          <?php foreach ($commandes as $c):
            $total = $c['commande_quantite'] * $c['produit_prix'];
            $statut_badge = match($c['commande_statut']) {
              'livree'    => 'badge-success',
              'confirmee' => 'badge-info',
              'annulee'   => 'badge-danger',
              default     => 'badge-warning'
            };
            $statut_label = match($c['commande_statut']) {
              'livree'    => '✅ Livrée',
              'confirmee' => '✔️ Confirmée',
              'annulee'   => '❌ Annulée',
              default     => '⏳ En attente'
            };
          ?>
            <tr>
              <td><strong>#<?= $c['commande_id'] ?></strong></td>
              <td><?= htmlspecialchars($c['client_nom'].' '.$c['client_prenom']) ?></td>
              <td><?= htmlspecialchars($c['produit_nom']) ?></td>
              <td><?= $c['commande_quantite'] ?></td>
              <td><strong><?= number_format($total,2) ?> €</strong></td>
              <td><?= date('d/m/Y', strtotime($c['commande_date'])) ?></td>
              <td>
                <select onchange="window.location='commandes.php?id=<?= $c['commande_id'] ?>&statut='+this.value"
                        style="padding:4px 8px;font-size:0.8em;border-radius:6px;border:1px solid var(--gray);">
                  <option value="en_attente" <?= $c['commande_statut']==='en_attente'?'selected':'' ?>>⏳ En attente</option>
                  <option value="confirmee"  <?= $c['commande_statut']==='confirmee'?'selected':'' ?>>✔️ Confirmée</option>
                  <option value="livree"     <?= $c['commande_statut']==='livree'?'selected':'' ?>>✅ Livrée</option>
                  <option value="annulee"    <?= $c['commande_statut']==='annulee'?'selected':'' ?>>❌ Annulée</option>
                </select>
              </td>
              <td>
                <div class="td-actions">
                  <a href="factures.php?creer=<?= $c['commande_id'] ?>" class="btn btn-sm btn-success">🧾 Facture</a>
                  <a href="commandes.php?sup=<?= $c['commande_id'] ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Supprimer ?')">🗑️</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
