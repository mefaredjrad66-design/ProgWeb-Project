<?php
include('includes/header.php');

$books = [
    ['title' => 'Database Systems',  'available' => true,  'color' => '#34567F','id' => 1, 'description' => 'This book provides a comprehensive introduction to database systems, covering both theoretical concepts and practical applications. It includes topics such as relational databases, SQL, normalization, and transaction management.'],
    ['title' => 'Operating Systems', 'available' => true,  'color' => '#4B5563','id' => 2, 'description' => 'An in-depth look at operating systems, covering process management, memory management, and file systems.'],
    ['title' => 'Web Development',   'available' => false, 'color' => '#1E3A5F','id' => 3, 'description' => 'A comprehensive guide to web development, including HTML, CSS, JavaScript, and modern frameworks.'],
    ['title' => 'Formal Languages',  'available' => true,  'color' => '#6B5B3E','id' => 4, 'description' => 'Exploration of formal languages and automata theory, essential for understanding compiler design.'],
    ['title' => 'Java Programming',  'available' => true,  'color' => '#34567F','id' => 5, 'description' => 'Comprehensive coverage of Java programming concepts, from basics to advanced features.'],
    ['title' => 'Computer Networks', 'available' => false, 'color' => '#4B5563','id' => 6, 'description' => 'An introduction to computer networks, covering protocols, architectures, and security.'],
];
?>

<main class="page-width">
    <div class="hero-section">
    <h1 id="hero-section-h3">Your university library, online</h1>
    <p>Search the catalogue and reserve books.</p>
    <form action="" method="get" class="search-form">
    <input type="text" name="search" placeholder="Title, author or ISBN" class="search-input">
    <button type="submit" class="btn-search">Search</button>
    </form>
    </div>

    <h2 class="section-title">Latest books</h2>
    <div class="books">
    <?php foreach ($books as $book): ?>
    <div class="book-card">
    <div class="book-cover" style="background-color: <?php echo $book['color']; ?>;">Book cover</div>
    <div class="book-body">
    <h3><?php echo htmlspecialchars($book['title']); ?></h3>
    <p>Author name</p>
    <?php if ($book['available']): ?>
    <p class="status available">● Available</p>
    <?php else: ?>
    <p class="status unavailable">● Unavailable</p>
    <?php endif; ?>
    <a href="livre.php?id=<?php echo $book['id']; ?>" class="btn-details">View details</a>
    </div>
    </div>
    <?php endforeach; ?>
    </div>
   </main>

<?php
include('includes/footer.php');
?>