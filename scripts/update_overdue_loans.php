
<?php

// This script must only run from the command line.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied.\n");
}

require __DIR__ . '/../includes/db.php';

try {
    $stmt = $pdo->prepare("
        UPDATE emprunts
        SET statut = 'en_retard'
        WHERE statut = 'en_cours'
          AND date_retour_prevue < CURDATE()
    ");

    $stmt->execute();

    echo $stmt->rowCount() . " overdue loan(s) updated.\n";

} catch (PDOException $e) {
    fwrite(STDERR, "Overdue loan update failed.\n");
    exit(1);
}
