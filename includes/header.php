<?php
$docRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\'));
$appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
$baseHref = '/ProgWeb-Project/';
if ($docRoot !== '' && $appRoot !== '' && stripos($appRoot, $docRoot) === 0) {
    $relative = trim(substr($appRoot, strlen($docRoot)), '/');
    $baseHref = $relative === '' ? '/' : '/' . $relative . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo htmlspecialchars($baseHref, ENT_QUOTES, 'UTF-8'); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioUniv</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="assets/css/style.css">
  </head>

   <body>
    <nav class="navbar navbar-expand-lg navbar-custom" data-bs-theme="dark">
    <div class="container-fluid page-width">
    <a class="navbar-brand" href="index.php">BiblioUniv</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ms-auto me-lg-4 mb-2 mb-lg-0">
    <li class="nav-item">
    <a class="nav-link home" href="index.php">Home</a>
    </li>
    <li class="nav-item">
    <a class="nav-link catalog" href="catalogue.php">Catalogue</a>
    </li>
    <li class="nav-item">
    <a class="nav-link contact" href="contact.php">Contact</a>
    </li>
    </ul>
<a class="btn-login" href="auth/login.php">Log in</a>
<a href="auth/register.php" class="btn btn-warning ms-2">
    Register
</a>
    </div>
    </div>
    </nav>