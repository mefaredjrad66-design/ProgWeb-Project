<?php
include('includes/header.php');
?>

<main class="container">
<h1>Catalogue</h1>
<p>This is the catalogue page.</p>
<form action="" method="get" class="search-form d-flex gap-2">
    <input type="text" name="q"
       class="form-control flex-grow-1"
       placeholder="Search by title, author or ISBN...">

<button type="submit" class="btn btn-primary">
    Search
</button>
</form>
</main>

<?php
include('includes/footer.php');
?>