<?php
include 'config.php';

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Fetch product
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

$page_title = $product['name'] . ' - TechStore';
include 'includes/header.php';

// Fetch similar products
$stmt = $pdo->prepare('SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4');
$stmt->execute([$product['category'] ?? '', $id]);
$similar = $stmt->fetchAll();
?>

<div class="container my-5">
    <div class="row g-5">
        <!-- Main Product Image -->
        <div class="col-lg-6">
            <div class="position-sticky" style="top: 100px;">
                <div class="card border-0 shadow-lg overflow-hidden">
                    <img src="<?= IMAGE_PATH . ($product['image'] ?? 'default.jpg') ?>"
                        class="card-img-top w-100"
                        alt="<?= $product['name'] ?>"
                        style="height: 500px; object-fit: cover;">
                </div>

                <!-- Image Gallery (Bonus) -->
                <?php if (isset($similar[0])): ?>
                    <div class="row g-2 mt-3">
                        <?php for ($i = 0; $i < min(4, count($similar)); $i++): ?>
                            <div class="col-3">
                                <img src="<?= IMAGE_PATH . $similar[$i]['image'] ?>"
                                    class="img-fluid rounded shadow-sm cursor-pointer"
                                    alt="<?= $similar[$i]['name'] ?>"
                                    style="height: 80px; object-fit: cover;"
                                    onclick="changeMainImage('<?= IMAGE_PATH . $similar[$i]['image'] ?>')">
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-5">
                    <!-- Category & Rating -->
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary me-3 fs-6"><?= $product['category'] ?? 'غير محدد' ?></span>
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= ($i <= 4) ? 'text-warning' : 'text-muted' ?> fs-6"></i>
                                <?php endfor; ?>
                            </div>
                            <small class="text-muted">(4.8) 127 تقييم</small>
                        </div>
                    </div>

                    <!-- Product Name -->
                    <h1 class="display-5 fw-bold mb-4 lh-1"><?= $product['name'] ?></h1>

                    <!-- Price -->
                    <div class="mb-4">
                        <h2 class="display-6 fw-bold text-danger mb-2">€<?= number_format($product['price'], 2) ?></h2>
                        <small class="text-success fw-bold">
                            <i class="fas fa-check-circle me-1"></i>
                            متوفر في المخزون (<?= $product['stock'] ?> قطعة)
                        </small>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">الوصف:</h6>
                        <p class="lead"><?= $product['description'] ?></p>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="row align-items-center mb-4 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold mb-2 d-block">الكمية:</label>
                            <div class="input-group w-75">
                                <button class="btn btn-outline-secondary" onclick="updateQty(-1)">-</button>
                                <input type="number" id="productQty" class="form-control text-center fw-bold" value="1" min="1" max="<?= $product['stock'] ?>">
                                <button class="btn btn-outline-secondary" onclick="updateQty(1)">+</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small">الشحن مجاني للطلبات فوق €500</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <a href="cart.php?action=add&id=<?= $product['id'] ?>"
                                class="btn btn-warning btn-lg w-100 mb-2 mb-md-0">
                                <i class="fas fa-cart-plus me-2"></i>
                                أضف للسلة
                            </a>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-outline-primary btn-lg w-100" onclick="addToWishlist(<?= $product['id'] ?>)">
                                <i class="fas fa-heart me-2"></i>
                                أضف للمفضلة
                            </button>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="row g-2 text-center text-sm-start">
                        <div class="col-6 col-sm">
                            <i class="fas fa-shipping-fast text-primary me-1"></i>
                            <small>شحن سريع</small>
                        </div>
                        <div class="col-6 col-sm">
                            <i class="fas fa-undo text-primary me-1"></i>
                            <small>إرجاع 30 يوم</small>
                        </div>
                        <div class="col-6 col-sm">
                            <i class="fas fa-shield-alt text-primary me-1"></i>
                            <small>ضمان 2 سنة</small>
                        </div>
                        <div class="col-6 col-sm">
                            <i class="fas fa-credit-card text-primary me-1"></i>
                            <small>دفع آمن</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Products -->
    <?php if (!empty($similar)): ?>
        <div class="mt-5">
            <h3 class="mb-5 text-center">
                <i class="fas fa-th-large text-primary me-3"></i>
                منتجات مشابهة
            </h3>
            <div class="row g-4">
                <?php foreach (array_slice($similar, 0, 4) as $sim): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 card-hover">
                            <img src="<?= IMAGE_PATH . $sim['image'] ?>" class="card-img-top" alt="<?= $sim['name'] ?>" style="height:200px;object-fit:cover">
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?= $sim['name'] ?></h6>
                                <div class="d-flex justify-content-between">
                                    <h6 class="text-danger mb-0">€<?= number_format($sim['price'], 2) ?></h6>
                                    <a href="product.php?id=<?= $sim['id'] ?>" class="btn btn-sm btn-outline-primary">عرض</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Product Page JavaScript
    function updateQty(change) {
        const qtyInput = document.getElementById('productQty');
        let newQty = parseInt(qtyInput.value) + change;
        const maxStock = parseInt(qtyInput.max);

        if (newQty < 1) newQty = 1;
        if (newQty > maxStock) newQty = maxStock;

        qtyInput.value = newQty;
    }

    function changeMainImage(imageSrc) {
        const mainImage = document.querySelector('.card-img-top');
        mainImage.src = imageSrc;
        mainImage.style.opacity = '0.7';
        setTimeout(() => mainImage.style.opacity = '1', 200);
    }

    function addToWishlist(productId) {
        // Simulate wishlist
        const btn = event.target.closest('button');
        btn.innerHTML = '<i class="fas fa-heart text-danger me-2"></i>تم الإضافة!';
        btn.classList.add('btn-success');
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-heart me-2"></i>أضف للمفضلة';
            btn.classList.remove('btn-success');
        }, 2000);
    }
</script>

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }
</style>

<?php include 'includes/footer.php'; ?>