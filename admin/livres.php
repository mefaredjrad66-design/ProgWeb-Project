<?php
$pdo = new PDO('mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4', 'root', '');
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
  <button type="button" class="btn-supprimer" data-id="<?= $l['id'] ?>">Supprimer</button>
</li>
<?php endforeach; ?>
</ul>
<script>
document.querySelectorAll('.btn-supprimer').forEach(btn => {
  btn.addEventListener('click', async () => {
    if (!confirm('Supprimer ?')) return;
    const data = new FormData();
    data.append('id', btn.dataset.id);
    const res = await fetch('/ProgWeb-Project/ajax/supprimer_livre.php', { method: 'POST', body: data });
    const json = await res.json();
    if (json.ok) btn.closest('li').remove();
    else alert('Erreur');
  });
});
</script>
<?php include '../includes/footer.php'; ?>