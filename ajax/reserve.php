<?php
header('Content-Type: application/json; charset=UTF-8');

require_once('../includes/db.php');
require_once('../includes/csrf.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sendResponse($success, $message)
{
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'etudiant'
) {
    sendResponse(false, 'Please log in as a student.');
}

$bookId = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
$userId = (int) $_SESSION['user_id'];
$csrfToken = $_POST['csrf_token'] ?? '';

if (!$bookId || $bookId <= 0) {
    sendResponse(false, 'Invalid book ID.');
}

if (!verifyCsrfToken($csrfToken)) {
    sendResponse(false, 'Security verification failed. Refresh the page.');
}

try {
    $pdo->beginTransaction();

    // Lock the active student row.
    $stmt = $pdo->prepare(
        "SELECT id
         FROM utilisateurs
         WHERE id = :user_id
         AND role = 'etudiant'
         AND actif = 1
         FOR UPDATE"
    );
    $stmt->execute([':user_id' => $userId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        $pdo->rollBack();
        sendResponse(false, 'Student account not found or inactive.');
    }

    // Lock the book row and check availability.
    $stmt = $pdo->prepare(
        "SELECT id, nb_disponibles
         FROM livres
         WHERE id = :id
         FOR UPDATE"
    );
    $stmt->execute([':id' => $bookId]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book || (int) $book['nb_disponibles'] <= 0) {
        $pdo->rollBack();
        sendResponse(false, 'This book is not available.');
    }

    // Prevent duplicate pending reservations for the same book.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM reservations
         WHERE utilisateur_id = :user_id
         AND livre_id = :book_id
         AND statut = 'en_attente'"
    );
    $stmt->execute([
        ':user_id' => $userId,
        ':book_id' => $bookId
    ]);

    if ((int) $stmt->fetchColumn() > 0) {
        $pdo->rollBack();
        sendResponse(false, 'You already have a pending reservation for this book.');
    }

    // Prevent reserving a book already currently borrowed by the student.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM emprunts
         WHERE utilisateur_id = :user_id
         AND livre_id = :book_id
         AND statut <> 'rendu'"
    );
    $stmt->execute([
        ':user_id' => $userId,
        ':book_id' => $bookId
    ]);

    if ((int) $stmt->fetchColumn() > 0) {
        $pdo->rollBack();
        sendResponse(false, 'You already have an active loan for this book.');
    }

    // Count pending reservations.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM reservations
         WHERE utilisateur_id = :user_id
         AND statut = 'en_attente'"
    );
    $stmt->execute([':user_id' => $userId]);
    $pendingReservations = (int) $stmt->fetchColumn();

    // Count active loans.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM emprunts
         WHERE utilisateur_id = :user_id
         AND statut IN ('en_cours', 'en_retard')"
    );
    $stmt->execute([':user_id' => $userId]);
    $activeLoans = (int) $stmt->fetchColumn();

    if ($pendingReservations + $activeLoans >= 3) {
        $pdo->rollBack();
        sendResponse(false, 'You have reached the limit of 3 active reservations and loans.');
    }

    // Prevent reservations when an overdue loan exists (status or past due date).
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM emprunts
         WHERE utilisateur_id = :user_id
         AND statut <> 'rendu'
         AND (statut = 'en_retard' OR date_retour_prevue < CURDATE())"
    );
    $stmt->execute([':user_id' => $userId]);

    if ((int) $stmt->fetchColumn() > 0) {
        $pdo->rollBack();
        sendResponse(false, 'You cannot reserve a book while you have an overdue loan.');
    }

    // Create the reservation.
    $stmt = $pdo->prepare(
        "INSERT INTO reservations
         (utilisateur_id, livre_id, date_reservation, statut)
         VALUES (:user_id, :book_id, CURDATE(), 'en_attente')"
    );
    $stmt->execute([
        ':user_id' => $userId,
        ':book_id' => $bookId
    ]);

    $pdo->commit();

    sendResponse(true, 'Reservation submitted successfully. Waiting for admin approval.');

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    sendResponse(false, 'Unable to complete the reservation. Please try again.');
}
