<?php
$page_title = "Gestion des Marques";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM marque WHERE marque_id=?")->execute([$_GET['sup']]);
        $message = '✅ Marque supprimée.';
    } catch (PDOException $e) {
        $message = '❌ Impossible (produits liés à cette marque).'; $msg_type='danger';
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $nom = trim($_POST['marque_nom']);
    if ($nom) {
        try {
            $con->prepare("INSERT INTO marque (marque_nom) VALUES (?)")->execute([$nom]);
            $message = '✅ Marque ajoutée.';
        } catch (PDOException $e) {
            $message = '❌ Cette marque existe déjà.'; $msg_type='danger';
        }
    } else { $message='⚠️ Le nom est obligatoire.'; $msg_type='danger'; }
}

$marques = $con->query("
    SELECT m.*, COUNT(p.produit_id) as nb_produits
    FROM marque m LEFT JOIN produit p ON m.marque_id=p.marque_id
    GROUP BY m.marque_id ORDER BY m.marque_nom
")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><div class="card-title">➕ Nouvelle marque</div></div>
  <div class="card-body">
    <form method="POST" style="display:flex;gap:12px;align-items:flex-end;">
      <div class="form-group" style="flex:1;margin:0;">
        <label>Nom de la marque *</label>
        <input type="text" name="marque_nom" placeholder="Ex: Bosch, Stanley, Makita..." required>
      </div>
      <button type="submit" name="ajouter" class="btn btn-primary">➕ Ajouter</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">🏷️ Liste des marques (<?= count($marques) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Nom de la marque</th><th>Produits associés</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($marques)): ?>
          <tr class="empty-row"><td colspan="4">Aucune marque</td></tr>
        <?php else: ?>
          <?php foreach ($marques as $m): ?>
            <tr>
              <td><?= $m['marque_id'] ?></td>
              <td><strong><?= htmlspecialchars($m['marque_nom']) ?></strong></td>
              <td><span class="badge badge-info"><?= $m['nb_produits'] ?> produit(s)</span></td>
              <td>
                <a href="marques.php?sup=<?= $m['marque_id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Supprimer cette marque ?')">🗑️</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
