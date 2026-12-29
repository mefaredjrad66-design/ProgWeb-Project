<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = $_SESSION['csrf_token']
    ?? $_SESSION['csrf']
    ?? bin2hex(random_bytes(32));

$_SESSION['csrf'] = $token;
$_SESSION['csrf_token'] = $token;

function verifyCsrfToken($token)
{
    return isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf']
        ?? $_POST['csrf_token']
        ?? '';

    if (!verifyCsrfToken($submittedToken)) {
        http_response_code(403);
        exit('Request rejected. Invalid CSRF token.');
    }
}
