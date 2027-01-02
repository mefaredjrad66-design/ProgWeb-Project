<?php
require __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/book_cover.php';

$erreur = '';
$couverture = null;
$ancienneCouverture = null;
$operationReussie = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $editeur = trim($_POST['editeur'] ?? '');
    $annee = !empty($_POST['annee']) ? (int) $_POST['annee'] : null;
    $isbn = trim($_POST['isbn'] ?? '');
    $resume = trim($_POST['resume'] ?? '');

    $pos = ['options' => ['min_range' => 1]];

    $cat = filter_var(
        $_POST['categorie_id'] ?? null,
        FILTER_VALIDATE_INT,
        $pos
    );

    $nb = filter_var(
        $_POST['nb_exemplaires'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    );

    // Validate form data.
    if ($titre === '' || $auteur === '' || !$cat || $nb === false) {
        $erreur = 'Invalid data.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
        $stmt->execute([$cat]);

        if (!$stmt->fetch()) {
            $erreur = 'Invalid category.';
        }
    }

    // Validate update target and preserve old cover.
    $updateId = null;

    if ($erreur === '' && isset($_POST['update_id'])) {
        $updateId = filter_var(
            $_POST['update_id'],
            FILTER_VALIDATE_INT,
            $pos
        );

        if (!$updateId) {
            $erreur = 'Invalid book ID.';
        } else {
            $stmt = $pdo->prepare(
                'SELECT couverture FROM livres WHERE id = ?'
            );
            $stmt->execute([$updateId]);

            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$book) {
                $erreur = 'Book not found.';
            } else {
                $ancienneCouverture = $book['couverture'];

                $stmt = $pdo->prepare(
                    "SELECT COUNT(*) FROM emprunts
                     WHERE livre_id = ? AND statut <> 'rendu'"
                );
                $stmt->execute([$updateId]);

                if ($nb < $stmt->fetchColumn()) {
                    $erreur = 'Fewer copies than books currently on loan.';
                }
            }
        }
    }

    // Upload image only after validation succeeds.
    if ($erreur === '' && isset($_FILES['couverture'])) {
        $f = $_FILES['couverture'];

        if ($f['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($f['error'] !== UPLOAD_ERR_OK) {
                $erreur = 'Image upload failed.';
            } elseif ($f['size'] > 2 * 1024 * 1024) {
                $erreur = 'Image must not exceed 2 MB.';
            } else {
                $types = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png'
                ];

                $type = mime_content_type($f['tmp_name']);

                if (!isset($types[$type])) {
                    $erreur = 'Only JPG and PNG images are allowed.';
                } else {
                    $couverture = bin2hex(random_bytes(16))
                        . '.' . $types[$type];

                    $destination = __DIR__
                        . '/../assets/uploads/' . $couverture;

                    if (!move_uploaded_file(
                        $f['tmp_name'],
                        $destination
                    )) {
                        $couverture = null;
                        $erreur = 'Could not save uploaded image.';
                    }
                }
            }
        }
    }

    // Save book only if validation and upload succeeded.
    if ($erreur === '') {
        try {
            if ($updateId !== null) {
                $stmt = $pdo->prepare(
                    'UPDATE livres SET
                        titre = ?,
                        auteur = ?,
                        categorie_id = ?,
                        nb_disponibles = GREATEST(
                            0,
                            nb_disponibles + ? - nb_exemplaires
                        ),
                        nb_exemplaires = ?,
                        couverture = COALESCE(?, couverture),
                        editeur = ?,
                        annee = ?,
                        isbn = ?,
                        resume = ?
                     WHERE id = ?'
                );

                $stmt->execute([
                    $titre,
                    $auteur,
                    $cat,
                    $nb,
                    $nb,
                    $couverture,
                    $editeur,
                    $annee,
                    $isbn,
                    $resume,
                    $updateId
                ]);

                $operationReussie = true;

                // Delete old image only after successful UPDATE.
                if (
                    $couverture !== null &&
                    !empty($ancienneCouverture)
                ) {
                    $oldPath = __DIR__
                        . '/../assets/uploads/'
                        . basename($ancienneCouverture);

                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                header('Location: livres.php?msg=modif');
                exit;

            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO livres
                    (
                        titre,
                        auteur,
                        categorie_id,
                        nb_exemplaires,
                        nb_disponibles,
                        couverture,
                        editeur,
                        annee,
                        isbn,
                        resume
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $titre,
                    $auteur,
                    $cat,
                    $nb,
                    $nb,
                    $couverture,
                    $editeur,
                    $annee,
                    $isbn,
                    $resume
                ]);

                $operationReussie = true;

                header('Location: livres.php?msg=ajout');
                exit;
            }

        } catch (Throwable $e) {
            $erreur = 'Could not save the book.';
        }
    }

    // Delete only the newly uploaded image if saving failed.
    if (!$operationReussie && $couverture !== null) {
        $newPath = __DIR__
            . '/../assets/uploads/'
            . basename($couverture);

        if (is_file($newPath)) {
            @unlink($newPath);
        }
    }
}

