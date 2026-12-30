
<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/db.php';

$nbLivres = $pdo->query('SELECT COUNT(*) FROM livres')->fetchColumn();

$nbCategories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$nbEtudiants = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'etudiant'")->fetchColumn();

$nbEmprunts = $pdo->query('SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL')->fetchColumn();

$nbRetards = $pdo->query('SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()')->fetchColumn();

$nbReservations = $pdo->query("SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente'")->fetchColumn();

$stats = $pdo->query('
    SELECT categories.nom, COUNT(emprunts.id) AS total
    FROM categories
    LEFT JOIN livres ON livres.categorie_id = categories.id
    LEFT JOIN emprunts ON emprunts.livre_id = livres.id
    GROUP BY categories.id, categories.nom
')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main style="max-width:1100px; margin:20px auto; padding:0 15px;">

    <h1>Admin Dashboard</h1>

    <div>
        <a href="/ProgWeb-Project/admin/categories.php">Categories</a> |
        <a href="/ProgWeb-Project/admin/livres.php">Books</a> |
        <a href="/ProgWeb-Project/admin/etudiants.php">Students</a> |
        <a href="/ProgWeb-Project/admin/reservations.php">Reservations</a> |
        <a href="/ProgWeb-Project/admin/emprunts.php">Loans</a> |
        <a href="/ProgWeb-Project/admin/messages.php">Messages</a> |

        <form action="/ProgWeb-Project/auth/logout.php" method="POST" class="d-inline">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="btn btn-link text-danger p-0">
                Logout
            </button>
        </form>
    </div>

    <p>Books: <?= $nbLivres ?></p>
    <p>Categories: <?= $nbCategories ?></p>
    <p>Students: <?= $nbEtudiants ?></p>
    <p>Active Loans: <?= $nbEmprunts ?></p>
    <p>Overdue Loans: <?= $nbRetards ?></p>
    <p>Pending Reservations: <?= $nbReservations ?></p>

    <div style="max-width:600px">
        <canvas id="graphe"></canvas>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
new Chart(document.getElementById('graphe'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($stats, 'nom')) ?>,
        datasets: [{
            label: 'Loans by Category',
            data: <?= json_encode(array_column($stats, 'total')) ?>
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
