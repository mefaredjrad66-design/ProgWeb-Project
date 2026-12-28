<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
foreach (['id', 'delete_id', 'update_id', 'edit_id', 'toggle_id'] as $k) {
    if (isset($_POST[$k]) && !filter_var($_POST[$k], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('ID invalide.');
    }
}
require __DIR__ . '/../includes/db.php';$erreur = '';
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM livres WHERE categorie_id = ?');
    $stmt->execute([$_POST['delete_id']]);
    if ($stmt->fetchColumn() > 0) {
        $erreur = 'Impossible de supprimer : cette catégorie contient des livres.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$_POST['delete_id']]);
        header('Location: categories.php?msg=suppr');
        exit;
    }
}
if (isset($_POST['update_id']) && !empty(trim($_POST['name']))) {
    $stmt = $pdo->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?');
    $stmt->execute([trim($_POST['name']), trim($_POST['description'] ?? ''), $_POST['update_id']]);
    header('Location: categories.php?msg=modif');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['name'] ?? ''))) {
    $stmt = $pdo->prepare('INSERT INTO categories (nom, description) VALUES (?, ?)');
    $stmt->execute([trim($_POST['name']), trim($_POST['description'] ?? '')]);
    header('Location: categories.php?msg=ajout');
    exit;
}
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<main style="max-width:1100px; margin:20px auto; padding:0 15px;">
<h1>Catégories</h1>
<?php $messages = ['ajout' => 'Catégorie ajoutée.', 'modif' => 'Catégorie modifiée.', 'suppr' => 'Catégorie supprimée.']; ?>
<p style="color:green"><?= htmlspecialchars($messages[$_GET['msg'] ?? ''] ?? '') ?></p>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <input name="name" required>
  <input name="description" placeholder="Description">
  <button>Ajouter</button>
</form>
<ul>
<?php foreach ($categories as $c): ?>
  <li>
  <?= htmlspecialchars($c['nom']) ?>
  <small><?= htmlspecialchars($c['description'] ?? '') ?></small>
  <form method="post" style="display:inline" onsubmit="return confirm('Supprimer ?')">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
    <button>Supprimer</button>
  </form>
  <form method="post" style="display:inline">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <input type="hidden" name="update_id" value="<?= $c['id'] ?>">
  <input name="name" value="<?= htmlspecialchars($c['nom']) ?>" required>
  <input name="description" placeholder="Description" value="<?= htmlspecialchars($c['description'] ?? '') ?>">
  <button>Modifier</button>
</form>
</li>
<?php endforeach; ?>
</ul>
</main>
<?php include '../includes/footer.php'; ?>