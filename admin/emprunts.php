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

if (isset($_POST['utilisateur_id'], $_POST['livre_id'])) {
    $pos = ['options' => ['min_range' => 1]];
    $uid = filter_var($_POST['utilisateur_id'], FILTER_VALIDATE_INT, $pos);
    $lid = filter_var($_POST['livre_id'], FILTER_VALIDATE_INT, $pos);

    try {
        if (!$uid || !$lid) throw new DomainException('Invalid data.');

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE id = ? AND role = 'etudiant' AND actif = 1 FOR UPDATE");
        $stmt->execute([$uid]);

        if (!$stmt->fetch()) throw new DomainException('Invalid student.');

        $stmt = $pdo->prepare("SELECT COUNT(*) AS actifs, SUM(date_retour_prevue < CURDATE()) AS retards FROM emprunts WHERE utilisateur_id = ? AND statut <> 'rendu'");
        $stmt->execute([$uid]);
        $r = $stmt->fetch();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND livre_id = ? AND statut <> 'rendu'");
        $stmt->execute([$uid, $lid]);
        if ($stmt->fetchColumn() > 0) {
            throw new DomainException('This student already has an active loan for this book.');
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente'");
        $stmt->execute([$uid]);

        if ($r['actifs'] + $stmt->fetchColumn() >= 3) {
            throw new DomainException('The limit of 3 active reservations and loans has been reached.');
        }

        if ($r['retards'] > 0) {
            throw new DomainException('This student has an overdue loan.');
        }

        $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
        $stmt->execute([$lid]);

        if ($stmt->rowCount() !== 1) {
            throw new DomainException('Book is unavailable.');
        }

        $stmt = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'en_cours')");
        $stmt->execute([$uid, $lid]);

        $pdo->commit();

        header('Location: emprunts.php');
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();

        $erreur = $e instanceof DomainException
            ? $e->getMessage()
            : 'An error occurred. Please try again.';
    }
}

if (isset($_POST['retour_id'])) {
    $id = filter_var($_POST['retour_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        if (!$id) throw new DomainException('Invalid ID.');

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE emprunts SET statut = 'rendu', date_retour_effective = CURDATE() WHERE id = ? AND statut <> 'rendu'");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 1) {
            $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = (SELECT livre_id FROM emprunts WHERE id = ?)');
            $stmt->execute([$id]);
        }

        $pdo->commit();

        header('Location: emprunts.php');
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();

        $erreur = $e instanceof DomainException
            ? $e->getMessage()
            : 'An error occurred. Please try again.';
    }
}


$etudiants = $pdo->query("SELECT id, nom, prenom FROM utilisateurs WHERE role = 'etudiant' AND actif = 1 ORDER BY nom")->fetchAll();

$livres = $pdo->query('SELECT id, titre FROM livres WHERE nb_disponibles > 0 ORDER BY titre')->fetchAll();

$filter = ($_GET['filter'] ?? '') === 'overdue' ? 'overdue' : 'all';
$whereSql = $filter === 'overdue'
    ? "WHERE e.statut <> 'rendu' AND (e.statut = 'en_retard' OR e.date_retour_prevue < CURDATE())"
    : '';

$emprunts = $pdo->query("SELECT e.*, u.nom, u.prenom, l.titre FROM emprunts e
    JOIN utilisateurs u ON u.id = e.utilisateur_id
    JOIN livres l ON l.id = e.livre_id
    $whereSql
    ORDER BY e.date_emprunt DESC")->fetchAll();

$today = date('Y-m-d');

include __DIR__ . '/../includes/admin_header.php';
?>

<div class="container my-4">

    <h1>Loans Management</h1>

    <p class="text-danger"><?= htmlspecialchars($erreur) ?></p>

    <h5>Register a New Loan</h5>

    <form method="post" action="emprunts.php" class="mb-3">

        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

        <select name="utilisateur_id" required>
            <option value="">Select a student</option>
            <?php foreach ($etudiants as $u): ?>
                <option value="<?= $u['id'] ?>">
                    <?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="livre_id" required>
            <option value="">Select a book</option>
            <?php foreach ($livres as $l): ?>
                <option value="<?= $l['id'] ?>">
                    <?= htmlspecialchars($l['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="date" name="date_retour"
               value="<?= date('Y-m-d', strtotime('+14 days')) ?>"
               readonly required>

        <button type="submit" class="btn btn-primary btn-sm">
            Register Loan
        </button>

    </form>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0"><?= $filter === 'overdue' ? 'Overdue Loans' : 'Loans List' ?></h5>
        <div>
            <a href="emprunts.php" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">All Loans</a>
            <a href="emprunts.php?filter=overdue" class="btn btn-sm <?= $filter === 'overdue' ? 'btn-danger' : 'btn-outline-danger' ?>">Overdue Only</a>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="table">

            <tr>
                <th>Student</th>
                <th>Book</th>
                <th>Loan Date</th>
                <th>Expected Return Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($emprunts as $e): ?>
            <?php
            $isOverdue = $e['statut'] !== 'rendu'
                && ($e['statut'] === 'en_retard' || $e['date_retour_prevue'] < $today);
            $effectiveStatus = $isOverdue ? 'en_retard' : $e['statut'];
            ?>
            <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">

                <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>

                <td><?= htmlspecialchars($e['titre']) ?></td>

                <td><?= htmlspecialchars($e['date_emprunt'] ?? '') ?></td>

                <td><?= htmlspecialchars($e['date_retour_prevue'] ?? '') ?></td>

                <td>
                    <?php
                    $status = [
                        'en_cours' => 'Active',
                        'en_retard' => 'Overdue',
                        'rendu' => 'Returned'
                    ];
                    $badgeClass = $isOverdue ? 'bg-danger' : ($effectiveStatus === 'rendu' ? 'bg-success' : 'bg-primary');
                    ?>
                    <span class="badge <?= $badgeClass ?>">
                        <?= htmlspecialchars($status[$effectiveStatus] ?? $effectiveStatus) ?>
                    </span>
                </td>

                <td>
                    <?php if ($e['statut'] !== 'rendu'): ?>
                    <form method="post" action="emprunts.php">

                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                        <input type="hidden" name="retour_id" value="<?= $e['id'] ?>">

                        <button type="submit" class="btn btn-success btn-sm">
                            Return Book
                        </button>

                    </form>
                    <?php endif; ?>
                </td>

            </tr>
            <?php endforeach; ?>

            <?php if (empty($emprunts)): ?>
            <tr>
                <td colspan="6">No loans found.</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
