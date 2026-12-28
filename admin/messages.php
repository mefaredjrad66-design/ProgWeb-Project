<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';

// تعليم الرسالة مقروءة
if (isset($_POST['lu_id'])) {
      if (!filter_var($_POST['lu_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('ID invalide.');
    }
    $stmt = $pdo->prepare('UPDATE messages SET lu = 1 WHERE id = ?');
    $stmt->execute([$_POST['lu_id']]);
    header('Location: /ProgWeb-Project/admin/messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY lu, date_envoi DESC')->fetchAll();

include '../includes/header.php';
?>
<div class="container my-4">
<h1>Messages</h1>
<table class="table">
  <tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>Date</th><th>État</th></tr>
  <?php foreach ($messages as $m): ?>
  <tr class="<?= $m['lu'] ? '' : 'table-warning' ?>">
    <td><?= htmlspecialchars($m['nom'] ?? '') ?></td>
    <td><?= htmlspecialchars($m['email'] ?? '') ?></td>
    <td><?= htmlspecialchars($m['sujet'] ?? '') ?></td>
    <td><?= nl2br(htmlspecialchars($m['message'] ?? '')) ?></td>
    <td><?= htmlspecialchars($m['date_envoi']) ?></td>
    <td>
      <?php if ($m['lu']): ?>
        Lu
      <?php else: ?>
        <form method="post" action="/ProgWeb-Project/admin/messages.php">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
          <input type="hidden" name="lu_id" value="<?= $m['id'] ?>">
          <button class="btn btn-primary btn-sm">Marquer comme lu</button>
        </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>