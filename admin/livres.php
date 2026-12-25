<?php
$pdo = new PDO('mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4', 'root', '');
$livres = $pdo->query('SELECT livres.*, categories.nom AS categorie
    FROM livres JOIN categories ON livres.categorie_id = categories.id')->fetchAll();
?>
<h1>Livres</h1>
<ul>
<?php foreach ($livres as $l): ?>
  <li><?= htmlspecialchars($l['titre']) ?> (<?= htmlspecialchars($l['categorie']) ?>)</li>
<?php endforeach; ?>
</ul>