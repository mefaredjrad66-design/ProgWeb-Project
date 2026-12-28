
<?php

require_once('../includes/db.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT
        e.id,
        e.date_emprunt,
        e.date_retour_prevue,
        e.date_retour_effective,
        e.statut,
        l.titre AS livre
    FROM emprunts e
    INNER JOIN livres l ON e.livre_id = l.id
    WHERE e.utilisateur_id = :user_id
    ORDER BY e.date_emprunt DESC
");

$stmt->execute([':user_id' => $userId]);

$emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$activeLoans = 0;
$overdueLoans = 0;
$completedLoans = 0;
$history = [];

foreach ($emprunts as $emprunt) {

    if ($emprunt['statut'] === 'en_cours') {
        $activeLoans++;
    } elseif ($emprunt['statut'] === 'en_retard') {
        $overdueLoans++;
    } elseif ($emprunt['statut'] === 'rendu') {
        $completedLoans++;
        $history[] = $emprunt;
    }
}

include 'header-etudiant.php';

?>

<main class="container py-5">

    <h2>My Loans</h2>

    <p class="text-muted">
        View your borrowed books and their return dates.
    </p>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Active Loans</h6>
                <h3 class="text-primary"><?php echo $activeLoans; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Overdue Books</h6>
                <h3 class="text-danger"><?php echo $overdueLoans; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Completed Loans</h6>
                <h3 class="text-success"><?php echo $completedLoans; ?></h3>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">List of my loans</h5>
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

                        <?php if (empty($emprunts)): ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No loans available.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($emprunts as $emprunt): ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($emprunt['livre'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = $emprunt['statut'];

                                        $statusLabels = [
                                            'en_cours' => 'Active',
                                            'en_retard' => 'Overdue',
                                            'rendu' => 'Returned'
                                        ];

                                        $label = $statusLabels[$status] ?? $status;

                                        $badgeClass = 'bg-primary';

                                        if ($status === 'en_retard') {
                                            $badgeClass = 'bg-danger';
                                        } elseif ($status === 'rendu') {
                                            $badgeClass = 'bg-success';
                                        }
                                        ?>

                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Loan History</h5>
        </div>

        <div class="card-body">

            <?php if (empty($history)): ?>

                <p class="text-muted mb-0">
                    No history available at the moment.
                </p>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Borrow Date</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($history as $item): ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($item['livre'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($item['date_emprunt'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($item['date_retour_effective'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</main>

<?php require_once('../includes/footer.php'); ?>
