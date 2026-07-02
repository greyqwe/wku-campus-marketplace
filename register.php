<?php
session_start();

if (isset($_SESSION['username'])) {
    header('location: product.php');
    exit();
}

$message = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'missing') {
        $message = 'Please fill in all fields.';
    } elseif ($_GET['error'] === 'mismatch') {
        $message = 'Passwords do not match.';
    } elseif ($_GET['error'] === 'exists') {
        $message = 'This username is already registered.';
    } elseif ($_GET['error'] === 'database') {
        $message = 'Database connection failed. Please check MySQL.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
        <a href="index.php" class="navbar-logo">
          <img src="img/WKU_Brand-2018-White.png" alt="WKU Logo" width="192.1" height="69.7">
        </a>
        <div class="navbar-links">
          <a href="index.php">Home</a>
          <a href="login.php">Log In</a>
        </div>
      </nav>
<main class="auth-page">
<form class="auth-card" action="register_process.php" method="POST">
    <h2>Register</h2>
    <?php if ($message !== ''): ?>
        <p class="form-message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <label for="confirm_password">Confirm Password:</label>
    <input type="password" id="confirm_password" name="confirm_password" required>
    <br>
    <input type="submit" value="Register">
    <p class="form-link">Already have an account? <a href="login.php">Log in</a>.</p>
</form>
</main>
</body>
</html>
