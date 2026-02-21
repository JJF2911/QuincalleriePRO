<?php
$page_title = "Gestion des Fournisseurs";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM fournisseur WHERE fournisseur_id=?")->execute([$_GET['sup']]);
        $message = '✅ Fournisseur supprimé.';
    } catch (PDOException $e) {
        $message = '❌ Erreur suppression.'; $msg_type='danger';
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $nom     = trim($_POST['fournisseur_nom']);
    $prenom  = trim($_POST['fournisseur_prenom']);
    $tel     = trim($_POST['fournisseur_tel']);
    $email   = trim($_POST['fournisseur_email']);
    $ville   = trim($_POST['fournisseur_ville']);
    if ($nom) {
        $con->prepare("INSERT INTO fournisseur (fournisseur_nom,fournisseur_prenom,fournisseur_tel,fournisseur_email,fournisseur_ville) VALUES (?,?,?,?,?)")
            ->execute([$nom,$prenom,$tel,$email,$ville]);
        $message = '✅ Fournisseur ajouté.';
    } else { $message='⚠️ Le nom est obligatoire.'; $msg_type='danger'; }
}

$fournisseurs = $con->query("SELECT * FROM fournisseur ORDER BY fournisseur_nom")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><div class="card-title">➕ Nouveau fournisseur</div></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-grid">
        <div class="form-group"><label>Nom *</label><input type="text" name="fournisseur_nom" placeholder="Nom société" required></div>
        <div class="form-group"><label>Contact</label><input type="text" name="fournisseur_prenom" placeholder="Prénom contact"></div>
        <div class="form-group"><label>Téléphone</label><input type="tel" name="fournisseur_tel" placeholder="+33 ..."></div>
        <div class="form-group"><label>Email</label><input type="email" name="fournisseur_email" placeholder="contact@fournisseur.com"></div>
        <div class="form-group"><label>Ville</label><input type="text" name="fournisseur_ville" placeholder="Paris"></div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" name="ajouter" class="btn btn-primary">➕ Ajouter</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">🚚 Liste des fournisseurs (<?= count($fournisseurs) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Nom</th><th>Contact</th><th>Téléphone</th><th>Email</th><th>Ville</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($fournisseurs)): ?>
          <tr class="empty-row"><td colspan="7">Aucun fournisseur</td></tr>
        <?php else: ?>
          <?php foreach ($fournisseurs as $f): ?>
            <tr>
              <td><?= $f['fournisseur_id'] ?></td>
              <td><strong><?= htmlspecialchars($f['fournisseur_nom']) ?></strong></td>
              <td><?= htmlspecialchars($f['fournisseur_prenom'] ?: '—') ?></td>
              <td><?= $f['fournisseur_tel'] ?: '—' ?></td>
              <td><?= $f['fournisseur_email'] ?: '—' ?></td>
              <td><?= htmlspecialchars($f['fournisseur_ville'] ?? '—') ?></td>
              <td>
                <a href="fournisseurs.php?sup=<?= $f['fournisseur_id'] ?>" class="btn btn-sm btn-danger"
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
