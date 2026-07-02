<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: register.php');
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');

if ($username === '' || $password === '' || $confirmPassword === '') {
    header('location: register.php?error=missing');
    exit();
}

if ($password !== $confirmPassword) {
    header('location: register.php?error=mismatch');
    exit();
}

$conn = get_db_connection();

if (!$conn) {
    header('location: register.php?error=database');
    exit();
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    UserName VARCHAR(100) NOT NULL,
    Password VARCHAR(255) NOT NULL
)");

$checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE UserName = ? LIMIT 1");
mysqli_stmt_bind_param($checkStmt, "s", $username);
mysqli_stmt_execute($checkStmt);
$checkResult = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($checkResult) > 0) {
    mysqli_stmt_close($checkStmt);
    mysqli_close($conn);
    header('location: register.php?error=exists');
    exit();
}

mysqli_stmt_close($checkStmt);

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insertStmt = mysqli_prepare($conn, "INSERT INTO users (UserName, Password) VALUES (?, ?)");
mysqli_stmt_bind_param($insertStmt, "ss", $username, $passwordHash);
mysqli_stmt_execute($insertStmt);

mysqli_stmt_close($insertStmt);
mysqli_close($conn);

header('location: login.php?registered=1');
exit();
?>
