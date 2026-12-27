
<?php
require_once('includes/db.php');

$search = $_GET['q'] ?? '';

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$limit = 6;
$offset = ($page - 1) * $limit;

$countSql = "SELECT COUNT(*) FROM livres
              WHERE titre LIKE :search1
              OR auteur LIKE :search2
              OR isbn LIKE :search3";

$countStmt = $pdo->prepare($countSql);

$countStmt->execute([
    'search1' => "%$search%",
    'search2' => "%$search%",
    'search3' => "%$search%"
]);

$totalBooks = $countStmt->fetchColumn();

$totalPages = ceil($totalBooks / $limit);

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

$sql = "SELECT * FROM livres
        WHERE titre LIKE :search1
        OR auteur LIKE :search2
        OR isbn LIKE :search3
        ORDER BY date_ajout DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(':search1', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':search2', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':search3', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$books = $stmt->fetchAll();

include('includes/header.php');
?>

<main class="container">

    <h1 class="section-title">Catalogue</h1>

    <form action="" method="get" class="search-form">

        <input
            type="text"
            name="q"
            class="search-input"
            placeholder="Search by title, author or ISBN..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit" class="btn-search">
            Search
        </button>

    </form>

    <p class="books-count">
        Books Found: <?php echo $totalBooks; ?>
    </p>

    <div class="books">

        <?php if (empty($books)): ?>

            <p>No books found.</p>

        <?php else: ?>

            <?php foreach ($books as $book): ?>

                <div class="book-card">

                    <div class="book-cover">

                        <?php if (!empty($book['couverture'])): ?>

                            <img
                                src="assets/uploads/<?php echo htmlspecialchars($book['couverture']); ?>"
                                alt="<?php echo htmlspecialchars($book['titre']); ?>"
                            >

                        <?php else: ?>

                            <span>No Cover Available</span>

                        <?php endif; ?>

                    </div>

                    <div class="book-body">

                        <h3>
                            <?php echo htmlspecialchars($book['titre']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($book['auteur']); ?>
                        </p>

                        <p>
                            ISBN: <?php echo htmlspecialchars($book['isbn']); ?>
                        </p>

                        <?php if ($book['nb_disponibles'] > 0): ?>

                            <p class="status available">
                                Available
                            </p>

                        <?php else: ?>

                            <p class="status unavailable">
                                Unavailable
                            </p>

                        <?php endif; ?>

                        <a
                            href="livre.php?id=<?php echo $book['id']; ?>"
                            class="btn-details"
                        >
                            View Details
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <?php if ($totalPages > 1): ?>

        <div class="pagination">

            <?php if ($page > 1): ?>

                <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">
                    Previous
                </a>

            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <a
                    href="?q=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"
                    class="<?php echo ($i == $page) ? 'active' : ''; ?>"
                >
                    <?php echo $i; ?>
                </a>

            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>

                <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">
                    Next
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</main>

<?php
include('includes/footer.php');
?>
