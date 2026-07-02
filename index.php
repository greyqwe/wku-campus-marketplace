<?php
session_start();
$loggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WKU Campus Marketplace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
      <nav class="navbar">
        <a href="index.php" class="navbar-logo">
          <img src="img/WKU_Brand-2018-White.png" alt="WKU Logo" width="192.1" height="69.7">
        </a>
        <div class="navbar-links">
          <?php if ($loggedIn): ?>
          <a href="product.php">Product</a>
          <a href="logout.php">Log Out</a>
          <?php else: ?>
          <a href="login.php">Log In</a>
          <a href="register.php">Register</a>
          <?php endif; ?>
        </div>
      </nav>

      <main class="page-shell hero">
        <section class="hero-content">
            <p class="eyebrow">Campus marketplace</p>
            <h1>WKU Campus Marketplace</h1>
            <p class="hero-copy">Find useful pre-owned items from students nearby, check seller contact details, and keep every deal inside a simple campus-focused platform.</p>
            <div class="hero-actions">
              <?php if ($loggedIn): ?>
              <a class="button" href="product.php">Browse products</a>
              <a class="button secondary" href="logout.php">Log out</a>
              <?php else: ?>
              <a class="button" href="login.php">Log in</a>
              <a class="button secondary" href="register.php">Create account</a>
              <?php endif; ?>
            </div>
        </section>
      </main>
</body>
</html>
