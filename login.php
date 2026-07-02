<?php
session_start();

if (isset($_SESSION['username'])) {
    header('location: product.php');
    exit();
}

$message = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'missing') {
        $message = 'Please enter both username and password.';
    } elseif ($_GET['error'] === 'invalid') {
        $message = 'Incorrect username or password.';
    } elseif ($_GET['error'] === 'database') {
        $message = 'Database connection failed. Please check MySQL.';
    }
} elseif (isset($_GET['login_required'])) {
    $message = 'Please log in before viewing products.';
} elseif (isset($_GET['registered'])) {
    $message = 'Registration successful. Please log in.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
        <a href="index.php" class="navbar-logo">
          <img src="img/WKU_Brand-2018-White.png" alt="WKU Logo" width="192.1" height="69.7">
        </a>
        <div class="navbar-links">
          <a href="index.php">Home</a>
          <a href="product.php">Product</a>
          <a href="register.php">Register</a>
        </div>
      </nav>
<main class="auth-page">
<form class="auth-card" action="login_process.php" method="POST">
    <h2>Login</h2>
    <?php if ($message !== ''): ?>
        <p class="form-message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <input type="submit" value="Login">
    <p class="form-link">No account? <a href="register.php">Register here</a>.</p>
</form>
</main>

</body>
</html>
