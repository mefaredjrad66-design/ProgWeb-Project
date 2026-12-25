
<?php
include('includes/header.php');
?>

<?php
$books = [
    ['title' => 'Database Systems',  'author' => 'John Doe',  'id' => 1, 'description' => 'This book provides a comprehensive introduction to database systems, covering both theoretical concepts and practical applications. It includes topics such as relational databases, SQL, normalization, and transaction management.'],
    ['title' => 'Operating Systems', 'author' => 'Jane Smith',  'id' => 2, 'description' => 'An in-depth look at operating systems, covering process management, memory management, and file systems.'],
    ['title' => 'Web Development',   'author' => 'Bob Johnson', 'id' => 3, 'description' => 'A guide to modern web development practices, including HTML, CSS, and JavaScript.'],
    ['title' => 'Formal Languages',  'author' => 'Alice Williams',  'id' => 4, 'description' => 'Exploration of formal languages and automata theory, essential for understanding compiler design.'],
    ['title' => 'Java Programming',  'author' => 'Charlie Brown',  'id' => 5, 'description' => 'Comprehensive coverage of Java programming concepts, from basics to advanced features.'],
    ['title' => 'Computer Networks', 'author' => 'David Davis', 'id' => 6, 'description' => 'An introduction to computer networks, covering protocols, architectures, and security.'],
];
$bookFound = false;
$id = isset($_GET['id']) ? $_GET['id'] : null;
if ($id!==null) {
foreach ($books as $book) {
    if ($book['id'] == $id) {
        $bookFound=true;
        echo "<h1>" . htmlspecialchars($book['title']) . "</h1>";
        echo "<p><strong>Author:</strong> " . htmlspecialchars($book['author']) . "</p>";
        echo "<p><strong>Description:</strong> " . htmlspecialchars($book['description']) . "</p>";
        break;
    }
} if($bookFound==false){
echo "<p>Book not found.</p>";
    }

}else {
    echo "No book ID provided.";
}
?>

<?php
include('includes/footer.php');
?>