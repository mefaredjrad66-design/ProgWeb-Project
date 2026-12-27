<?php
header('Content-Type: application/json');
$pdo = new PDO('mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4', 'root', '');
$stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
$stmt->execute([(int) ($_POST['id'] ?? 0)]);
echo json_encode(['ok' => $stmt->rowCount() > 0]);