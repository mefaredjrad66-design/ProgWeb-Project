
<?php

$emprunts = [];
?>

<?php include 'header-etudiant.php'; ?>

<main class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">
<div>
<h2>my loans</h2>
 <p class="text-muted">
               View your borrowed books and their return dates.
 </p>
</div> </div>
<div class="row g-3 mb-4">

 <div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
 <h6 class="text-muted">Active Loans</h6>
 <h3 class="text-primary">—</h3>
</div>
</div>

<div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
 <h6 class="text-muted">Overdue Books</h6>
 <h3 class="text-danger">—</h3>
 </div>
</div>
<div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
<h6 class="text-muted">Completed Loans</h6>
<h3 class="text-success">—</h3>
</div>
</div>
</div>

    <div class="card border-0 shadow-sm">

<div class="card-header bg-white py-3">
     <h5 class="mb-0">List of my loans</h5></div>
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
 <td colspan="4"
 class="text-center text-muted py-4">
                     No loans available.
</td>
</tr>

<?php else: ?>

<?php foreach ($emprunts as $emprunt): ?>
<tr>
<td><?= htmlspecialchars($emprunt['livre']) ?></td>
 <td><?= htmlspecialchars($emprunt['date_emprunt']) ?></td>
<td><?= htmlspecialchars($emprunt['date_retour']) ?></td>
 <td>
        <span class="badge bg-primary">
<?= htmlspecialchars($emprunt['statut']) ?>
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
<p class="text-muted mb-0">
      No history available at the moment.
  </p>
     </div>
    </div>

</main>

</body>
</html>
