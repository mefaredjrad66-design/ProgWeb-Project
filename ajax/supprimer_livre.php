<?php
require __DIR__ . '/../includes/admin_check.php';
require __DIR__ . '/../includes/csrf.php';
if (!filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'ID invalide.']);
    exit;
}
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';
try {
    $stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    echo json_encode(['ok' => $stmt->rowCount() > 0]);
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'message' => 'Ce livre a des réservations ou des emprunts.']);
}