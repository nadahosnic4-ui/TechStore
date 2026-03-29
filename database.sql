CREATE DATABASE techstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techstore;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    category VARCHAR(100),
    stock INT DEFAULT 10
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255),
    product_id INT,
    quantity INT DEFAULT 1
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    total DECIMAL(10,2),
    items JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products VALUES
(1,'iPhone 15 Pro Max',1299.99,'iphone.jpg','أحدث آيفون مع A17 Pro','Mobile',50),
(2,'MacBook Pro M3',2499.99,'macbook.jpg','16" M3 Max أداء فائق','Laptop',25),
(3,'iPad Pro M4',1099.99,'ipad.jpg','12.9" OLED ممتازة','Tablet',30),
(4,'AirPods Pro 2',249.99,'airpods.jpg','إلغاء ضوضاء نشط','Accessories',100),
(5,'Apple Watch Ultra 2',799.99,'watch.jpg','GPS ورياضية متينة','Wearables',40),
(6,'Mac Mini M2 Pro',1299.99,'macmini.jpg','حاسوب صغير قوي','Desktop',20);