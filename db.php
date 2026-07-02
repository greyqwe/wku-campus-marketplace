<?php
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

function db_config($key, $default) {
    $constant = 'DB_' . strtoupper($key);

    if (defined($constant)) {
        return constant($constant);
    }

    $env = getenv($constant);
    return $env !== false ? $env : $default;
}

function get_db_connection() {
    $conn = mysqli_connect(
        db_config('host', '127.0.0.1'),
        db_config('user', 'root'),
        db_config('password', ''),
        db_config('name', 'users'),
        (int) db_config('port', 3306)
    );

    if (!$conn) {
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");
    return $conn;
}

function ensure_products_table($conn) {
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS products (
        id INT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(100) NOT NULL,
        seller_wechat VARCHAR(100) NOT NULL,
        contact_number VARCHAR(50) NOT NULL,
        pickup_method VARCHAR(100) NOT NULL,
        pickup_location VARCHAR(100) NOT NULL
    )");

    $countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
    $row = mysqli_fetch_assoc($countResult);

    if ((int)$row['total'] > 0) {
        return;
    }

    $products = [
        [1, 'Coat hanger', 10.00, 'img/P1.jpg'],
        [2, 'Cake', 13.00, 'img/P2.jpg'],
        [3, 'Battery car', 800.00, 'img/P3.jpg'],
        [4, 'Cake', 30.00, 'img/P4.jpg'],
        [5, 'Strawberry Gift Box', 50.00, 'img/P5.jpg'],
        [6, 'Bag pendant', 10.00, 'img/P6.jpg'],
        [7, 'White Rabbit Milk Candy', 40.00, 'img/P7.jpg'],
        [8, 'Necklace', 20.00, 'img/P8.jpg'],
        [9, 'Cup', 30.00, 'img/P9.jpg'],
        [10, 'Milk dragon pendant', 10.00, 'img/P10.jpg'],
        [11, 'Pencil Case', 10.00, 'img/P11.jpg'],
        [12, 'Hairpin', 20.00, 'img/P12.jpg']
    ];

    $stmt = mysqli_prepare($conn, "INSERT INTO products
        (id, name, price, image, seller_wechat, contact_number, pickup_method, pickup_location)
        VALUES (?, ?, ?, ?, 'wx123456789', '13800138000', 'Self-pickup', 'Plum')");

    foreach ($products as $product) {
        mysqli_stmt_bind_param($stmt, "isds", $product[0], $product[1], $product[2], $product[3]);
        mysqli_stmt_execute($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>
