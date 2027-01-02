<?php

require_once('../includes/db.php');
require_once('../includes/book_cover.php');

header('Content-Type: application/json; charset=utf-8');

$isStudent = ($_GET['view'] ?? '') === 'student';

$search = trim($_GET['q'] ?? '');
$category = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$availability = $_GET['availability'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));

$limit = 9;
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
    $where = 'WHERE ' . implode(' AND ', $conditions);
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM livres $where");
$countStmt->execute($params);

$totalBooks = (int) $countStmt->fetchColumn();
$totalPages = (int) ceil($totalBooks / $limit);

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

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

$booksHtml = '';

if (empty($books)) {
    $booksHtml = '<p>No books found.</p>';
} else {

    foreach ($books as $book) {

        $id = (int) $book['id'];
        $title = htmlspecialchars($book['titre'], ENT_QUOTES, 'UTF-8');
        $author = htmlspecialchars($book['auteur'], ENT_QUOTES, 'UTF-8');
        $categoryName = htmlspecialchars($book['categorie'] ?? 'Not specified', ENT_QUOTES, 'UTF-8');
        $isbn = htmlspecialchars($book['isbn'] ?? '', ENT_QUOTES, 'UTF-8');

        $booksHtml .= '<div class="book-card">';
        $booksHtml .= '<div class="book-cover">';

        $coverUrl = getBookCoverUrl(
            $book['couverture'] ?? '',
            $isStudent ? '../' : ''
        );

        if ($coverUrl !== '') {
            $safeCoverUrl = htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8');
            $booksHtml .= '<img src="' . $safeCoverUrl . '" alt="' . $title . '">';
        } else {
            $booksHtml .= '<span>No Cover Available</span>';
        }

        $booksHtml .= '</div>';
        $booksHtml .= '<div class="book-body">';
        $booksHtml .= '<h3>' . $title . '</h3>';
        $booksHtml .= '<p>' . $author . '</p>';
        $booksHtml .= '<p><strong>Category:</strong> ' . $categoryName . '</p>';
        $booksHtml .= '<p>ISBN: ' . $isbn . '</p>';

        if ($book['nb_disponibles'] > 0) {
            $booksHtml .= '<p class="status available">● Available</p>';
        } else {
            $booksHtml .= '<p class="status unavailable">● Unavailable</p>';
        }

        if ($isStudent) {
            $booksHtml .= '<a href="../livre.php?id=' . $id . '" class="btn-details">View Details</a>';

            if ($book['nb_disponibles'] > 0) {
                $booksHtml .= '<button type="button" class="btn-search reserve-book" data-book-id="' . $id . '">Reserve</button>';
            }
        } else {
            $booksHtml .= '<a href="livre.php?id=' . $id . '" class="btn-details">View Details</a>';
        }

        $booksHtml .= '</div></div>';
    }
}

$paginationHtml = '';

if ($totalPages > 1) {

    $paginationHtml .= '<div class="pagination">';

    if ($page > 1) {
        $paginationHtml .= '<a href="#" data-page="' . ($page - 1) . '">Previous</a>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i === $page) ? 'active' : '';
        $paginationHtml .= '<a href="#" data-page="' . $i . '" class="' . $active . '">' . $i . '</a>';
    }

    if ($page < $totalPages) {
        $paginationHtml .= '<a href="#" data-page="' . ($page + 1) . '">Next</a>';
    }

    $paginationHtml .= '</div>';
}

echo json_encode([
    'success' => true,
    'booksHtml' => $booksHtml,
    'paginationHtml' => $paginationHtml,
    'totalBooks' => $totalBooks,
    'page' => $page
]);
