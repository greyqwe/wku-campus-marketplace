<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: login.php?login_required=1');
    exit();
}

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$conn = get_db_connection();
ensure_products_table($conn);

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('location: product.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($product['name']); ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-logo">
          <img src="img/WKU_Brand-2018-White.png" alt="WKU Logo" width="192.1" height="69.7">
        </a>
        <div class="navbar-links">
          <button type="button" class="nav-button" onclick="history.back()">Back</button>
          <a href="product.php">Product</a>
          <a href="logout.php">Log Out</a>
        </div>
      </nav>

<main class="detail-layout">
    <section class="detail-image">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </section>
    <section class="detail-info">
        <p class="eyebrow">Product detail</p>
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="detail-price">RMB <?php echo number_format((float)$product['price'], 2); ?></p>
        <div class="detail-list">
            <div class="detail-row">
                <span>Seller WeChat</span>
                <?php echo htmlspecialchars($product['seller_wechat']); ?>
            </div>
            <div class="detail-row">
                <span>Contact number</span>
                <?php echo htmlspecialchars($product['contact_number']); ?>
            </div>
            <div class="detail-row">
                <span>Pickup method</span>
                <?php echo htmlspecialchars($product['pickup_method']); ?>
            </div>
            <div class="detail-row">
                <span>Pickup location</span>
                <?php echo htmlspecialchars($product['pickup_location']); ?>
            </div>
        </div>
        <button type="button" onclick="history.back()">Back to results</button>
    </section>
</main>

</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
