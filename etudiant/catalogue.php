
<?php
require_once('../includes/db.php');
require_once('../includes/csrf.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    header('Location: ../auth/login.php');
    exit;
}

$categoriesStmt = $pdo->query(
    "SELECT id, nom FROM categories ORDER BY nom ASC"
);

$categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

require_once('header-etudiant.php');
?>

<meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">

    <h1>Book Catalogue</h1>

    <p>Browse books and make your reservations.</p>

    <form id="catalogue-form">

        <input
            type="text"
            id="search-input"
            placeholder="Search by title, author or ISBN..."
        >

        <select id="category-filter">

            <option value="0">All Categories</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?php echo (int)$category['id']; ?>">
                    <?php echo htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8'); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <select id="availability-filter">
            <option value="">All Books</option>
            <option value="available">Available</option>
            <option value="unavailable">Unavailable</option>
        </select>

        <button type="submit">Search</button>

    </form>

    <p id="books-count">Loading books...</p>

    <div id="books-container"></div>

    <div id="pagination-container"></div>

</div>

<script src="../ajax/reserve.js"></script>
<script src="../assets/js/catalogue-etudiant.js"></script>

<?php require_once('../includes/footer.php'); ?>
