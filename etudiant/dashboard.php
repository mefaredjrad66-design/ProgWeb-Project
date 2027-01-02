<?php

session_start();

require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT nom, prenom, matricule, groupe, email
    FROM utilisateurs
    WHERE id = :id
");

$stmt->execute([':id' => $userId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM emprunts
    WHERE utilisateur_id = :id
    AND statut IN ('en_cours', 'en_retard')
");

$stmt->execute([':id' => $userId]);
$activeLoans = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservations
    WHERE utilisateur_id = :id
    AND statut = 'en_attente'
");

$stmt->execute([':id' => $userId]);
$pendingReservations = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM emprunts
    WHERE utilisateur_id = :id
    AND statut <> 'rendu'
    AND (statut = 'en_retard' OR date_retour_prevue < CURDATE())
");

$stmt->execute([':id' => $userId]);
$overdueBooks = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT livres.titre,
           emprunts.date_emprunt,
           emprunts.date_retour_prevue,
           emprunts.statut
    FROM emprunts
    INNER JOIN livres ON emprunts.livre_id = livres.id
    WHERE emprunts.utilisateur_id = :id
    ORDER BY emprunts.date_emprunt DESC
");

$stmt->execute([':id' => $userId]);
$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header-etudiant.php';

?>

<main class="container py-5">

    <div class="mb-4">
        <h2>
            Welcome,
            <?= htmlspecialchars($student['prenom'] . ' ' . $student['nom']) ?>
        </h2>

        <p class="text-muted">
            Welcome to your BiblioUniv student portal.
        </p>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h5>Active Loans</h5>
                <h2 class="text-primary"><?= $activeLoans ?></h2>
                <p class="text-muted mb-0">My borrowed books</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h5>Reservations pending</h5>
                <h2 class="text-warning"><?= $pendingReservations ?></h2>
                <p class="text-muted mb-0">My reservations</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h5>Overdue Books</h5>
                <h2 class="text-danger"><?= $overdueBooks ?></h2>
                <p class="text-muted mb-0">To return</p>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">My Personal Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <strong>Name:</strong>
                    <?= htmlspecialchars($student['nom']) ?>
                </div>

                <div class="col-md-6">
                    <strong>First Name:</strong>
                    <?= htmlspecialchars($student['prenom']) ?>
                </div>

                <div class="col-md-6">
                    <strong>Student ID:</strong>
                    <?= htmlspecialchars($student['matricule']) ?>
                </div>

                <div class="col-md-6">
                    <strong>Group:</strong>
                    <?= htmlspecialchars($student['groupe']) ?>
                </div>

                <div class="col-md-6">
                    <strong>Email:</strong>
                    <?= htmlspecialchars($student['email']) ?>
                </div>

            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h5 class="mb-0">My Borrowed Books</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($loans) > 0): ?>
                            <?php $today = date('Y-m-d'); ?>
                            <?php foreach ($loans as $loan): ?>
                                <?php
                                $isOverdue = $loan['statut'] !== 'rendu'
                                    && ($loan['statut'] === 'en_retard' || $loan['date_retour_prevue'] < $today);
                                $effectiveStatus = $isOverdue ? 'en_retard' : $loan['statut'];
                                $statusLabels = ['en_cours' => 'Active', 'en_retard' => 'Overdue', 'rendu' => 'Returned'];
                                $badgeClass = $isOverdue ? 'bg-danger' : ($effectiveStatus === 'rendu' ? 'bg-success' : 'bg-primary');
                                ?>
                                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                    <td>
                                        <?= htmlspecialchars($loan['titre']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($loan['date_emprunt']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($loan['date_retour_prevue']) ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= htmlspecialchars($statusLabels[$effectiveStatus] ?? $effectiveStatus) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No loans to display at the moment.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<?php require_once '../includes/footer.php'; ?>
