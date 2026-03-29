<?php include 'config.php';
$page_title = 'TechStore';
include 'includes/header.php';
$stmt = $pdo->query('SELECT*FROM products LIMIT 6');
$products = $stmt->fetchAll(); ?>
<section class="hero d-flex align-items-center text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">أهلا بك في <span class="text-warning">TechStore</span></h1>
                <p class="lead mb-4">أفضل الأجهزة الإلكترونية بأحدث التقنيات</p>
                <a href="products.php" class="btn btn-warning btn-lg px-5">تسوق الآن <i class="fas fa-shopping-bag ms-2"></i></a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= IMAGE_PATH ?>iphone.jpg" alt="iPhone" class="img-fluid" style="max-height:400px">
            </div>
        </div>
    </div>
</section>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">✨ المنتجات المميزة</h2>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm card-hover border-0 overflow-hidden">
                        <img src="<?= IMAGE_PATH . ($product['image'] ?? 'default.jpg') ?>" class="card-img-top" alt="<?= $product['name'] ?>" style="height:220px;object-fit:cover">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold"><?= $product['name'] ?></h5>
                            <p class="text-muted small mb-3"><?= substr($product['description'], 0, 80) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="text-danger mb-0">€<?= number_format($product['price'], 2) ?></h4>
                                <span class="badge bg-success"><?= $product['stock'] ?> متوفر</span>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">تفاصيل</a>
                                <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn btn-warning">إضافة للسلة</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-primary btn-lg">عرض المزيد <i class="fas fa-arrow-left ms-2"></i></a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>