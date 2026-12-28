<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';

// قبول أو رفض الحجز
$erreur = '';
if (isset($_POST['id'], $_POST['action'])) {
      if (!filter_var($_POST['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('ID invalide.');
    }
        if (!in_array($_POST['action'], ['valider', 'refuser'], true)) {
        http_response_code(400);
        exit('Action invalide.');
    }
        if ($_POST['action'] === 'refuser') {
        $stmt = $pdo->prepare("UPDATE reservations SET statut = 'refusee' WHERE id = ? AND statut = 'en_attente'");
        $stmt->execute([$_POST['id']]);
        header('Location: /ProgWeb-Project/admin/reservations.php');
        exit;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT utilisateur_id, livre_id FROM reservations WHERE id = ? AND statut = 'en_attente' FOR UPDATE");
        $stmt->execute([$_POST['id']]);
        $res = $stmt->fetch();
        if (!$res) throw new DomainException('Réservation déjà traitée.');
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE id = ? AND actif = 1 FOR UPDATE');
        $stmt->execute([$res['utilisateur_id']]);
        if (!$stmt->fetch()) throw new DomainException('Compte désactivé.');
        $stmt = $pdo->prepare("SELECT COUNT(*) AS actifs, SUM(date_retour_prevue < CURDATE()) AS retards FROM emprunts WHERE utilisateur_id = ? AND statut <> 'rendu'");
        $stmt->execute([$res['utilisateur_id']]);
        $r = $stmt->fetch();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente' AND id <> ?");
        $stmt->execute([$res['utilisateur_id'], $_POST['id']]);
        if ($r['actifs'] + $stmt->fetchColumn() >= 3) throw new DomainException('Limite de 3 réservations et emprunts atteinte.');
        if ($r['retards'] > 0) throw new DomainException('Cet étudiant a un emprunt en retard.');

        $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
        $stmt->execute([$res['livre_id']]);
        if ($stmt->rowCount() !== 1) throw new DomainException('Livre indisponible.');

        $stmt = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'en_cours')");
        $stmt->execute([$res['utilisateur_id'], $res['livre_id']]);

        $stmt = $pdo->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?");
        $stmt->execute([$_POST['id']]);

        $pdo->commit();
        header('Location: /ProgWeb-Project/admin/reservations.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erreur = $e instanceof DomainException ? $e->getMessage() : 'Erreur, veuillez réessayer.';
    }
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
<p class="text-danger"><?= htmlspecialchars($erreur) ?></p>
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