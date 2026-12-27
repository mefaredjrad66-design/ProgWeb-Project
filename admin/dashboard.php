<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/db.php';$nbLivres = $pdo->query('SELECT COUNT(*) FROM livres')->fetchColumn();
$nbCategories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$nbEtudiants = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'etudiant'")->fetchColumn();
$nbEmprunts = $pdo->query('SELECT COUNT(*) FROM emprunts')->fetchColumn();
$stats = $pdo->query('SELECT categories.nom, COUNT(livres.id) AS total
    FROM categories LEFT JOIN livres ON livres.categorie_id = categories.id
    GROUP BY categories.id, categories.nom')->fetchAll();
include '../includes/header.php';
?>
<h1>Dashboard</h1>
<p>Livres : <?= $nbLivres ?></p>
<p>Catégories : <?= $nbCategories ?></p>
<p>Étudiants : <?= $nbEtudiants ?></p>
<p>Emprunts : <?= $nbEmprunts ?></p>
<div style="max-width:600px">
  <canvas id="graphe"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('graphe'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($stats, 'nom')) ?>,
    datasets: [{ label: 'Livres par catégorie', data: <?= json_encode(array_column($stats, 'total')) ?> }]
  },
  options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
<?php include '../includes/footer.php'; ?>