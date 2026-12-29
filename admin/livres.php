<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}
require __DIR__ . '/../includes/db.php';

$erreur = '';
$couverture = null;
if (!empty($_FILES['couverture']['name'])) {
    $f = $_FILES['couverture'];
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $type = $f['error'] === 0 ? mime_content_type($f['tmp_name']) : '';
    if (!isset($types[$type]) || $f['size'] > 2 * 1024 * 1024) {
        $erreur = 'Invalid image: JPG or PNG, 2 MB maximum.';
    } else {
        $couverture = uniqid() . '.' . $types[$type];
        move_uploaded_file($f['tmp_name'], __DIR__ . '/../assets/uploads/' . $couverture);
    }
}
$editeur = trim($_POST['editeur'] ?? '');
$annee = !empty($_POST['annee']) ? (int) $_POST['annee'] : null;
$isbn = trim($_POST['isbn'] ?? '');
$resume = trim($_POST['resume'] ?? '');
if (isset($_POST['titre'])) {
    $pos = ['options' => ['min_range' => 1]];
    $cat = filter_var($_POST['categorie_id'] ?? null, FILTER_VALIDATE_INT, $pos);
    $nb = filter_var($_POST['nb_exemplaires'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
    $stmt->execute([$cat]);
    if (!$cat || $nb === false || !$stmt->fetch()) {
        $erreur = 'Invalid data.';
    } elseif (isset($_POST['update_id'])) {
        $id = filter_var($_POST['update_id'], FILTER_VALIDATE_INT, $pos);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM emprunts WHERE livre_id = ? AND statut <> 'rendu'");
        $stmt->execute([$id]);
        if (!$id || $nb < $stmt->fetchColumn()) {
            $erreur = 'Invalid ID, or fewer copies than books currently on loan.';
        }
    }
}
if (isset($_POST['update_id']) && !empty(trim($_POST['titre'] ?? '')) && $erreur === '') {
    $stmt = $pdo->prepare('UPDATE livres SET titre = ?, auteur = ?, categorie_id = ?, nb_disponibles = GREATEST(0, nb_disponibles + ? - nb_exemplaires), nb_exemplaires = ?, couverture = COALESCE(?, couverture), editeur = ?, annee = ?, isbn = ?, resume = ? WHERE id = ?');
    $stmt->execute([trim($_POST['titre']), trim($_POST['auteur']), $_POST['categorie_id'], $_POST['nb_exemplaires'], $_POST['nb_exemplaires'], $couverture, $editeur, $annee, $isbn, $resume, $_POST['update_id']]);
    header('Location: livres.php?msg=modif');
    exit;
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['titre'] ?? '')) && $erreur === '') {
    $stmt = $pdo->prepare('INSERT INTO livres (titre, auteur, categorie_id, nb_exemplaires, nb_disponibles, couverture, editeur, annee, isbn, resume) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([trim($_POST['titre']), trim($_POST['auteur']), $_POST['categorie_id'], $_POST['nb_exemplaires'], $_POST['nb_exemplaires'], $couverture, $editeur, $annee, $isbn, $resume]);
    header('Location: livres.php?msg=ajout');
    exit;
}
$categories = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$livres = $pdo->query('SELECT livres.*, categories.nom AS categorie
    FROM livres JOIN categories ON livres.categorie_id = categories.id')->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<main style="max-width:1100px; margin:20px auto; padding:0 15px;">
<h1>Books</h1>
<?php $messages = ['ajout' => 'Book added.', 'modif' => 'Book updated.']; ?>
<p id="msg" style="color:green"><?= htmlspecialchars($messages[$_GET['msg'] ?? ''] ?? '') ?></p>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <?php if ($edit): ?>
    <input type="hidden" name="update_id" value="<?= $edit['id'] ?>">
  <?php endif; ?>
  <input name="titre" placeholder="Title" required value="<?= htmlspecialchars($edit['titre'] ?? '') ?>">
  <input name="auteur" placeholder="Author" required value="<?= htmlspecialchars($edit['auteur'] ?? '') ?>">
  <select name="categorie_id" required>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= ($edit && $edit['categorie_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="number" name="nb_exemplaires" min="0" required value="<?= $edit['nb_exemplaires'] ?? 1 ?>">
  <input name="editeur" placeholder="Publisher" value="<?= htmlspecialchars($edit['editeur'] ?? '') ?>">
  <input type="number" name="annee" placeholder="Year" value="<?= htmlspecialchars($edit['annee'] ?? '') ?>">
  <input name="isbn" placeholder="ISBN" maxlength="20" value="<?= htmlspecialchars($edit['isbn'] ?? '') ?>">
  <textarea name="resume" placeholder="Summary" rows="4" style="display:block; width:100%; max-width:600px; margin:10px 0; padding:8px;"><?= htmlspecialchars($edit['resume'] ?? '') ?></textarea>
  <label class="btn btn-outline-secondary btn-sm">
    Choose file
    <input type="file" name="couverture" accept="image/jpeg,image/png" hidden
           onchange="document.getElementById('nom-fichier').textContent = this.files[0]?.name || 'No file chosen'">
  </label>
  <span id="nom-fichier">No file chosen</span>  <button><?= $edit ? 'Update' : 'Add' ?></button>
</form>
<ul>
<?php foreach ($livres as $l): ?>
  <li>
    <?php if (!empty($l['couverture'])): ?>
      <img src="/ProgWeb-Project/assets/uploads/<?= htmlspecialchars($l['couverture']) ?>" width="50" alt="">
    <?php endif; ?>
    <?= htmlspecialchars($l['titre']) ?> (<?= htmlspecialchars($l['categorie']) ?>)
    <a href="/ProgWeb-Project/admin/livres.php?edit=<?= $l['id'] ?>">Edit</a> <button type="button" class="btn-supprimer" data-id="<?= $l['id'] ?>">Delete</button>
  </li>
<?php endforeach; ?>
</ul>
</main>
<script>
document.querySelectorAll('.btn-supprimer').forEach(btn => {
  btn.addEventListener('click', async () => {
    if (!confirm('Delete this book?')) return;
    const data = new FormData();
    data.append('id', btn.dataset.id);
    data.append('csrf', '<?= $_SESSION['csrf'] ?>');
    const res = await fetch('/ProgWeb-Project/ajax/supprimer_livre.php', { method: 'POST', body: data });
    const json = await res.json();
    if (json.ok) { btn.closest('li').remove(); document.getElementById('msg').textContent = 'Book deleted.'; }
    else alert(json.message || 'Error');
  });
});
</script>
<?php include '../includes/footer.php'; ?>