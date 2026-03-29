<?php
include 'config.php';

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'add':
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                addToCart($pdo, (int)$_GET['id']);
            }
            break;
        case 'remove':
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ? AND product_id = ?");
                $stmt->execute([session_id(), (int)$_GET['id']]);
            }
            break;
        case 'clear':
            clearCart($pdo);
            break;
    }
    header('Location: cart.php');
    exit;
}

$page_title = 'سلة المشتريات';
include 'includes/header.php';

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);
?>

<div class="container my-5">
    <h2 class="mb-4 d-flex align-items-center justify-content-between">
        <span>
            <i class="fas fa-shopping-cart text-warning me-3"></i>
            سلة المشتريات
        </span>
        <span class="badge bg-primary fs-5"><?= count($cartItems) ?> عنصر</span>
    </h2>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info text-center py-5 my-5">
            <i class="fas fa-shopping-cart fa-4x mb-4 text-muted opacity-75"></i>
            <h3 class="mb-4">سلة المشتريات فارغة</h3>
            <p class="lead mb-4 text-muted">ابدئي التسوق وأضيفي منتجاتك المفضلة</p>
            <a href="products.php" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-store me-2"></i>ابدأ التسوق
            </a>
        </div>
    <?php else: ?>
        <!-- Cart Table -->
        <div class="table-responsive mb-5">
            <table class="table table-hover align-middle shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th width="50%">المنتج</th>
                        <th width="15%" class="text-center">السعر</th>
                        <th width="15%" class="text-center">الكمية</th>
                        <th width="15%" class="text-center">المجموع</th>
                        <th width="5%" class="text-center">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $item['full_image'] ?>"
                                        class="rounded shadow-sm me-3"
                                        style="width:60px;height:60px;object-fit:cover"
                                        alt="<?= $item['name'] ?>">
                                    <div>
                                        <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['name']) ?></h6>
                                        <small class="text-muted badge"><?= htmlspecialchars($item['category']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <h6 class="fw-bold text-danger mb-0">€<?= number_format($item['price'], 2) ?></h6>
                            </td>
                            <td class="text-center">
                                <div class="input-group input-group-sm w-75 mx-auto">
                                    <button class="btn btn-outline-secondary qty-btn" data-id="<?= $item['product_id'] ?>" data-change="-1">-</button>
                                    <span class="form-control text-center fw-bold bg-white"><?= $item['quantity'] ?></span>
                                    <button class="btn btn-outline-secondary qty-btn" data-id="<?= $item['product_id'] ?>" data-change="1">+</button>
                                </div>
                            </td>
                            <td class="text-center fw-bold text-success fs-5">
                                €<?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </td>
                            <td class="text-center">
                                <a href="?action=remove&id=<?= $item['product_id'] ?>"
                                    class="btn btn-sm btn-danger shadow-sm"
                                    onclick="return confirm('حذف <?= htmlspecialchars($item['name']) ?>؟')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Order Summary -->
        <div class="row justify-content-end">
            <div class="col-lg-5 col-xl-4">
                <div class="card shadow-lg border-0 sticky-top" style="top:20px">
                    <div class="card-header bg-gradient text-white border-0 py-4">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-receipt me-2"></i>ملخص الطلب
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3 fs-5 fw-semibold">
                            <span>المجموع المؤقت:</span>
                            <span>€<?= number_format($cartTotal, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 fs-5 text-warning fw-semibold">
                            <span>الضريبة (15%):</span>
                            <span>+€<?= number_format($cartTotal * 0.15, 2) ?></span>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between align-items-center fs-3 fw-bold text-success mb-4">
                            <span>الإجمالي:</span>
                            <strong>€<?= number_format($cartTotal * 1.15, 2) ?></strong>
                        </div>
                        <div class="d-grid gap-3">
                            <a href="checkout.php" class="btn btn-success btn-lg shadow-lg">
                                <i class="fas fa-credit-card me-2"></i>
                                إتمام الشراء
                            </a>
                            <a href="products.php" class="btn btn-outline-primary shadow-sm">
                                <i class="fas fa-shopping-bag me-2"></i>
                                متابعة التسوق
                            </a>
                            <a href="?action=clear" class="btn btn-outline-danger"
                                onclick="return confirm('تفريغ السلة بالكامل؟')">
                                <i class="fas fa-trash-alt me-2"></i>
                                تفريغ السلة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const qtySpan = row.querySelector('.form-control');
                let qty = parseInt(qtySpan.textContent);
                const change = parseInt(this.dataset.change);
                qty = Math.max(1, qty + change);
                qtySpan.textContent = qty;

                const price = parseFloat(row.querySelector('.text-danger').textContent.replace('€', '').replace(',', ''));
                const subtotal = price * qty;
                row.querySelector('.text-success').textContent = '€' + subtotal.toFixed(2);
            });
        });
    });
</script>

<!-- React Integration -->
<script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<script type="text/babel">
    const ReactCartControl = ({ productId, initialQty, price, onQtyChange }) => {
  const [qty, setQty] = React.useState(initialQty);
  
  const handleQtyChange = (delta) => {
    const newQty = Math.max(1, qty + delta);
    setQty(newQty);
    onQtyChange(productId, newQty);
    
    // Update subtotal instantly
    const subtotalEl = document.querySelector(`[data-subtotal="${productId}"]`);
    if (subtotalEl) {
      subtotalEl.textContent = `€${(price * newQty).toFixed(2)}`;
    }
  };

  return (
    <div className="input-group input-group-sm w-75 mx-auto">
      <button className="btn btn-outline-secondary" onClick={() => handleQtyChange(-1)}>
        <i className="fas fa-minus"></i>
      </button>
      <input className="form-control text-center fw-bold bg-white" 
             value={qty} readOnly />
      <button className="btn btn-outline-secondary" onClick={() => handleQtyChange(1)}>
        <i className="fas fa-plus"></i>
      </button>
    </div>
  );
};

// Initialize React components
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.react-cart-row').forEach(row => {
    const productId = row.dataset.productId;
    const initialQty = parseInt(row.querySelector('.qty-initial').textContent);
    const price = parseFloat(row.querySelector('.price-hidden').textContent);
    
    const root = ReactDOM.createRoot(row);
    root.render(
      <ReactCartControl 
        productId={productId}
        initialQty={initialQty}
        price={price}
        onQtyChange={(id, qty) => console.log(`Updated ${id}: ${qty}`)}
      />
    );
  });
});
</script>
<?php include 'includes/footer.php'; ?>