<?php
require_once 'config/database.php';
if (!isLoggedIn()) redirect('login.php?redirect=cart.php');
$pageTitle = 'سلة التسوق';
$db  = getDB();
$uid = (int)$_SESSION['user_id'];

// Get cart items
$cartItems = $db->query("
    SELECT c.id as cart_id, c.quantity, p.id, p.name_ar, p.name, p.price, p.old_price, p.image, p.stock, p.brand, p.category_id
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $uid
");

$total    = 0;
$items    = [];
while ($row = $cartItems->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

$shipping = $total >= 500 ? 0 : 50;
$grandTotal = $total + $shipping;
$itemCount  = count($items);

include 'includes/header.php';
?>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">سلة التسوق</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <h2 class="section-title">سلة التسوق <span class="badge bg-primary ms-2"><?= $itemCount ?></span></h2>

    <?php if(empty($items)): ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart text-muted" style="font-size:6rem;opacity:.2"></i>
        <h4 class="mt-4 text-muted">سلتك فارغة!</h4>
        <p class="text-muted">لم تضف أي منتجات للسلة بعد</p>
        <a href="products.php" class="btn btn-primary btn-lg mt-2 px-5">تسوق الآن</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <?php
            $icons = ['1'=>'fa-futbol','2'=>'fa-basketball-ball','3'=>'fa-table-tennis','4'=>'fa-swimmer','5'=>'fa-running','6'=>'fa-dumbbell','7'=>'fa-bicycle','8'=>'fa-fist-raised'];
            foreach($items as $item):
            $catIcon = $icons[$item['category_id']] ?? 'fa-box';
            ?>
            <div class="bg-white rounded-4 p-4 mb-3 shadow-sm cart-item" id="cartItem<?= $item['cart_id'] ?>">
                <div class="row align-items-center g-3">
                    <div class="col-3 col-md-2">
                        <?php if($item['image'] && file_exists("assets/images/products/".$item['image'])): ?>
                        <img src="assets/images/products/<?= clean($item['image']) ?>" alt="" class="img-fluid rounded-3">
                        <?php else: ?>
                        <div class="rounded-3 bg-light d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;color:#ccc">
                            <i class="fas <?= $catIcon ?>"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-9 col-md-4">
                        <a href="product-detail.php?id=<?= $item['id'] ?>" class="fw-bold text-dark text-decoration-none"><?= clean($item['name_ar'] ?: $item['name']) ?></a>
                        <div class="text-muted small"><?= clean($item['brand']) ?></div>
                        <div class="text-primary fw-bold"><?= number_format($item['price'],2) ?> <?= CURRENCY ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center border rounded-3 overflow-hidden" style="width:fit-content">
                            <button class="btn btn-light px-3 py-2 qty-minus border-0" data-auto="1">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control border-0 text-center qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" data-cart-id="<?= $item['cart_id'] ?>">
                            <button class="btn btn-light px-3 py-2 qty-plus border-0" data-auto="1">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 text-center">
                        <div class="fw-black text-primary fs-5"><?= number_format($item['subtotal'],2) ?></div>
                        <small class="text-muted"><?= CURRENCY ?></small>
                    </div>
                    <div class="col-2 col-md-1 text-center">
                        <a href="ajax/remove_from_cart.php?cart_id=<?= $item['cart_id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle confirm-delete" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between mt-3">
                <a href="products.php" class="btn btn-outline-primary"><i class="fas fa-arrow-right me-2"></i>متابعة التسوق</a>
                <a href="ajax/clear_cart.php" class="btn btn-outline-danger confirm-delete"><i class="fas fa-trash me-2"></i>إفراغ السلة</a>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="bg-white rounded-4 p-4 shadow-sm sticky-top" style="top:80px">
                <h5 class="fw-bold border-bottom pb-3 mb-3">ملخص الطلب</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">المجموع الجزئي</span>
                    <span class="fw-bold"><?= number_format($total,2) ?> <?= CURRENCY ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">الشحن</span>
                    <span class="fw-bold <?= $shipping==0?'text-success':'' ?>">
                        <?= $shipping==0 ? '<i class="fas fa-gift me-1"></i>مجاني' : number_format($shipping,2).' '.CURRENCY ?>
                    </span>
                </div>
                <?php if($shipping > 0): ?>
                <div class="alert alert-info py-2 small mb-3">
                    <i class="fas fa-info-circle me-1"></i>أضف <?= number_format(500-$total,2) ?> <?= CURRENCY ?> للحصول على شحن مجاني!
                </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-black fs-5">الإجمالي</span>
                    <span class="fw-black fs-5 text-primary"><?= number_format($grandTotal,2) ?> <?= CURRENCY ?></span>
                </div>

                <!-- Coupon -->
                <div class="mb-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="كود الخصم">
                        <button class="btn btn-outline-primary">تطبيق</button>
                    </div>
                </div>

                <a href="checkout.php" class="btn btn-primary w-100 btn-lg fw-bold">
                    <i class="fas fa-lock me-2"></i>إتمام الشراء
                </a>
                <div class="text-center mt-3">
                    <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>دفع آمن ومشفر 100%</small>
                </div>
                <div class="d-flex justify-content-center gap-3 mt-2 text-muted fs-5">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
