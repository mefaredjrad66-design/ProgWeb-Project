<?php
require_once('includes/db.php');
require_once('includes/book_cover.php');

$search = $_GET['q'] ?? '';
$category = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$availability = $_GET['availability'] ?? '';

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$limit = 9;
$offset = ($page - 1) * $limit;

$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = "(livres.titre LIKE :search1 OR livres.auteur LIKE :search2 OR livres.isbn LIKE :search3)";

    $params['search1'] = "%$search%";
    $params['search2'] = "%$search%";
    $params['search3'] = "%$search%";
}

if ($category > 0) {
    $conditions[] = "livres.categorie_id = :category";
    $params['category'] = $category;
}

if ($availability === 'available') {
    $conditions[] = "livres.nb_disponibles > 0";
} elseif ($availability === 'unavailable') {
    $conditions[] = "livres.nb_disponibles = 0";
}

$where = '';

if (!empty($conditions)) {
    $where = "WHERE " . implode(" AND ", $conditions);
}

$countSql = "SELECT COUNT(*) FROM livres $where";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalBooks = $countStmt->fetchColumn();

$totalPages = ceil($totalBooks / $limit);

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

$sql = "SELECT livres.*, categories.nom AS categorie
        FROM livres
        LEFT JOIN categories ON livres.categorie_id = categories.id
        $where
        ORDER BY livres.date_ajout DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(":$key", $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$books = $stmt->fetchAll();

$categoryStmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $categoryStmt->fetchAll();

include('includes/header.php');
?>

<main class="container">

    <h1 class="section-title">Catalogue</h1>

    <form action="catalogue.php" method="get" class="filter-form" id="catalogue-form">

        <input
            type="text"
            name="q"
            id="search-input"
            class="search-input"
            placeholder="Search by title, author or ISBN..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category" id="category-filter" class="form-select">

            <option value="0">All Categories</option>

            <?php foreach ($categories as $item): ?>

                <option
                    value="<?php echo $item['id']; ?>"
                    <?php echo ($category == $item['id']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($item['nom']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <select name="availability" id="availability-filter" class="form-select">

            <option value="">All Books</option>

            <option value="available" <?php echo ($availability === 'available') ? 'selected' : ''; ?>>
                Available
            </option>

            <option value="unavailable" <?php echo ($availability === 'unavailable') ? 'selected' : ''; ?>>
                Unavailable
            </option>

        </select>

        <button type="submit" class="btn-search">
            Search
        </button>

    </form>

    <p class="books-count" id="books-count">
        Books Found: <?php echo $totalBooks; ?>
    </p>

    <div class="books" id="books-container">

        <?php if (empty($books)): ?>

            <p>No books found.</p>

        <?php else: ?>

            <?php foreach ($books as $book): ?>

                <div class="book-card">

                    <div class="book-cover">

                        <?php
                        $coverUrl = getBookCoverUrl($book['couverture'] ?? '');
                        ?>

                        <?php if ($coverUrl !== ''): ?>
                            <img
                                src="<?php echo htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($book['titre']); ?>"
                            >
                        <?php else: ?>
                            <span>No Cover Available</span>
                        <?php endif; ?>

                    </div>

                    <div class="book-body">

                        <h3><?php echo htmlspecialchars($book['titre']); ?></h3>

                        <p><?php echo htmlspecialchars($book['auteur']); ?></p>

                        <p><strong>Category:</strong> <?php echo htmlspecialchars($book['categorie'] ?? 'Not specified'); ?></p>

                        <p>ISBN: <?php echo htmlspecialchars($book['isbn']); ?></p>

                        <?php if ($book['nb_disponibles'] > 0): ?>

                            <p class="status available">● Available</p>

                        <?php else: ?>

                            <p class="status unavailable">● Unavailable</p>

                        <?php endif; ?>

                        <a href="livre.php?id=<?php echo $book['id']; ?>" class="btn-details">
                            View Details
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <div id="pagination-container">

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php
                $queryParams = [
                    'q' => $search,
                    'category' => $category,
                    'availability' => $availability
                ];
                ?>

                <?php if ($page > 1): ?>

                    <?php
                    $queryParams['page'] = $page - 1;
                    $previousUrl = '?' . http_build_query($queryParams);
                    ?>

                    <a href="#" data-page="<?php echo $page - 1; ?>">
                        Previous
                    </a>

                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php
                    $queryParams['page'] = $i;
                    $pageUrl = '?' . http_build_query($queryParams);
                    ?>

                    <a
                        href="#"
                        data-page="<?php echo $i; ?>"
                        class="<?php echo ($i == $page) ? 'active' : ''; ?>"
                    >
                        <?php echo $i; ?>
                    </a>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>

                    <?php
                    $queryParams['page'] = $page + 1;
                    $nextUrl = '?' . http_build_query($queryParams);
                    ?>

                    <a href="#" data-page="<?php echo $page + 1; ?>">
                        Next
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</main>

<script src="assets/js/catalogue.js"></script>
<?php
include('includes/footer.php');
?>
