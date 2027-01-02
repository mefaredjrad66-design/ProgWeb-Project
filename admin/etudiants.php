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

foreach (['id', 'delete_id', 'update_id', 'edit_id', 'toggle_id'] as $k) {
    if (isset($_POST[$k]) && !filter_var($_POST[$k], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('Invalid ID.');
    }
}

require __DIR__ . '/../includes/db.php';

if (isset($_POST['toggle_id'])) {
    $stmt = $pdo->prepare("UPDATE utilisateurs SET actif = 1 - actif WHERE id = ? AND role = 'etudiant'");
    $stmt->execute([$_POST['toggle_id']]);
    header('Location: etudiants.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$like = "%$q%";

$stmt = $pdo->prepare("
    SELECT * FROM utilisateurs
    WHERE role = 'etudiant'
    AND (nom LIKE ? OR prenom LIKE ? OR matricule LIKE ?)
    ORDER BY nom
");

$stmt->execute([$like, $like, $like]);
$etudiants = $stmt->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>

<main style="max-width:1100px; margin:20px auto; padding:0 15px;">

    <h1>Students Management</h1>

    <form method="get">
        <input
            name="q"
            placeholder="Search by name or student ID"
            value="<?= htmlspecialchars($q) ?>"
        >
        <button type="submit">Search</button>
    </form>

    <div style="overflow-x:auto;">
        <table class="table">
            <tr>
                <th>Student ID</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($etudiants as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['matricule'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['nom'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['prenom'] ?? '') ?></td>
                <td><?= $e['actif'] ? 'Active' : 'Disabled' ?></td>

                <td>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                        <input type="hidden" name="toggle_id" value="<?= $e['id'] ?>">

                        <button type="submit">
                            <?= $e['actif'] ? 'Deactivate' : 'Activate' ?>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($etudiants)): ?>
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>

</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
