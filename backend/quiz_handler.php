<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json; charset=utf-8');

// Hent spørsmål hvis ikke allerede i session
if (!isset($_SESSION['questions'])) {
    $stmt = $pdo->query("SELECT * FROM quiz_questions ORDER BY RAND()");
    $_SESSION['questions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $_SESSION['current'] = 0;
    $_SESSION['score'] = 0;
}

// Innsending av svar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $currentIndex = $_SESSION['current'] ?? 0;
    if (!isset($_SESSION['questions'][$currentIndex])) {
        echo json_encode(['error' => 'Ingen flere spørsmål.']);
        exit;
    }

    $currentQuestion = $_SESSION['questions'][$currentIndex];
    $answer = (int)$_POST['answer'];

    if ($answer === (int)$currentQuestion['correct_option']) {
        $_SESSION['score'] += 1;
        $feedback = "Riktig! 🎉";
    } else {
        $correct = (int)$currentQuestion['correct_option'];
        $feedback = "Feil 😢 Riktig svar: " . $currentQuestion['option'.$correct];
    }

    $_SESSION['current'] += 1;
    echo json_encode(['feedback' => $feedback, 'score' => $_SESSION['score']]);
    exit;
}

// Returner neste spørsmål
$currentIndex = $_SESSION['current'] ?? 0;
$total = count($_SESSION['questions']);

if ($currentIndex >= $total) {
    echo json_encode(['finished' => true, 'score' => $_SESSION['score'], 'total' => $total]);
    exit;
}

$q = $_SESSION['questions'][$currentIndex];
echo json_encode([
    'finished' => false,
    'id' => $q['id'],
    'question' => $q['question'],
    'options' => [
        1 => $q['option1'],
        2 => $q['option2'],
        3 => $q['option3'],
        4 => $q['option4'],
    ]
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

