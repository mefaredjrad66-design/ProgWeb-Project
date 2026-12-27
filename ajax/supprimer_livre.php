<?php
require __DIR__ . '/../includes/admin_check.php';
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';$stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
$stmt->execute([(int) ($_POST['id'] ?? 0)]);
echo json_encode(['ok' => $stmt->rowCount() > 0]);