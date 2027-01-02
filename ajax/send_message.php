<?php

header('Content-Type: application/json; charset=utf-8');

require_once('../includes/db.php');
require_once('../includes/csrf.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$csrfToken = $_POST['csrf_token'] ?? '';

if (!verifyCsrfToken($csrfToken)) {
    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid security token. Please refresh the page.'
    ]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $name === '' ||
    $email === '' ||
    $subject === '' ||
    $message === ''
) {
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in all fields.'
    ]);
    exit;
}

if (
    mb_strlen($name, 'UTF-8') < 2 ||
    mb_strlen($name, 'UTF-8') > 100 ||
    mb_strlen($subject, 'UTF-8') < 3 ||
    mb_strlen($subject, 'UTF-8') > 150 ||
    mb_strlen($message, 'UTF-8') < 10 ||
    mb_strlen($message, 'UTF-8') > 2000
) {
    echo json_encode([
        'success' => false,
        'message' => 'Some fields have invalid lengths.'
    ]);
    exit;
}

if (
    mb_strlen($email, 'UTF-8') > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);
    exit;
}

try {

   $sql = "INSERT INTO messages
        (nom, email, sujet, message)
        VALUES
        (:nom, :email, :sujet, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'nom' => $name,
        'email' => $email,
        'sujet' => $subject,
        'message' => $message
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Your message has been sent successfully.'
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to send your message. Please try again.'
    ]);

}
