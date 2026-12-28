<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// نفس الرمز للاسمين: admin (csrf) و etudiant (csrf_token)
$token = $_SESSION['csrf_token'] ?? $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf'] = $token;
$_SESSION['csrf_token'] = $token;

function verifyCsrfToken($token)
{
    return is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !verifyCsrfToken($_POST['csrf'] ?? $_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit('Requête refusée.');
}