<?php
// ============================================================
// Exercise 9 – Setup: Create Database & Tables
// Run this ONCE
// ============================================================

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL (no DB selected yet)
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create Database
    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS shopzone_db
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci
    ");

    // Select DB
    $pdo->exec("USE shopzone_db");

    // Create Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            category VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            brand VARCHAR(100),
            description TEXT,
            image_url VARCHAR(300) DEFAULT 'https://via.placeholder.com/200x150?text=Product',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    // OPTIONAL: Reset data (only for testing/demo)
    $pdo->exec("TRUNCATE TABLE products");

    // Insert Sample Data
    $stmt = $pdo->prepare("
        INSERT INTO products 
        (name, category, price, stock, brand, description, image_url)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $products = [
        ['Wireless Headphones','Electronics',2499,45,'SoundPro','Noise cancelling, 30hr battery','https://via.placeholder.com/200x150?text=Headphones'],
        ['USB-C Hub','Electronics',1299,82,'TechLink','7-in-1 hub','https://via.placeholder.com/200x150?text=USB+Hub'],
        ['Laptop Stand','Accessories',899,60,'ErgoDesk','Adjustable aluminium stand','https://via.placeholder.com/200x150?text=Stand'],
        ['Gaming Keyboard','Electronics',3299,28,'KeyMaster','RGB mechanical keyboard','https://via.placeholder.com/200x150?text=Keyboard'],
        ['Webcam','Electronics',2199,35,'StreamCam','4K webcam','https://via.placeholder.com/200x150?text=Webcam'],
        ['Bluetooth Speaker','Electronics',1799,50,'BoomBeat','Waterproof speaker','https://via.placeholder.com/200x150?text=Speaker'],
        ['Laptop Sleeve','Accessories',649,90,'CraftEdge','Leather sleeve','https://via.placeholder.com/200x150?text=Sleeve'],
        ['Desk Lamp','Home',999,40,'LumiDesk','LED lamp','https://via.placeholder.com/200x150?text=Lamp']
    ];

    foreach ($products as $p) {
        $stmt->execute($p);
    }

    // Success UI
    echo "
    <style>
        body{
            font-family:Verdana;
            background:#131921;
            color:#eee;
            display:flex;
            align-items:center;
            justify-content:center;
            height:100vh;
        }
        .box{
            background:#232f3e;
            padding:2rem;
            border-radius:8px;
            text-align:center;
        }
        a{color:#ff9900;text-decoration:none;}
    </style>

    <div class='box'>
        <h2 style='color:#4caf50;'>✅ Setup Complete</h2>
        <p>Database <b>shopzone_db</b> ready with sample data.</p>
        <a href='products_list.php'>→ Go to Products</a>
    </div>
    ";

} catch (PDOException $e) {
    echo "
    <div style='background:#7f1d1d;color:#fca5a5;padding:2rem;font-family:Verdana;'>
        <h2>❌ Setup Failed</h2>
        <p>{$e->getMessage()}</p>
    </div>
    ";
}
?>
