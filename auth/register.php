<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/db.php';
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        http_response_code(403);

        if ($isAjax) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'success' => false,
                'message' => 'Invalid CSRF token.'
            ]);
        } else {
            echo 'Invalid CSRF token.';
        }

        exit;
    }

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $groupe = trim($_POST['groupe'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (
        empty($nom) ||
        empty($prenom) ||
        empty($matricule) ||
        empty($groupe) ||
        empty($email) ||
        empty($mot_de_passe)
    ) {
        $erreur = "All fields are required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Invalid email address.";
    }

    if ($erreur === "") {

        $sql = "SELECT id FROM utilisateurs
                WHERE email = :email OR matricule = :matricule";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':matricule' => $matricule
        ]);

        if ($stmt->fetch()) {
            $erreur = "Email or Student ID is already in use.";
        }
    }

    if ($erreur === "") {

        $password_hash = password_hash(
            $mot_de_passe,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO utilisateurs
                (nom, prenom, matricule, groupe, email, mot_de_passe)
                VALUES
                (:nom, :prenom, :matricule, :groupe, :email, :mot_de_passe)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':matricule' => $matricule,
            ':groupe' => $groupe,
            ':email' => $email,
            ':mot_de_passe' => $password_hash
        ]);

        $succes = "Account created successfully!";
    }

    if ($isAjax) {

        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode([
            'success' => ($erreur === ""),
            'message' => ($erreur !== "") ? $erreur : $succes
        ]);

        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - BiblioUniv</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width:100%; max-width:420px;">

        <h2 class="text-center">BiblioUniv</h2>
        <h4 class="text-center mb-4">Create an account</h4>

        <?php if ($erreur != '') { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($erreur); ?>
            </div>
        <?php } ?>

        <?php if ($succes != '') { ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($succes); ?>
            </div>
        <?php } ?>

        <form method="POST" id="registerForm">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <div id="responseMessage"></div>

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="nom" id="nom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="prenom" id="prenom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" name="matricule" id="matricule" class="form-control" required>
                <div id="matriculeMessage" class="small mt-1"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Group</label>
                <input type="text" name="groupe" id="groupe" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
                <div id="emailMessage" class="small mt-1"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary w-100">
                Sign Up
            </button>

        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="login.php">Log in</a>
        </p>

        <div class="text-center">
            <a href="../index.php">Back to Home</a>
        </div>

    </div>
</div>

<script src="../assets/js/register.js"></script>

</body>
</html>