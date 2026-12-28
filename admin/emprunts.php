<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';
$erreur = '';

if (isset($_POST['utilisateur_id'], $_POST['livre_id'], $_POST['date_retour'])) {
    $uid = filter_var($_POST['utilisateur_id'], FILTER_VALIDATE_INT);
    $lid = filter_var($_POST['livre_id'], FILTER_VALIDATE_INT);
    $date = (string) $_POST['date_retour'];
    $d = DateTime::createFromFormat('Y-m-d', $date);
    $dateOk = $d && $d->format('Y-m-d') === $date && $date >= date('Y-m-d');

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE id = ? AND role = 'etudiant' AND actif = 1");
    $stmt->execute([$uid]);
    $stmt2 = $pdo->prepare("SELECT COUNT(*) AS actifs, SUM(date_retour_prevue < CURDATE()) AS retards FROM emprunts WHERE utilisateur_id = ? AND statut <> 'rendu'");
    $stmt2->execute([$uid]);
    $r = $stmt2->fetch();
    if (!$uid || !$lid || !$dateOk || !$stmt->fetchColumn()) {
        $erreur = 'Données invalides.';
        } elseif ($r['actifs'] >= 3) {
        $erreur = 'Limite de 3 emprunts atteinte.';
    } elseif ($r['retards'] > 0) {
        $erreur = 'Cet étudiant a un emprunt en retard.';
    } else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
        $stmt->execute([$lid]);
        if ($stmt->rowCount() === 1) {
            $stmt = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut) VALUES (?, ?, CURDATE(), ?, 'en_cours')");
            $stmt->execute([$uid, $lid, $date]);
            $pdo->commit();
            header('Location: /ProgWeb-Project/admin/emprunts.php');
            exit;
        }
        $pdo->rollBack();
        $erreur = 'Livre indisponible.';
    }
}

if (isset($_POST['retour_id'])) {
        if (!filter_var($_POST['retour_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        http_response_code(400);
        exit('ID invalide.');
    }
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("UPDATE emprunts SET statut = 'rendu', date_retour_effective = CURDATE() WHERE id = ? AND statut <> 'rendu'");
    $stmt->execute([$_POST['retour_id']]);
    if ($stmt->rowCount() === 1) {
        $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = (SELECT livre_id FROM emprunts WHERE id = ?)');
        $stmt->execute([$_POST['retour_id']]);
    }
    $pdo->commit();
    header('Location: /ProgWeb-Project/admin/emprunts.php');
    exit;
}

$pdo->exec("UPDATE emprunts SET statut = 'en_retard' WHERE statut = 'en_cours' AND date_retour_prevue < CURDATE()");

$etudiants = $pdo->query("SELECT id, nom, prenom FROM utilisateurs WHERE role = 'etudiant' AND actif = 1 ORDER BY nom")->fetchAll();
$livres = $pdo->query('SELECT id, titre FROM livres WHERE nb_disponibles > 0 ORDER BY titre')->fetchAll();
$emprunts = $pdo->query('SELECT e.*, u.nom, u.prenom, l.titre FROM emprunts e
    JOIN utilisateurs u ON u.id = e.utilisateur_id
    JOIN livres l ON l.id = e.livre_id
    ORDER BY e.date_emprunt DESC')->fetchAll();

include '../includes/header.php';
?>
<div class="container my-4">
<h1>Emprunts</h1>
<p class="text-danger"><?= htmlspecialchars($erreur) ?></p>
<form method="post" action="/ProgWeb-Project/admin/emprunts.php" class="mb-3">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <select name="utilisateur_id" required>
    <?php foreach ($etudiants as $u): ?>
      <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="livre_id" required>
    <?php foreach ($livres as $l): ?>
      <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['titre']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="date" name="date_retour" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
  <button class="btn btn-primary btn-sm">Enregistrer</button>
</form>
<table class="table">
  <tr><th>Étudiant</th><th>Livre</th><th>Emprunt</th><th>Retour prévu</th><th>Statut</th><th></th></tr>
  <?php foreach ($emprunts as $e): ?>
  <tr>
    <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>
    <td><?= htmlspecialchars($e['titre']) ?></td>
    <td><?= htmlspecialchars($e['date_emprunt'] ?? '') ?></td>
    <td><?= htmlspecialchars($e['date_retour_prevue'] ?? '') ?></td>
    <td><?= htmlspecialchars($e['statut']) ?></td>
    <td>
      <?php if ($e['statut'] !== 'rendu'): ?>
      <form method="post" action="/ProgWeb-Project/admin/emprunts.php">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <input type="hidden" name="retour_id" value="<?= $e['id'] ?>">
        <button class="btn btn-success btn-sm">Retour</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>