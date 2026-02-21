<?php
$page_title = "Gestion des Clients";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

// Suppression
if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM client WHERE client_id=?")->execute([$_GET['sup']]);
        $message = '✅ Client supprimé.';
    } catch (PDOException $e) {
        $message = '❌ Impossible de supprimer (commandes liées).'; $msg_type = 'danger';
    }
}

// Ajout
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $nom     = trim($_POST['client_nom']);
    $prenom  = trim($_POST['client_prenom']);
    $adresse = trim($_POST['client_adresse']);
    $tel     = trim($_POST['client_tel']);
    $email   = trim($_POST['client_email']);
    if ($nom && $prenom) {
        $con->prepare("INSERT INTO client (client_nom,client_prenom,client_adresse,client_tel,client_email) VALUES (?,?,?,?,?)")
            ->execute([$nom,$prenom,$adresse,$tel,$email]);
        $message = '✅ Client ajouté avec succès.';
    } else { $message = '⚠️ Nom et prénom obligatoires.'; $msg_type='danger'; }
}

$clients = $con->query("SELECT c.*, (SELECT COUNT(*) FROM commande WHERE commande_client_id=c.client_id) as nb_commandes FROM client c ORDER BY client_nom")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<!-- Formulaire ajout -->
<div class="card">
  <div class="card-header"><div class="card-title">➕ Nouveau client</div></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-grid">
        <div class="form-group"><label>Nom *</label><input type="text" name="client_nom" placeholder="Dupont" required></div>
        <div class="form-group"><label>Prénom *</label><input type="text" name="client_prenom" placeholder="Jean" required></div>
        <div class="form-group"><label>Téléphone</label><input type="tel" name="client_tel" placeholder="+33 6 00 00 00 00"></div>
        <div class="form-group"><label>Email</label><input type="email" name="client_email" placeholder="jean@email.com"></div>
        <div class="form-group" style="grid-column:1/-1"><label>Adresse</label><input type="text" name="client_adresse" placeholder="123 Rue de Paris"></div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" name="ajouter" class="btn btn-primary">➕ Ajouter le client</button>
      </div>
    </form>
  </div>
</div>

<!-- Liste clients -->
<div class="card">
  <div class="card-header">
    <div class="card-title">👤 Liste des clients (<?= count($clients) ?>)</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Nom complet</th><th>Téléphone</th><th>Email</th><th>Adresse</th><th>Commandes</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($clients)): ?>
          <tr class="empty-row"><td colspan="7">Aucun client enregistré</td></tr>
        <?php else: ?>
          <?php foreach ($clients as $c): ?>
            <tr>
              <td><?= $c['client_id'] ?></td>
              <td><strong><?= htmlspecialchars($c['client_nom'].' '.$c['client_prenom']) ?></strong></td>
              <td><?= $c['client_tel'] ?: '—' ?></td>
              <td><?= $c['client_email'] ?: '—' ?></td>
              <td><?= htmlspecialchars($c['client_adresse'] ?: '—') ?></td>
              <td><span class="badge badge-info"><?= $c['nb_commandes'] ?> commande(s)</span></td>
              <td>
                <div class="td-actions">
                  <a href="clients.php?sup=<?= $c['client_id'] ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Supprimer ce client ?')">🗑️</a>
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
