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
if (isset($_POST['id'], $_POST['action'])) {
    if (!filter_var($_POST['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('Invalid ID.');
    }
    if (!in_array($_POST['action'], ['valider', 'refuser'], true)) {
        http_response_code(400);
        exit('Invalid action.');
    }
    if ($_POST['action'] === 'refuser') {
        $stmt = $pdo->prepare("UPDATE reservations SET statut = 'refusee' WHERE id = ? AND statut = 'en_attente'");
        $stmt->execute([$_POST['id']]);
        header('Location: /ProgWeb-Project/admin/reservations.php');
        exit;
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("SELECT utilisateur_id, livre_id FROM reservations WHERE id = ? AND statut = 'en_attente' FOR UPDATE");
        $stmt->execute([$_POST['id']]);
        $res = $stmt->fetch();
        if (!$res) throw new DomainException('Reservation already processed.');

        $stmt = $pdo->prepare("
        SELECT id
        FROM utilisateurs
        WHERE id = ?
        AND role = 'etudiant'
        AND actif = 1
        FOR UPDATE
");
        $stmt->execute([$res['utilisateur_id']]);

        if (!$stmt->fetch()) {
        throw new DomainException('Reservation owner is not an active student.');
}

        $stmt = $pdo->prepare("SELECT COUNT(*) AS actifs, SUM(date_retour_prevue < CURDATE()) AS retards FROM emprunts WHERE utilisateur_id = ? AND statut <> 'rendu'");
        $stmt->execute([$res['utilisateur_id']]);
        $r = $stmt->fetch();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente' AND id <> ?");
        $stmt->execute([$res['utilisateur_id'], $_POST['id']]);
        if ($r['actifs'] + $stmt->fetchColumn() >= 3) throw new DomainException('Limit of 3 reservations and loans reached.');
        if ($r['retards'] > 0) throw new DomainException('This student has an overdue loan.');

        $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
        $stmt->execute([$res['livre_id']]);
        if ($stmt->rowCount() !== 1) throw new DomainException('Book not available.');

        $stmt = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'en_cours')");
        $stmt->execute([$res['utilisateur_id'], $res['livre_id']]);

        $stmt = $pdo->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?");
        $stmt->execute([$_POST['id']]);

        $pdo->commit();
        header('Location: /ProgWeb-Project/admin/reservations.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erreur = $e instanceof DomainException ? $e->getMessage() : 'Error, please try again.';
    }
}

$reservations = $pdo->query('SELECT r.*, u.nom, u.prenom, l.titre
    FROM reservations r
    JOIN utilisateurs u ON u.id = r.utilisateur_id
    JOIN livres l ON l.id = r.livre_id
    ORDER BY r.date_reservation DESC')->fetchAll();
$labels = ['en_attente' => 'Pending', 'validee' => 'Approved', 'refusee' => 'Rejected', 'annulee' => 'Cancelled'];

include '../includes/header.php';
?>
<div class="container my-4">
<h1>Reservations</h1>
<p class="text-danger"><?= htmlspecialchars($erreur) ?></p>
<table class="table">
  <tr><th>Student</th><th>Book</th><th>Date</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($reservations as $r): ?>
  <tr>
    <td><?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?></td>
    <td><?= htmlspecialchars($r['titre']) ?></td>
    <td><?= htmlspecialchars($r['date_reservation'] ?? '') ?></td>
    <td><?= htmlspecialchars($labels[$r['statut']] ?? $r['statut']) ?></td>
    <td>
      <?php if ($r['statut'] === 'en_attente'): ?>
      <form method="post" action="/ProgWeb-Project/admin/reservations.php">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn btn-success btn-sm" name="action" value="valider">Approve</button>
        <button class="btn btn-danger btn-sm" name="action" value="refuser">Reject</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>