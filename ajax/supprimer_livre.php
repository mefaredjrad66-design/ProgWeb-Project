<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$token = $_POST['csrf'] ?? $_POST['csrf_token'] ?? '';

if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Invalid CSRF token.']);
    exit;
}

if (!filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Invalid ID.']);
    exit;
}

require __DIR__ . '/../includes/db.php';

try {
    $stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
    $stmt->execute([(int) $_POST['id']]);

    echo json_encode(['ok' => $stmt->rowCount() > 0]);
} catch (PDOException $e) {
    echo json_encode([
        'ok' => false,
        'message' => 'Cannot delete: this book has reservations or loans.'
    ]);
}
