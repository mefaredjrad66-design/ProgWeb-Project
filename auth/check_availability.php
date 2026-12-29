<?php

header('Content-Type: application/json; charset=UTF-8');

require_once('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$field = $_POST['field'] ?? '';
$value = trim($_POST['value'] ?? '');

if (!in_array($field, ['email', 'matricule'], true) || $value === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid data.'
    ]);
    exit;
}

if ($field === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => true,
        'available' => false,
        'message' => 'Invalid email address.'
    ]);
    exit;
}

$sql = "SELECT id FROM utilisateurs WHERE $field = :value LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':value' => $value]);

$exists = $stmt->fetch();

echo json_encode([
    'success' => true,
    'available' => !$exists,
    'message' => $exists ? 'Already in use.' : 'Available.'
]);