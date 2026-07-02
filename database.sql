CREATE DATABASE IF NOT EXISTS users CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE users;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    UserName VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(100) NOT NULL,
    seller_wechat VARCHAR(100) NOT NULL,
    contact_number VARCHAR(50) NOT NULL,
    pickup_method VARCHAR(100) NOT NULL,
    pickup_location VARCHAR(100) NOT NULL
);

INSERT INTO products
    (id, name, price, image, seller_wechat, contact_number, pickup_method, pickup_location)
VALUES
    (1, 'Coat hanger', 10.00, 'img/P1.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (2, 'Cake', 13.00, 'img/P2.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (3, 'Battery car', 800.00, 'img/P3.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (4, 'Cake', 30.00, 'img/P4.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (5, 'Strawberry Gift Box', 50.00, 'img/P5.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (6, 'Bag pendant', 10.00, 'img/P6.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (7, 'White Rabbit Milk Candy', 40.00, 'img/P7.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (8, 'Necklace', 20.00, 'img/P8.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (9, 'Cup', 30.00, 'img/P9.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (10, 'Milk dragon pendant', 10.00, 'img/P10.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (11, 'Pencil Case', 10.00, 'img/P11.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum'),
    (12, 'Hairpin', 20.00, 'img/P12.jpg', 'wx123456789', '13800138000', 'Self-pickup', 'Plum')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    price = VALUES(price),
    image = VALUES(image),
    seller_wechat = VALUES(seller_wechat),
    contact_number = VALUES(contact_number),
    pickup_method = VALUES(pickup_method),
    pickup_location = VALUES(pickup_location);

INSERT INTO users (UserName, Password)
VALUES ('test', '123456')
ON DUPLICATE KEY UPDATE UserName = UserName;
