<?php include 'config.php';
$page_title = 'الدفع';
include 'includes/header.php';
$items = getCartItems($pdo);
if (empty($items)) {
    header('Location:cart.php');
    exit;
}
$total = getCartTotal($pdo);
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $items_json = json_encode($items);
    $st = $pdo->prepare('INSERT INTO orders(customer_name,email,phone,address,total,items)VALUES(?,?,?,?,?,?)');
    $st->execute([$name, $email, $phone, $address, $total * 1.15, $items_json]);
    clearCart($pdo);
    $order_id = $pdo->lastInsertId(); ?><div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="alert alert-success text-center p-5"><i class="fas fa-check-circle fa-5x mb-4 text-success"></i>
                    <h2>تم الطلب بنجاح! 🎉</h2>
                    <p class="lead">رقم الطلب: <strong>#<?= $order_id ?></strong></p>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>التفاصيل:</h5>
                            <p><strong><?= $name ?></strong><br><?= $email ?> | <?= $phone ?><br><?= $address ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5>المبلغ: €<?= number_format($total * 1.15, 2) ?></h5>
                        </div>
                    </div><a href="index.php" class="btn btn-primary btn-lg mt-4">العودة للمتجر</a>
                </div>
            </div>
        </div>
    </div><?php exit;
        } ?><div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-credit-card"></i> إتمام الطلب</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">الاسم الكامل</label><input type="text" name="name" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label class="form-label">البريد الإلكتروني</label><input type="email" name="email" class="form-control" required></div>
                            <div class="col-12 mb-3"><label class="form-label">الهاتف</label><input type="tel" name="phone" class="form-control" required></div>
                            <div class="col-12 mb-3"><label class="form-label">عنوان التسليم</label><textarea name="address" class="form-control" rows="3" required></textarea></div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-4 fw-bold mb-4"><span>الإجمالي:</span><span>€<?= number_format($total * 1.15, 2) ?></span></div><button type="submit" class="btn btn-success btn-lg w-100"><i class="fas fa-lock me-2"></i>تأكيد الطلب و الدفع</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><?php include 'includes/footer.php'; ?>