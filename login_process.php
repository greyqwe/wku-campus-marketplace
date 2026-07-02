<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: login.php');
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('location: login.php?error=missing');
    exit();
}

$conn = get_db_connection();

if (!$conn) {
    header('location: login.php?error=database');
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, UserName, Password FROM users WHERE UserName = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    $storedPassword = $user['Password'];
    $passwordMatches = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

    if ($passwordMatches) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['UserName'];
        header('location: product.php');
        exit();
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header('location: login.php?error=invalid');
exit();
?>
