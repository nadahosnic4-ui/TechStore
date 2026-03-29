<?php
include 'config.php';
$page_title = 'جميع المنتجات - TechStore';
include 'includes/header.php';

$stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold mb-3">
                <i class="fas fa-boxes-stacked text-primary me-3"></i>
                جميع المنتجات
            </h1>
            <p class="lead text-muted mb-0">اكتشف مجموعتنا الكاملة من أحدث الأجهزة الإلكترونية</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0 shadow-none"
                            id="searchInput" placeholder="ابحث بالاسم...">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select class="form-select shadow-sm" id="categoryFilter">
                        <option value="">جميع الفئات</option>
                        <option value="Mobile">هواتف محمولة</option>
                        <option value="Laptop">لاب توب</option>
                        <option value="Tablet">تابلت</option>
                        <option value="Accessories">إكسسوارات</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex justify-content-lg-end">
                        <select class="form-select me-2 shadow-sm" id="sortSelect" style="width:auto">
                            <option value="">الافتراضي</option>
                            <option value="price-asc">السعر: أقل → أعلى</option>
                            <option value="price-desc">السعر: أعلى → أقل</option>
                            <option value="name">الاسم (أ-ي)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row g-4 mb-5" id="productsGrid">
        <?php foreach ($products as $product): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 product-card"
                data-name="<?= strtolower($product['name']) ?>"
                data-price="<?= $product['price'] ?>"
                data-category="<?= strtolower($product['category'] ?? '') ?>">

                <div class="card h-100 shadow-sm border-0 overflow-hidden card-hover position-relative">
                    <!-- Image -->
                    <div class="product-image-container">
                        <img src="<?= IMAGE_PATH . ($product['image'] ?? 'default.jpg') ?>"
                            class="card-img-top w-100"
                            alt="<?= $product['name'] ?>"
                            style="height: 250px; object-fit: cover; transition: transform 0.4s ease;">

                        <!-- Category Badge -->
                        <?php if (isset($product['category']) && $product['category']): ?>
                            <span class="category-badge position-absolute top-3 start-3">
                                <?= $product['category'] ?>
                            </span>
                        <?php endif; ?>

                        <!-- Quick Add to Cart -->
                        <a href="cart.php?action=add&id=<?= $product['id'] ?>"
                            class="quick-cart position-absolute bottom-3 end-3"
                            title="إضافة للسلة بسرعة">
                            <i class="fas fa-cart-plus text-white"></i>
                        </a>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 pt-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title fw-bold mb-2 flex-grow-1 lh-sm">
                                <?= htmlspecialchars($product['name']) ?>
                            </h6>
                            <div class="stock-badge ms-2">
                                <?php if ($product['stock'] > 10): ?>
                                    <span class="badge bg-success fs-6">متوفر</span>
                                <?php elseif ($product['stock'] > 0): ?>
                                    <span class="badge bg-warning fs-6"><?= $product['stock'] ?> باقي</span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">نفد</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="text-muted small mb-3"><?= htmlspecialchars(substr($product['description'], 0, 70)) ?>...</p>

                        <!-- Price -->
                        <div class="price-section mb-4">
                            <h4 class="text-danger fw-bold mb-2">€<?= number_format($product['price'], 2) ?></h4>
                        </div>

                        <!-- Buttons -->
                        <div class="btn-group-vertical w-100 g-2" role="group">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>عرض التفاصيل
                            </a>
                            <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn btn-warning">
                                <i class="fas fa-cart-plus me-1"></i>أضف للسلة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- No Results -->
    <div id="noResults" class="text-center py-5 d-none">
        <i class="fas fa-search fa-4x text-muted mb-4"></i>
        <h4 class="text-muted mb-3">لا توجد نتائج</h4>
        <p class="text-muted mb-4">جربي كلمات بحث مختلفة</p>
        <a href="products.php" class="btn btn-primary">إظهار الكل</a>
    </div>
</div>

<style>
    .category-badge {
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .quick-cart {
        background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        transition: all 0.3s ease;
    }

    .quick-cart:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.6);
        color: white !important;
    }

    .product-image-container:hover img {
        transform: scale(1.05);
    }

    .card-hover {
        transition: all 0.3s ease;
        border: none !important;
    }

    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Advanced Search & Filter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const sortSelect = document.getElementById('sortSelect');
        const grid = document.getElementById('productsGrid');
        const cards = grid.querySelectorAll('.product-card');
        const noResults = document.getElementById('noResults');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const categoryTerm = categoryFilter.value.toLowerCase();
            const sortValue = sortSelect.value;

            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.name;
                const category = card.dataset.category;
                const price = parseFloat(card.dataset.price);

                // Filters
                const matchesSearch = !searchTerm || name.includes(searchTerm);
                const matchesCategory = !categoryTerm || category.includes(categoryTerm);

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    visibleCount++;

                    // Sorting
                    if (sortValue === 'price-asc') card.style.order = price;
                    else if (sortValue === 'price-desc') card.style.order = -price;
                    else if (sortValue === 'name') card.style.order = name;
                    else card.style.order = 0;

                } else {
                    card.style.display = 'none';
                }
            });

            // Toggle no results
            noResults.classList.toggle('d-none', visibleCount > 0);
            grid.style.display = visibleCount > 0 ? 'flex' : 'none';
        }

        // Event Listeners
        searchInput.addEventListener('input', debounce(filterProducts, 300));
        categoryFilter.addEventListener('change', filterProducts);
        sortSelect.addEventListener('change', filterProducts);

        // Debounce function
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    });
</script>

<?php include 'includes/footer.php'; ?>