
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

if (isset($_POST['lu_id'])) {

    if (!filter_var($_POST['lu_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('Invalid ID.');
    }

    $stmt = $pdo->prepare('UPDATE messages SET lu = 1 WHERE id = ?');
    $stmt->execute([$_POST['lu_id']]);

    header('Location: /ProgWeb-Project/admin/messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY lu, date_envoi DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-4">

    <h1>Messages Management</h1>

    <div style="overflow-x:auto;">
        <table class="table">

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php foreach ($messages as $m): ?>

            <tr class="<?= $m['lu'] ? '' : 'table-warning' ?>">

                <td><?= htmlspecialchars($m['nom'] ?? '') ?></td>

                <td><?= htmlspecialchars($m['email'] ?? '') ?></td>

                <td><?= htmlspecialchars($m['sujet'] ?? '') ?></td>

                <td><?= nl2br(htmlspecialchars($m['message'] ?? '')) ?></td>

                <td><?= htmlspecialchars($m['date_envoi'] ?? '') ?></td>

                <td>
                    <?php if ($m['lu']): ?>

                        <span class="text-success">Read</span>

                    <?php else: ?>

                        <form method="post" action="/ProgWeb-Project/admin/messages.php">

                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                            <input type="hidden" name="lu_id" value="<?= $m['id'] ?>">

                            <button type="submit" class="btn btn-primary btn-sm">
                                Mark as Read
                            </button>

                        </form>

                    <?php endif; ?>
                </td>

            </tr>

            <?php endforeach; ?>

            <?php if (empty($messages)): ?>
            <tr>
                <td colspan="6">No messages found.</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
