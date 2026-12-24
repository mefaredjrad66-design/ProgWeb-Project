<?php
$pdo = new PDO('mysql:host=localhost;dbname=biblio;charset=utf8mb4', 'root', '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['name']))) {
    $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
    $stmt->execute([trim($_POST['name'])]);
    header('Location: categories.php');
    exit;
}
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>
<h1>Catégories</h1>
<form method="post">
  <input name="name" required>
  <button>Ajouter</button>
</form>
<ul>
<?php foreach ($categories as $c): ?>
  <li><?= htmlspecialchars($c['name']) ?></li>
<?php endforeach; ?>
</ul>