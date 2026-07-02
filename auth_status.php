<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

echo json_encode([
    'loggedIn' => isset($_SESSION['username']),
    'username' => $_SESSION['username'] ?? null
]);
?>
