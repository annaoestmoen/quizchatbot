<?php
// Database-konfig
define('DB_HOST', '127.0.0.1:3307');   // bruk 127.0.0.1 for å unngå socket-problemer
define('DB_PORT', '3307');
define('DB_NAME', 'quizdb');
define('DB_USER', 'quizuser');
define('DB_PASS', 'quiz123'); // tomt i XAMPP standard

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PDO-tilkobling
try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Databasefeil: " . $e->getMessage());
}