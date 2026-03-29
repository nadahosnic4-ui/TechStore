<?php

// Database connection
$host = 'localhost';
$dbname = 'techstore';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("خطأ في الاتصال: " . $e->getMessage());
}

// مسار الصور - حسب مكانك ✅
define('IMAGE_PATH', 'assets/images/');

// ==================== CART FUNCTIONS ====================

function getCartCount($pdo)
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE session_id = ?");
    $stmt->execute([session_id()]);
    return $stmt->fetchColumn();
}

function getCartItems($pdo)
{
    $session_id = session_id();
    $stmt = $pdo->prepare("
        SELECT c.*, p.name, p.price, p.image, COALESCE(p.category, 'غير محدد') as category
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.session_id = ?
        ORDER BY c.id DESC
    ");
    $stmt->execute([$session_id]);

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as &$item) {
        // المسار الصحيح لعندك ✅
        $item['full_image'] = IMAGE_PATH . $item['image'];
    }

    return $items;
}

function getCartTotal($pdo)
{
    $session_id = session_id();
    $stmt = $pdo->prepare("
        SELECT SUM(c.quantity * p.price) as total 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.session_id = ?
    ");
    $stmt->execute([$session_id]);
    return $stmt->fetchColumn() ?: 0;
}

function addToCart($pdo, $product_id)
{
    $session_id = session_id();
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE session_id = ? AND product_id = ?");
    $stmt->execute([$session_id, $product_id]);

    if ($stmt->rowCount() > 0) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$session_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$session_id, $product_id]);
    }
}

function clearCart($pdo)
{
    $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->execute([session_id()]);
}
