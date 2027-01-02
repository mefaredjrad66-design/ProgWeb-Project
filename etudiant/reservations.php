<?php

require_once('../includes/db.php');
require_once('../includes/csrf.php');

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

$sql = "SELECT
            r.id,
            r.date_reservation,
            r.statut,
            l.titre
        FROM reservations r
        INNER JOIN livres l ON r.livre_id = l.id
        WHERE r.utilisateur_id = :user_id
        ORDER BY r.date_reservation DESC, r.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $userId]);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalReservations = count($reservations);
$pendingReservations = 0;
$acceptedReservations = 0;

foreach ($reservations as $reservation) {
    if ($reservation['statut'] === 'en_attente') {
        $pendingReservations++;
    }

    if ($reservation['statut'] === 'validee') {
        $acceptedReservations++;
    }
}

$statusLabels = [
    'en_attente' => ['Pending', 'bg-warning text-dark'],
    'validee' => ['Accepted', 'bg-success'],
    'refusee' => ['Rejected', 'bg-danger'],
    'annulee' => ['Cancelled', 'bg-secondary']
];

?>
<?php include 'header-etudiant.php'; ?>

<main class="container py-5">

    <div class="mb-4">
        <h2>My Reservations</h2>
        <p class="text-muted">
            Manage your book reservation requests.
        </p>
    </div>

    <div id="cancel-result" class="mb-3"></div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total reservations</h6>
                <h3><?= $totalReservations ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Pending</h6>
                <h3 class="text-warning"><?= $pendingReservations ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Accepted</h6>
                <h3 class="text-success"><?= $acceptedReservations ?></h3>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">List of my reservations</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Reservation Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($reservations)): ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No reservations available at the moment.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($reservations as $reservation): ?>

                                <?php
                                $status = $statusLabels[$reservation['statut']]
                                    ?? ['Unknown', 'bg-secondary'];
                                ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($reservation['titre']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reservation['date_reservation']) ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $status[1] ?>">
                                            <?= htmlspecialchars($status[0]) ?>
                                        </span>
                                    </td>

                                    <td>

                                        <?php if ($reservation['statut'] === 'en_attente'): ?>

                                            <form class="cancel-form">
                                                <input
                                                    type="hidden"
                                                    name="reservation_id"
                                                    value="<?= (int) $reservation['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                                >

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Cancel
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <span class="text-muted">—</span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.cancel-form');
    const result = document.getElementById('cancel-result');

    forms.forEach(function (form) {

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            if (!confirm('Are you sure you want to cancel this reservation?')) {
                return;
            }

            const button = form.querySelector('button');
            button.disabled = true;
            button.textContent = 'Cancelling...';

            try {

                const response = await fetch('../ajax/cancel.php', {
                    method: 'POST',
                    body: new FormData(form)
                });

                const data = await response.json();

                if (data.success) {
                    result.className = 'alert alert-success mb-3';
                    result.textContent = data.message;
                    window.location.reload();
                } else {
                    result.className = 'alert alert-danger mb-3';
                    result.textContent = data.message;
                    button.disabled = false;
                    button.textContent = 'Cancel';
                }

            } catch (error) {

                result.className = 'alert alert-danger mb-3';
                result.textContent = 'An error occurred. Please try again.';
                button.disabled = false;
                button.textContent = 'Cancel';

            }

        });

    });

});
</script>

<?php require_once '../includes/footer.php'; ?>
