
<?php

$reservations = [];
?>

<?php include 'header-etudiant.php'; ?>

<main class="container py-5">

 <div class="mb-4">
 <h2>My Reservations</h2>
 <p class="text-muted">
     Manage your book reservation requests.
</p>
</div>

<div class="row g-3 mb-4">

<div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
<h6 class="text-muted">Total reservations</h6>
<h3>—</h3>
</div>
</div>

<div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
 <h6 class="text-muted">Pending</h6>
 <h3 class="text-warning">—</h3>
 </div></div>

<div class="col-md-4">
<div class="card border-0 shadow-sm p-3">
<h6 class="text-muted">Accepted</h6>
 <h3 class="text-success">—</h3>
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
tr>
 <th>Book Title</th>
<th>Reservation Date</th>
<th>Status</th>
 <th>Action</th>
</tr>
 </thead>

<tbody>

<?php if (empty($reservations)): ?>

 <tr>
<td colspan="4"
class="text-center text-muted py-4">
No reservations available at the moment.
 </td>
</tr>

<?php else: ?>

 <?php foreach ($reservations as $reservation): ?>

<tr>
<td>
<?= htmlspecialchars($reservation['livre']) ?>
</td>

 <td>
<?= htmlspecialchars($reservation['date']) ?>
</td>

<td>
<span class="badge bg-warning text-dark">
 <?= htmlspecialchars($reservation['statut']) ?>
 </span>
  </td>

 <td>
 <?php if ($reservation['statut'] == 'En attente'): ?>
  <button class="btn btn-sm btn-danger" disabled>
        cancel
 </button>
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

</body>
</html>
