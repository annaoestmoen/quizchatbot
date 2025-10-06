<?php
require_once __DIR__ . '/config/config.php';
unset($_SESSION['questions'], $_SESSION['current'], $_SESSION['score']);
header('Location: index.php');
exit;

