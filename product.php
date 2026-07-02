<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: login.php?login_required=1');
    exit();
}

require_once 'db.php';

$conn = get_db_connection();
ensure_products_table($conn);
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-logo">
          <img src="img/WKU_Brand-2018-White.png" alt="WKU Logo" width="192.1" height="69.7">
        </a>
        <div class="navbar-links">
          <a href="product.php">Product</a>
          <input type="search" id="productSearch" placeholder="Search products..." aria-label="search">
          <a href="logout.php">Log Out</a>
        </div>
      </nav>

<main class="container">
    <header class="products-header">
        <div>
            <p class="eyebrow">Available now</p>
            <h1>Second-hand finds</h1>
            <p>Search and open any item to view contact and pickup details.</p>
        </div>
    </header>

    <section class="product-grid">
    <?php while ($product = mysqli_fetch_assoc($result)): ?>
    <div class="product">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <div class="description">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p class="price">RMB <?php echo number_format((float)$product['price'], 2); ?></p>
            <a class="button" href="product_detail.php?id=<?php echo (int)$product['id']; ?>">View details</a>
        </div>
    </div>
    <?php endwhile; ?>
    </section>
</main>

<script>
    const productSearch = document.getElementById('productSearch');
    const products = document.querySelectorAll('.product');

    productSearch.addEventListener('input', function () {
        const keyword = productSearch.value.trim().toLowerCase();

        products.forEach(function (product) {
            const text = product.innerText.toLowerCase();
            product.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
<?php mysqli_close($conn); ?>
