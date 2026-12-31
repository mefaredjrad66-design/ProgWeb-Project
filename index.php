
<?php
require_once('includes/db.php');
require_once('includes/book_cover.php');

$sql = "SELECT * FROM livres
        ORDER BY date_ajout DESC
        LIMIT 6";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$books = $stmt->fetchAll();

include('includes/header.php');
?>

<main class="page-width">

    <div class="hero-section">
        <h1 id="hero-section-h3">Your university library, online</h1>
        <p>Search the catalogue and reserve books.</p>

        <form action="catalogue.php" method="get" class="search-form">
            <input type="text" name="q" placeholder="Title, author or ISBN" class="search-input">
            <button type="submit" class="btn-search">Search</button>
        </form>
    </div>

    <section class="library-hours">
        <h2 class="section-title">Library Working Hours</h2>
        <p><strong>Working Days:</strong> Saturday - Thursday</p>
        <p><strong>Working Hours:</strong> 09:00 AM - 05:00 PM</p>
        <p><strong>Closed:</strong> Friday</p>
    </section>

    <h2 class="section-title">Latest books</h2>

    <div class="books">

        <?php if (empty($books)): ?>

            <p>No books available yet.</p>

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

                        <?php if ($book['nb_disponibles'] > 0): ?>

                            <p class="status available">● Available</p>

                        <?php else: ?>

                            <p class="status unavailable">● Unavailable</p>

                        <?php endif; ?>

                        <a href="livre.php?id=<?php echo $book['id']; ?>" class="btn-details">
                            View details
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <a href="catalogue.php" class="btn-details catalogue-link">
        View Full Catalogue
    </a>

</main>

<?php
include('includes/footer.php');
?>
