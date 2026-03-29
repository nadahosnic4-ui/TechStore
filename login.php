<?php
session_start();
include 'config.php';

$error = '';
$success = '';

if ($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور';
    } else {
        // Simple authentication (استبدلي بـ DB query)
        if ($email == 'admin@techstore.com' && $password == '123456') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_email'] = $email;
            $_SESSION['is_loggedin'] = true;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'بيانات الدخول غير صحيحة';
        }
    }
}

$page_title = 'تسجيل الدخول';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0 fw-bold">
                        <i class="fas fa-user-lock me-3"></i>
                        تسجيل الدخول
                    </h2>
                    <p class="mb-0 opacity-75 mt-2">مرحباً بك مرة أخرى!</p>
                </div>

                <div class="card-body p-5">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">البريد الإلكتروني</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="example@techstore.com"
                                    value="<?= $_POST['email'] ?? '' ?>"
                                    required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="••••••••"
                                    required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label" for="remember">
                                    تذكرني
                                </label>
                            </div>
                            <a href="#" class="text-primary fw-bold">نسيت كلمة المرور؟</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            دخول الحساب
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="mb-0 text-muted">
                            ليس لديك حساب؟
                            <a href="register.php" class="text-primary fw-bold">إنشاء حساب جديد</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>