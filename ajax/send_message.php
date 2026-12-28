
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
    strlen($name) < 2 ||
    strlen($name) > 100 ||
    strlen($subject) < 3 ||
    strlen($subject) > 150 ||
    strlen($message) < 10 ||
    strlen($message) > 2000
) {
    echo json_encode([
        'success' => false,
        'message' => 'Some fields have invalid lengths.'
    ]);
    exit;
}

if (
    strlen($email) > 150 ||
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
            (nom, email, sujet, message, date_envoi, lu)
            VALUES
            (:nom, :email, :sujet, :message, NOW(), 0)";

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
