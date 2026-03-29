<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'TechStore' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 70vh;
        }

        .card-hover {
            transition: all .3s;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .15) !important;
        }

        @media (max-width: 768px) {
            .hero {
                height: 50vh;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-lg">
        <div class="container">

            <a class="navbar-brand fw-bold fs-3" href="index.php">
                <i class="fas fa-store text-warning me-2"></i>Tech<span class="text-warning">Store</span>
            </a>
            <?php if (isset($_SESSION['is_loggedin'])): ?>
                <span class="navbar-text me-3">
                    مرحباً <?= $_SESSION['user_email'] ?>
                </span>
                <a href="dashboard.php" class="btn btn-outline-light me-2">لوحة التحكم</a>
                <a href="logout.php" class="btn btn-danger">خروج</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">دخول</a>
                <a href="register.php" class="btn btn-primary">إنشاء حساب</a>
            <?php endif; ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">المنتجات</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">تواصل</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
                </ul>
                <a href="cart.php" class="btn btn-warning position-relative">
                    <i class="fas fa-shopping-cart"></i> السلة
                    <?php $cartCount = getCartCount($pdo); ?>
                    <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cartCount ?>
                            <span class="visually-hidden">عناصر في السلة</span>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>