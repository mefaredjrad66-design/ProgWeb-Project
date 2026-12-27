<?php
include('../includes/db.php');

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $groupe = trim($_POST['groupe'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    // Validation
    if (
        empty($nom) ||
        empty($prenom) ||
        empty($matricule) ||
        empty($groupe) ||
        empty($email) ||
        empty($mot_de_passe)
    ) {
        $erreur = "Tous les champs sont obligatoires.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    }

    // Verification email et matricule
    if ($erreur === "") {

        $sql = "SELECT id FROM utilisateurs
                WHERE email = :email OR matricule = :matricule";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':matricule' => $matricule
        ]);

        if ($stmt->fetch()) {
            $erreur = "Email ou matricule déjà utilisé.";
        }
    }

    // Insertion dans la base de données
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

        $succes = "Compte créé avec succès !";
    }

    // Reponse AJAX
    if ($isAjax) {

        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode([
            'success' => ($erreur === ""),
            'message' => ($erreur !== "") ? $erreur : $succes
        ]);

        exit;
    }
}

include('../includes/header.php');
?>

<main class="container mt-5">

    <h2 class="text-center">Create an account</h2>

    <?php if (!empty($erreur)) { ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($erreur); ?>
        </div>
    <?php } ?>

    <?php if (!empty($succes)) { ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($succes); ?>
        </div>
    <?php } ?>

    <form method="POST" id="registerForm">

        <div id="responseMessage"></div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prenom</label>
            <input type="text" name="prenom" id="prenom"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="matricule" class="form-label">Matricule</label>
            <input type="text" name="matricule" id="matricule"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="groupe" class="form-label">Groupe</label>
            <input type="text" name="groupe" id="groupe"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="mot_de_passe" class="form-label">Password</label>
            <input type="password" name="mot_de_passe"
                   id="mot_de_passe" class="form-control" required>
        </div>

        <div class="mb-3">
            <button type="submit" name="register"
                    class="btn btn-primary">
                S'inscrire
            </button>
        </div>

    </form>

</main>

<?php include('../includes/footer.php'); ?>

<script src="../assets/js/register.js"></script>
</body>
</html>