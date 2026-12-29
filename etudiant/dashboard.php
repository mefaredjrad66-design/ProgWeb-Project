
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'etudiant') {
    header("Location: ../auth/login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once '../includes/db.php';


$stmt = $pdo->prepare(
    "SELECT nom, prenom, matricule, groupe, email
     FROM utilisateurs
     WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

include 'header-etudiant.php';
?>


<main class="container py-5">

    
<div class="mb-4">
<h2>
welcome,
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
    <h2 class="text-primary">—</h2>
     <p class="text-muted mb-0">My borrowed books</p>
    </div>
     </div>

     <div class="col-md-4">
     <div class="card shadow-sm border-0 p-3">
     <h5>Reservations pending</h5>
     <h2 class="text-warning">—</h2>
     <p class="text-muted mb-0">My reservations</p>
     </div>
    </div>

    <div class="col-md-4">
    <div class="card shadow-sm border-0 p-3">
    <h5>Overdue Books</h5>
    <h2 class="text-danger">—</h2>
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
<strong>name :</strong>
<?= htmlspecialchars($student['nom']) ?>
</div>

<div class="col-md-6">
<strong>First Name :</strong>
<?= htmlspecialchars($student['prenom']) ?>
</div>

<div class="col-md-6">
 <strong>Student ID :</strong>
 <?= htmlspecialchars($student['matricule']) ?>
</div>

<div class="col-md-6">
 <strong>Group :</strong>
<?= htmlspecialchars($student['groupe']) ?>
</div>

<div class="col-md-6">
<strong>Email :</strong>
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
     <tr>
     <td colspan="4" class="text-center text-muted">
     No loans to display at the moment.
     </td>
    </tr>
    </tbody>

    </table>

    </div>

        </div>
    </div>

</main>

</body>
</html>
