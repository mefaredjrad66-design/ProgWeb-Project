<?php

header('Content-Type: application/json; charset=UTF-8');

require_once('../includes/db.php');
require_once('../includes/csrf.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access.'
    ]);
    exit;
}

$reservationId = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
$csrfToken = $_POST['csrf_token'] ?? '';

if (!$reservationId || $reservationId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid reservation ID.'
    ]);
    exit;
}

if (!verifyCsrfToken($csrfToken)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid security token. Please refresh the page.'
    ]);
    exit;
}

$sql = "UPDATE reservations
        SET statut = 'annulee'
        WHERE id = :reservation_id
        AND utilisateur_id = :user_id
        AND statut = 'en_attente'";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':reservation_id' => $reservationId,
    ':user_id' => $_SESSION['user_id']
]);

if ($stmt->rowCount() === 1) {
    echo json_encode([
        'success' => true,
        'message' => 'Reservation cancelled successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Reservation not found or cannot be cancelled.'
    ]);
}