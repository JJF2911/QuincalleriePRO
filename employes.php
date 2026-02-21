<?php
$page_title = "Gestion des Employés";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM employe WHERE employe_id=?")->execute([$_GET['sup']]);
        $message = '✅ Employé supprimé.';
    } catch (PDOException $e) {
        $message = '❌ Erreur suppression.'; $msg_type='danger';
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $nom     = trim($_POST['employe_nom']);
    $prenom  = trim($_POST['employe_prenom']);
    $poste   = trim($_POST['employe_poste']);
    $tel     = trim($_POST['employe_tel']);
    $email   = trim($_POST['employe_email']);
    $salaire = floatval($_POST['employe_salaire']);
    if ($nom && $prenom) {
        $con->prepare("INSERT INTO employe (employe_nom,employe_prenom,employe_poste,employe_tel,employe_email,employe_salaire) VALUES (?,?,?,?,?,?)")
            ->execute([$nom,$prenom,$poste,$tel,$email,$salaire]);
        $message = '✅ Employé ajouté.';
    } else { $message='⚠️ Nom et prénom obligatoires.'; $msg_type='danger'; }
}

$employes = $con->query("SELECT * FROM employe ORDER BY employe_nom")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><div class="card-title">➕ Nouvel employé</div></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-grid">
        <div class="form-group"><label>Nom *</label><input type="text" name="employe_nom" placeholder="Dupont" required></div>
        <div class="form-group"><label>Prénom *</label><input type="text" name="employe_prenom" placeholder="Jean" required></div>
        <div class="form-group"><label>Poste</label><input type="text" name="employe_poste" placeholder="Vendeur, Caissier..."></div>
        <div class="form-group"><label>Téléphone</label><input type="tel" name="employe_tel" placeholder="+33 ..."></div>
        <div class="form-group"><label>Email</label><input type="email" name="employe_email" placeholder="jean@email.com"></div>
        <div class="form-group"><label>Salaire (€/mois)</label><input type="number" name="employe_salaire" step="0.01" placeholder="1500.00"></div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" name="ajouter" class="btn btn-primary">➕ Ajouter</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">👷 Liste des employés (<?= count($employes) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Nom complet</th><th>Poste</th><th>Téléphone</th><th>Email</th><th>Salaire</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($employes)): ?>
          <tr class="empty-row"><td colspan="7">Aucun employé enregistré</td></tr>
        <?php else: ?>
          <?php foreach ($employes as $e): ?>
            <tr>
              <td><?= $e['employe_id'] ?></td>
              <td><strong><?= htmlspecialchars($e['employe_nom'].' '.$e['employe_prenom']) ?></strong></td>
              <td><?php if($e['employe_poste']): ?><span class="badge badge-info"><?= htmlspecialchars($e['employe_poste']) ?></span><?php else: ?>—<?php endif; ?></td>
              <td><?= $e['employe_tel'] ?: '—' ?></td>
              <td><?= $e['employe_email'] ?: '—' ?></td>
              <td><?= $e['employe_salaire'] ? number_format($e['employe_salaire'],2).' €' : '—' ?></td>
              <td>
                <a href="employes.php?sup=<?= $e['employe_id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Supprimer ?')">🗑️</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
