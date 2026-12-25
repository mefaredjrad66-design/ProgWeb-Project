<?php
$pdo = new PDO('mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4', 'root', '');
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
    $stmt->execute([$_POST['delete_id']]);
    header('Location: livres.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['titre'] ?? ''))) {
    $stmt = $pdo->prepare('INSERT INTO livres (titre, auteur, categorie_id, nb_exemplaires) VALUES (?, ?, ?, ?)');
    $stmt->execute([trim($_POST['titre']), trim($_POST['auteur']), $_POST['categorie_id'], $_POST['nb_exemplaires']]);
    header('Location: livres.php');
    exit;
}
$categories = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$livres = $pdo->query('SELECT livres.*, categories.nom AS categorie
    FROM livres JOIN categories ON livres.categorie_id = categories.id')->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<h1>Livres</h1>
<form method="post">
  <input name="titre" placeholder="Titre" required>
  <input name="auteur" placeholder="Auteur" required>
  <select name="categorie_id" required>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="number" name="nb_exemplaires" min="0" value="1" required>
  <button>Ajouter</button>
</form>
<ul>
<?php foreach ($livres as $l): ?>
  <li>
  <?= htmlspecialchars($l['titre']) ?> (<?= htmlspecialchars($l['categorie']) ?>)
  <form method="post" style="display:inline" onsubmit="return confirm('Supprimer ?')">
    <input type="hidden" name="delete_id" value="<?= $l['id'] ?>">
    <button>Supprimer</button>
  </form>
</li>
<?php endforeach; ?>
</ul>
<?php include '../includes/footer.php'; ?>