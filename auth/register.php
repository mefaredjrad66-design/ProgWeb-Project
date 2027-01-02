<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/db.php';

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !verifyCsrfToken($token)) {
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

    $fields = ['nom', 'prenom', 'matricule', 'groupe', 'email'];
    $data = [];

    foreach ($fields as $field) {
        $value = $_POST[$field] ?? '';

        if (!is_string($value)) {
            $erreur = "Invalid form data.";
            break;
        }

        $data[$field] = trim($value);
    }

    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';

    if (!is_string($mot_de_passe) || !is_string($confirmation)) {
        $erreur = "Invalid password.";
    }

    if ($erreur === "") {

        $nom = $data['nom'];
        $prenom = $data['prenom'];
        $matricule = $data['matricule'];
        $groupe = $data['groupe'];
        $email = $data['email'];

        if (
            $nom === '' ||
            $prenom === '' ||
            $matricule === '' ||
            $groupe === '' ||
            $email === '' ||
            $mot_de_passe === '' ||
            $confirmation === ''
        ) {
            $erreur = "All fields are required.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Invalid email address.";
        }
        elseif (strlen($mot_de_passe) < 8) {
            $erreur = "Password must contain at least 8 characters.";
        }
        elseif ($mot_de_passe !== $confirmation) {
            $erreur = "Passwords do not match.";
        }
        elseif (
            mb_strlen($nom, 'UTF-8') > 50 ||
            mb_strlen($prenom, 'UTF-8') > 50 ||
            mb_strlen($matricule, 'UTF-8') > 20 ||
            mb_strlen($groupe, 'UTF-8') > 10 ||
            mb_strlen($email, 'UTF-8') > 100
        ) {
            $erreur = "One or more fields exceed the allowed length.";
        }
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

        if ($password_hash === false) {
            $erreur = "Unable to create the account. Please try again.";
        } else {

            $sql = "INSERT INTO utilisateurs
                    (nom, prenom, matricule, groupe, email, mot_de_passe)
                    VALUES
                    (:nom, :prenom, :matricule, :groupe, :email, :mot_de_passe)";

            try {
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

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    $erreur = "Email or Student ID is already in use.";
                } else {
                    error_log($e->getMessage());
                    $erreur = "Unable to create the account. Please try again.";
                }
            }
        }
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

        <?php if ($erreur !== '') { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <?php if ($succes !== '') { ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($succes, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <form method="POST" id="registerForm">

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div id="responseMessage"></div>

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="nom" id="nom" class="form-control" maxlength="50" required>
            </div>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="prenom" id="prenom" class="form-control" maxlength="50" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" name="matricule" id="matricule" class="form-control" maxlength="20" required>
                <div id="matriculeMessage" class="small mt-1"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Group</label>
                <input type="text" name="groupe" id="groupe" class="form-control" maxlength="10" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" maxlength="100" required>
                <div id="emailMessage" class="small mt-1"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="mot_de_passe"
                    id="mot_de_passe"
                    class="form-control"
                    minlength="8"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input
                    type="password"
                    name="confirmation_mot_de_passe"
                    id="confirmation_mot_de_passe"
                    class="form-control"
                    minlength="8"
                    required
                >
                <div id="confirmPasswordMessage" class="small mt-1"></div>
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
