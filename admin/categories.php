<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/db.php';$erreur = '';
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM livres WHERE categorie_id = ?');
    $stmt->execute([$_POST['delete_id']]);
    if ($stmt->fetchColumn() > 0) {
        $erreur = 'Impossible de supprimer : cette catégorie contient des livres.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$_POST['delete_id']]);
        header('Location: categories.php');
        exit;
    }
}
if (isset($_POST['update_id']) && !empty(trim($_POST['name']))) {
    $stmt = $pdo->prepare('UPDATE categories SET nom = ? WHERE id = ?');
    $stmt->execute([trim($_POST['name']), $_POST['update_id']]);
    header('Location: categories.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['name'] ?? ''))) {
    $stmt = $pdo->prepare('INSERT INTO categories (nom) VALUES (?)');
    $stmt->execute([trim($_POST['name'])]);
    header('Location: categories.php');
    exit;
}
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<h1>Catégories</h1>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<form method="post">
  <input name="name" required>
  <button>Ajouter</button>
</form>
<ul>
<?php foreach ($categories as $c): ?>
  <li>
  <?= htmlspecialchars($c['nom']) ?>
  <form method="post" style="display:inline" onsubmit="return confirm('Supprimer ?')">
    <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
    <button>Supprimer</button>
  </form>
  <form method="post" style="display:inline">
  <input type="hidden" name="update_id" value="<?= $c['id'] ?>">
  <input name="name" value="<?= htmlspecialchars($c['nom']) ?>" required>
  <button>Modifier</button>
</form>
</li>
<?php endforeach; ?>
</ul>
<?php include '../includes/footer.php'; ?>