<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /ProgWeb-Project/auth/login.php');
    exit;
}