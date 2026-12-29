<?php
header('Content-Type: application/json; charset=UTF-8');

include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'available' => false,
        'message' => 'Méthode non autorisée.'
    ]);
    exit;
}

$field = $_POST['field'] ?? '';
$value = trim($_POST['value'] ?? '');

if ($value === '') {
    echo json_encode([
        'available' => false,
        'message' => 'Ce champ est obligatoire.'
    ]);
    exit;
}

if ($field === 'email') {

    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'available' => false,
            'message' => 'Adresse email invalide.'
        ]);
        exit;
    }

    $sql = "SELECT id FROM utilisateurs WHERE email = :value LIMIT 1";

} elseif ($field === 'matricule') {

    $sql = "SELECT id FROM utilisateurs WHERE matricule = :value LIMIT 1";

} else {
    echo json_encode([
        'available' => false,
        'message' => 'Champ invalide.'
    ]);
    exit;
}

$stmt = $pdo->prepare($sql);
$stmt->execute([':value' => $value]);

$exists = $stmt->fetch();

echo json_encode([
    'available' => !$exists,
    'message' => $exists
        ? 'Cette valeur est déjà utilisée.'
        : 'Disponible.'
]);