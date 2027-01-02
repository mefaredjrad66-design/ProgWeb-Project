<?php
require_once __DIR__ . '/../includes/csrf.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Espace Étudiant - BiblioUniv</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" defer></script>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom" data-bs-theme="dark">

    <div class="container-fluid page-width">

        <a class="navbar-brand" href="../index.php">
            BiblioUniv
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#studentNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="studentNavbar">

            <ul class="navbar-nav ms-auto me-lg-4 mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="catalogue.php">
                        Catalogue
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="reservations.php">
                        My Reservations
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="emprunts.php">
                        Loans
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="profile.php">
                        My Profile
                    </a>
                </li>

            </ul>

            <form action="../auth/logout.php" method="POST" class="d-inline">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit" class="btn-login border-0">
                    Log out
                </button>
            </form>

        </div>

    </div>

</nav>
