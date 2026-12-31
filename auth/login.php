
<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !verifyCsrfToken($token)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($email) || !is_string($password)) {
        $error = "Invalid form data.";
    } else {

        $email = trim($email);

        if ($email === '' || $password === '') {
            $error = "All fields are required.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email address.";
        }
        else {

            $sql = "SELECT id, nom, prenom, email, mot_de_passe, role, actif
                    FROM utilisateurs
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':email' => $email
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                $user &&
                !empty($user['mot_de_passe']) &&
                password_verify($password, $user['mot_de_passe'])
            ) {

                if ((int)$user['actif'] !== 1) {
                    $error = "Your account is inactive.";
                }
                elseif (
                    $user['role'] !== 'admin' &&
                    $user['role'] !== 'etudiant'
                ) {
                    $error = "Invalid account permissions.";
                }
                else {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['prenom'] = $user['prenom'];
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] === 'admin') {
                        header('Location: ../admin/dashboard.php');
                        exit;
                    }

                    header('Location: ../etudiant/dashboard.php');
                    exit;
                }

            } else {
                $error = "Incorrect email or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - BiblioUniv</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width:100%; max-width:420px;">

        <h2 class="text-center">BiblioUniv</h2>
        <h4 class="text-center mb-4">Log in</h4>

        <?php if ($error !== '') { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    maxlength="100"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Log in
            </button>

        </form>

        <p class="text-center mt-3">
            Don't have an account?
            <a href="register.php">Sign up</a>
        </p>

        <div class="text-center">
            <a href="../index.php">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>
