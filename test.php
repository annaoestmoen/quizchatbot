<?php
require_once __DIR__ . '/config/config.php';

try {
    $stmt = $pdo->query("SELECT * FROM quiz_questions LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Database OK: ";
    print_r($row);
} catch (PDOException $e) {
    die("Feil i database: " . $e->getMessage());
}
