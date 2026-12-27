<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/db.php';

// تفعيل أو تعطيل الحساب
if (isset($_POST['toggle_id'])) {
    $stmt = $pdo->prepare("UPDATE utilisateurs SET actif = 1 - actif WHERE id = ? AND role = 'etudiant'");
    $stmt->execute([$_POST['toggle_id']]);
    header('Location: etudiants.php');
    exit;
}

// البحث
$q = trim($_GET['q'] ?? '');
$like = "%$q%";
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE role = 'etudiant'
    AND (nom LIKE ? OR prenom LIKE ? OR matricule LIKE ?) ORDER BY nom");
$stmt->execute([$like, $like, $like]);
$etudiants = $stmt->fetchAll();

include '../includes/header.php';
?>
<main style="max-width:1100px; margin:20px auto; padding:0 15px;">
<h1>Étudiants</h1>
<form method="get">
  <input name="q" placeholder="Nom ou matricule" value="<?= htmlspecialchars($q) ?>">
  <button>Rechercher</button>
</form>
<div style="overflow-x:auto;">
<table class="table">
  <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>État</th><th></th></tr>
  <?php foreach ($etudiants as $e): ?>
  <tr>
    <td><?= htmlspecialchars($e['matricule'] ?? '') ?></td>
    <td><?= htmlspecialchars($e['nom'] ?? '') ?></td>
    <td><?= htmlspecialchars($e['prenom'] ?? '') ?></td>
    <td><?= $e['actif'] ? 'Actif' : 'Désactivé' ?></td>
    <td>
      <form method="post">
        <input type="hidden" name="toggle_id" value="<?= $e['id'] ?>">
        <button><?= $e['actif'] ? 'Désactiver' : 'Activer' ?></button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
</main>
<?php include '../includes/footer.php'; ?>