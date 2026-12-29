
<?php
require_once '../includes/csrf.php';
require_once '../includes/db.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        $error = 'Invalid security token. Please try again.';
    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'update_profile') {

            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $groupe = trim($_POST['groupe'] ?? '');

            if ($nom === '' || $prenom === '' || $email === '' || $groupe === '') {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {

                $check = $pdo->prepare(
                    "SELECT id FROM utilisateurs WHERE email = ? AND id != ?"
                );
                $check->execute([$email, $userId]);

                if ($check->fetch()) {
                    $error = 'This email address is already used.';
                } else {

                    $update = $pdo->prepare(
                        "UPDATE utilisateurs
                         SET nom = ?, prenom = ?, email = ?, groupe = ?
                         WHERE id = ?"
                    );

                    $update->execute([
                        $nom,
                        $prenom,
                        $email,
                        $groupe,
                        $userId
                    ]);

                    $_SESSION['nom'] = $nom;
                    $_SESSION['prenom'] = $prenom;

                    $success = 'Profile updated successfully.';
                }
            }

        } elseif ($action === 'change_password') {

            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $stmt = $pdo->prepare(
                "SELECT mot_de_passe FROM utilisateurs WHERE id = ?"
            );
            $stmt->execute([$userId]);
            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                !$currentUser ||
                !password_verify($oldPassword, $currentUser['mot_de_passe'])
            ) {
                $error = 'Your current password is incorrect.';
            } elseif (strlen($newPassword) < 8) {
                $error = 'The new password must contain at least 8 characters.';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'The new passwords do not match.';
            } else {

                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $update = $pdo->prepare(
                    "UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?"
                );

                $update->execute([$hashedPassword, $userId]);

                $success = 'Password changed successfully.';
            }

        } else {
            $error = 'Invalid request.';
        }
    }
}

$stmt = $pdo->prepare(
    "SELECT nom, prenom, matricule, groupe, email
     FROM utilisateurs
     WHERE id = ?"
);

$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}

require_once 'header-etudiant.php';
?>

<div class="container py-4">

    <h1>My Profile</h1>
    <p>View and manage your personal information.</p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm p-4 mb-4">

        <h3>Personal Information</h3>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="update_profile">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="nom" class="form-control"
                       value="<?php echo htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8'); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="prenom" class="form-control"
                       value="<?php echo htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8'); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" class="form-control"
                       value="<?php echo htmlspecialchars($user['matricule'], ENT_QUOTES, 'UTF-8'); ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Group</label>
                <input type="text" name="groupe" class="form-control"
                       value="<?php echo htmlspecialchars($user['groupe'], ENT_QUOTES, 'UTF-8'); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

        </form>

    </div>

    <div class="card shadow-sm p-4">

        <h3>Change Password</h3>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="change_password">

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="old_password"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password"
                       class="form-control" minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password"
                       class="form-control" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Change Password
            </button>

        </form>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
