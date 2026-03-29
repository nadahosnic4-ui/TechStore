<?php
session_start();
if (!isset($_SESSION['is_loggedin'])) {
    header('Location: login.php');
    exit;
}

// لا تكتبي أي حاجة قبل الـ PHP هنا!

$page_title = 'لوحة التحكم';
include 'config.php';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex align-items-center mb-5">
        <i class="fas fa-tachometer-alt fa-3x text-primary me-4"></i>
        <div>
            <h1 class="mb-1">مرحباً <?= htmlspecialchars($_SESSION['user_email']) ?></h1>
            <p class="text-muted mb-0">لوحة التحكم الخاصة بك</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-3 col-md-6">
            <a href="cart.php" class="text-decoration-none">
                <div class="card border-0 shadow h-100 text-center p-4 hover-lift">
                    <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">سلة المشتريات</h3>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6">
            <a href="products.php" class="text-decoration-none">
                <div class="card border-0 shadow h-100 text-center p-4 hover-lift">
                    <i class="fas fa-store fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold">المنتجات</h3>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow h-100 text-center p-4 hover-lift">
                <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                <h3 class="fw-bold">الإحصائيات</h3>
                <p class="text-muted">قريباً...</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <a href="logout.php" class="text-decoration-none">
                <div class="card border-0 shadow h-100 text-center p-4 hover-lift">
                    <i class="fas fa-sign-out-alt fa-3x text-danger mb-3"></i>
                    <h3 class="fw-bold">تسجيل الخروج</h3>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: all 0.3s;
    }
</style>

<?php include 'includes/footer.php'; ?>