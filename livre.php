<?php
require_once('includes/db.php');

$id = isset($_GET['id']) ? $_GET['id'] : null;

include('includes/header.php');
?>
<main class="container">
    <div class="book-details">

<?php if ($id !== null): ?>

    <?php
    $sql = "SELECT * FROM livres WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $id
    ]);

    $book = $stmt->fetch();
    if ($book) {
    ?>

<h1><?php echo htmlspecialchars($book['titre']); ?></h1>

<table class="table book-info">
    <tr>
        <th>Author</th>
        <td><?php echo htmlspecialchars($book['auteur']); ?></td>
    </tr>
    <tr>
        <th>ISBN</th>
        <td><?php echo htmlspecialchars($book['isbn']); ?></td>
    </tr>
    <tr>
        <th>Publisher</th>
        <td><?php echo htmlspecialchars($book['editeur']); ?></td>
    </tr>
    <tr>
        <th>Publication Year</th>
        <td><?php echo htmlspecialchars($book['annee']); ?></td>
    </tr>
    <tr>
        <th>Total Copies</th>
        <td><?php echo htmlspecialchars($book['nb_exemplaires']); ?></td>
    </tr>
    <tr>
        <th>Available Copies</th>
        <td><?php echo htmlspecialchars($book['nb_disponibles']); ?></td>
    </tr>
</table>
<a href="catalogue.php" class="btn-details">
    Back to Catalogue
</a>
<?php
} else {
    echo "<p>Book not found.</p>";
}
    ?>

<?php else: ?>

    <p>No book ID provided.</p>

<?php endif; ?>

    </div>
</main>

<?php
include('includes/footer.php');
?>