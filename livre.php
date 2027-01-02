<?php
require_once('includes/csrf.php');
require_once('includes/db.php');
require_once('includes/book_cover.php');

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

include('includes/header.php');
?>

<main class="container">

    <div class="book-details">

        <?php if ($id !== null && $id > 0): ?>

            <?php
            $sql = "SELECT livres.*, categories.nom AS categorie
                    FROM livres
                    LEFT JOIN categories ON livres.categorie_id = categories.id
                    WHERE livres.id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => $id
            ]);

            $book = $stmt->fetch();
            ?>

            <?php if ($book): ?>

                <h1><?php echo htmlspecialchars($book['titre']); ?></h1>

                <?php
                $coverUrl = getBookCoverUrl($book['couverture'] ?? '');
                ?>

                <div class="details-cover">
                    <?php if ($coverUrl !== ''): ?>
                        <img
                            src="<?php echo htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($book['titre']); ?>"
                        >
                    <?php else: ?>
                        <span>No Cover Available</span>
                    <?php endif; ?>
                </div>

                <table class="table book-info">

                    <tr>
                        <th>Author</th>
                        <td><?php echo htmlspecialchars($book['auteur'] ?? ''); ?></td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td><?php echo htmlspecialchars($book['isbn'] ?? ''); ?></td>
                    </tr>

                    <tr>
                        <th>Description</th>
                        <td>
                            <?php
                            echo !empty($book['resume'])
                                ? nl2br(htmlspecialchars($book['resume']))
                                : 'No description available.';
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Publisher</th>
                        <td><?php echo htmlspecialchars($book['editeur'] ?? ''); ?></td>
                    </tr>

                    <tr>
                        <th>Publication Year</th>
                        <td><?php echo htmlspecialchars($book['annee'] ?? ''); ?></td>
                    </tr>

                    <tr>
                        <th>Category</th>
                        <td><?php echo htmlspecialchars($book['categorie'] ?? 'Not specified'); ?></td>
                    </tr>

                    <tr>
                        <th>Total Copies</th>
                        <td><?php echo htmlspecialchars($book['nb_exemplaires']); ?></td>
                    </tr>

                    <tr>
                        <th>Available Copies</th>
                        <td><?php echo htmlspecialchars($book['nb_disponibles']); ?></td>
                    </tr>

                    <tr>
                        <th>Availability</th>
                        <td>
                            <?php if ($book['nb_disponibles'] > 0): ?>
                                <span class="status available">Available</span>
                            <?php else: ?>
                                <span class="status unavailable">Unavailable</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                </table>

                <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'etudiant' && (int) $book['nb_disponibles'] > 0): ?>
                    <input type="hidden" id="reserve-csrf-token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="button" class="btn-search mb-3" onclick="reserverLivre(<?php echo (int) $book['id']; ?>)">
                        Reserve this book
                    </button>
                    <script src="ajax/reserve.js"></script>
                <?php endif; ?>

            <?php else: ?>

                <p>Book not found.</p>

            <?php endif; ?>

        <?php else: ?>

            <p>No book ID provided.</p>

        <?php endif; ?>

        <a href="catalogue.php" class="btn-details">
            Back to Catalogue
        </a>

    </div>

</main>

<?php
include('includes/footer.php');
?>
