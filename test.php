<?php
// test.php - ضعيه في مجلد techstore
session_start();
echo "Session ID: " . session_id() . "<br>";

$host = 'localhost';
$dbname = 'techstore';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", 'root', '');
    echo "✅ Database متصلة بنجاح!<br>";

    // Test Products
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM products');
    $count = $stmt->fetch()['count'];
    echo "✅ Products: $count سجل<br>";

    // Test Cart Table
    $stmt = $pdo->query('SHOW TABLES LIKE "cart"');
    if ($stmt->rowCount()) {
        echo "✅ Cart Table موجودة<br>";
    } else {
        echo "❌ Cart Table مش موجودة - أنشئيها";
    }
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage();
}