// Load book for editing.
$edit = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

// Load categories and books.
$categories = $pdo->query(
    'SELECT * FROM categories ORDER BY nom'
)->fetchAll();

$livres = $pdo->query(
    'SELECT livres.*, categories.nom AS categorie
     FROM livres
     JOIN categories ON livres.categorie_id = categories.id'
)->fetchAll();
?>

<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<main style="max-width:1100px; margin:20px auto; padding:0 15px;">

<h1>Books</h1>

<?php
$messages = [
    'ajout' => 'Book added.',
    'modif' => 'Book updated.'
];
?>

<p id="msg" style="color:green">
    <?= htmlspecialchars($messages[$_GET['msg'] ?? ''] ?? '') ?>
</p>

<p style="color:red"><?= htmlspecialchars($erreur) ?></p>

<form method="post" enctype="multipart/form-data">

    <input type="hidden" name="csrf"
           value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

    <?php if ($edit): ?>
        <input type="hidden" name="update_id"
               value="<?= (int) $edit['id'] ?>">
    <?php endif; ?>

    <input name="titre" placeholder="Title" required
           value="<?= htmlspecialchars($edit['titre'] ?? '') ?>">

    <input name="auteur" placeholder="Author" required
           value="<?= htmlspecialchars($edit['auteur'] ?? '') ?>">

    <select name="categorie_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"
                <?= ($edit && $edit['categorie_id'] == $c['id'])
                    ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="nb_exemplaires" min="0" required
           value="<?= $edit['nb_exemplaires'] ?? 1 ?>">

    <input name="editeur" placeholder="Publisher"
           value="<?= htmlspecialchars($edit['editeur'] ?? '') ?>">

    <input type="number" name="annee" placeholder="Year"
           value="<?= htmlspecialchars($edit['annee'] ?? '') ?>">

    <input name="isbn" placeholder="ISBN" maxlength="20"
           value="<?= htmlspecialchars($edit['isbn'] ?? '') ?>">

    <textarea name="resume" placeholder="Summary"
              rows="4"
              style="display:block; width:100%; max-width:600px; margin:10px 0; padding:8px;"><?= htmlspecialchars($edit['resume'] ?? '') ?></textarea>

    <label class="btn btn-outline-secondary btn-sm">
        Choose file
        <input type="file" name="couverture"
               accept="image/jpeg,image/png" hidden
               onchange="document.getElementById('nom-fichier').textContent = this.files[0]?.name || 'No file chosen'">
    </label>

    <span id="nom-fichier">No file chosen</span>

    <button><?= $edit ? 'Update' : 'Add' ?></button>

</form>

<ul>
<?php foreach ($livres as $l): ?>
    <li>

        <?php
        $coverUrl = getBookCoverUrl($l['couverture'] ?? '', '../');
        ?>
        <img
            src="<?= htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8') ?>"
            width="50"
            alt="<?= htmlspecialchars($l['titre'], ENT_QUOTES, 'UTF-8') ?>">

        <?= htmlspecialchars($l['titre']) ?>
        (<?= htmlspecialchars($l['categorie']) ?>)
        — <strong><?= (int) $l['nb_disponibles'] ?>/<?= (int) $l['nb_exemplaires'] ?></strong> available

        <a href="livres.php?edit=<?= (int) $l['id'] ?>">
            Edit
        </a>

        <button type="button"
                class="btn-supprimer"
                data-id="<?= (int) $l['id'] ?>">
            Delete
        </button>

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

        const res = await fetch(
            '../ajax/supprimer_livre.php',
            {
                method: 'POST',
                body: data
            }
        );

        const json = await res.json();

        if (json.ok) {
            btn.closest('li').remove();
            document.getElementById('msg').textContent = 'Book deleted.';
        } else {
            alert(json.message || 'Error');
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
