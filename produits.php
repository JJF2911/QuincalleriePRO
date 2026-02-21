<?php
$page_title = "Gestion des Produits";
require_once 'connection.php';
include 'nav.php';

$message = ''; $msg_type = 'success';

if (isset($_GET['sup'])) {
    try {
        $con->prepare("DELETE FROM produit WHERE produit_id=?")->execute([$_GET['sup']]);
        $message = '✅ Produit supprimé.';
    } catch (PDOException $e) {
        $message = '❌ Impossible (commandes liées).'; $msg_type='danger';
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])) {
    $nom      = trim($_POST['produit_nom']);
    $quantite = intval($_POST['produit_quantite']);
    $prix     = floatval($_POST['produit_prix']);
    $marque   = intval($_POST['marque_id']);
    if ($nom && $prix>0) {
        $con->prepare("INSERT INTO produit (produit_nom,produit_quantite,produit_prix,marque_id) VALUES (?,?,?,?)")
            ->execute([$nom,$quantite,$prix,$marque?:null]);
        $message = '✅ Produit ajouté.';
    } else { $message='⚠️ Nom et prix obligatoires.'; $msg_type='danger'; }
}

$marques  = $con->query("SELECT * FROM marque ORDER BY marque_nom")->fetchAll();
$produits = $con->query("
    SELECT p.*, m.marque_nom
    FROM produit p LEFT JOIN marque m ON p.marque_id=m.marque_id
    ORDER BY p.produit_id DESC
")->fetchAll();
?>

<?php if ($message): ?><div class="alert alert-<?= $msg_type ?>"><?= $message ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><div class="card-title">➕ Nouveau produit</div></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-grid">
        <div class="form-group" style="grid-column:1/-1"><label>Nom du produit *</label><input type="text" name="produit_nom" placeholder="Ex: Tournevis cruciforme PH2" required></div>
        <div class="form-group"><label>Quantité en stock</label><input type="number" name="produit_quantite" value="0" min="0" required></div>
        <div class="form-group"><label>Prix unitaire (€) *</label><input type="number" name="produit_prix" step="0.01" min="0.01" placeholder="0.00" required></div>
        <div class="form-group">
          <label>Marque</label>
          <select name="marque_id">
            <option value="">— Sans marque —</option>
            <?php foreach ($marques as $m): ?>
              <option value="<?= $m['marque_id'] ?>"><?= htmlspecialchars($m['marque_nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:16px;"><button type="submit" name="ajouter" class="btn btn-primary">➕ Ajouter le produit</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">📦 Catalogue produits (<?= count($produits) ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Produit</th><th>Marque</th><th>Prix</th><th>Stock</th><th>État stock</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($produits)): ?>
          <tr class="empty-row"><td colspan="7">Aucun produit enregistré</td></tr>
        <?php else: ?>
          <?php foreach ($produits as $p): ?>
            <tr>
              <td><?= $p['produit_id'] ?></td>
              <td><strong><?= htmlspecialchars($p['produit_nom']) ?></strong></td>
              <td><?= $p['marque_nom'] ? '<span class="badge badge-gray">'.htmlspecialchars($p['marque_nom']).'</span>' : '—' ?></td>
              <td><?= number_format($p['produit_prix'],2) ?> €</td>
              <td><strong><?= $p['produit_quantite'] ?></strong></td>
              <td>
                <?php if ($p['produit_quantite'] > 10): ?>
                  <span class="badge badge-success">✅ En stock</span>
                <?php elseif ($p['produit_quantite'] > 0): ?>
                  <span class="badge badge-warning">⚠️ Stock faible</span>
                <?php else: ?>
                  <span class="badge badge-danger">❌ Rupture</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="td-actions">
                  <a href="produits.php?sup=<?= $p['produit_id'] ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Supprimer ce produit ?')">🗑️</a>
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
