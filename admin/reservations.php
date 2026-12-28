<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';

// قبول أو رفض الحجز
if (isset($_POST['id'], $_POST['action'])) {
      if (!filter_var($_POST['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('ID invalide.');
    }
        if (!in_array($_POST['action'], ['valider', 'refuser'], true)) {
        http_response_code(400);
        exit('Action invalide.');
    }
    $statut = $_POST['action'] === 'valider' ? 'validee' : 'refusee';
    $stmt = $pdo->prepare("UPDATE reservations SET statut = ? WHERE id = ? AND statut = 'en_attente'");
    $stmt->execute([$statut, $_POST['id']]);
    header('Location: /ProgWeb-Project/admin/reservations.php');
    exit;
}

$reservations = $pdo->query('SELECT r.*, u.nom, u.prenom, l.titre
    FROM reservations r
    JOIN utilisateurs u ON u.id = r.utilisateur_id
    JOIN livres l ON l.id = r.livre_id
    ORDER BY r.date_reservation DESC')->fetchAll();

include '../includes/header.php';
?>
<div class="container my-4">
<h1>Réservations</h1>
<table class="table">
  <tr><th>Étudiant</th><th>Livre</th><th>Date</th><th>Statut</th><th>Action</th></tr>
  <?php foreach ($reservations as $r): ?>
  <tr>
    <td><?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?></td>
    <td><?= htmlspecialchars($r['titre']) ?></td>
    <td><?= htmlspecialchars($r['date_reservation'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['statut']) ?></td>
    <td>
      <?php if ($r['statut'] === 'en_attente'): ?>
      <form method="post" action="/ProgWeb-Project/admin/reservations.php">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn btn-success btn-sm" name="action" value="valider">Accepter</button>
        <button class="btn btn-danger btn-sm" name="action" value="refuser">Refuser</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>