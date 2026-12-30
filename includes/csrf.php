
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prefer a valid, non-empty CSRF token.
$token = null;

if (
    isset($_SESSION['csrf_token']) &&
    is_string($_SESSION['csrf_token']) &&
    $_SESSION['csrf_token'] !== ''
) {
    $token = $_SESSION['csrf_token'];
} elseif (
    isset($_SESSION['csrf']) &&
    is_string($_SESSION['csrf']) &&
    $_SESSION['csrf'] !== ''
) {
    $token = $_SESSION['csrf'];
} else {
    $token = bin2hex(random_bytes(32));
}

// Keep both session keys synchronized.
$_SESSION['csrf'] = $token;
$_SESSION['csrf_token'] = $token;

function verifyCsrfToken($token)
{
    return isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && $_SESSION['csrf_token'] !== ''
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}
