<?php
require_once 'config/database.php';
if (!isLoggedIn()) redirect('login.php?redirect=checkout.php');
$db  = getDB();
$uid = (int)$_SESSION['user_id'];

// Get cart
$cartItems = $db->query("
    SELECT c.quantity, p.id, p.name_ar, p.name, p.price, p.stock, p.image
    FROM cart c JOIN products p ON c.product_id=p.id
    WHERE c.user_id=$uid
");
$items = [];
$total = 0;
while($row = $cartItems->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}
if (empty($items)) redirect('cart.php');

$shipping   = $total >= 500 ? 0 : 50;
$grandTotal = $total + $shipping;
$user       = getCurrentUser();
$pageTitle  = 'إتمام الطلب';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = clean($_POST['address'] ?? '');
    $phone   = clean($_POST['phone']   ?? '');
    $notes   = clean($_POST['notes']   ?? '');
    $payment = clean($_POST['payment'] ?? 'cash_on_delivery');

    if (!$address || !$phone) {
        $error = 'يرجى إدخال العنوان ورقم الهاتف';
    } else {
        $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, notes, payment_method) VALUES (?,?,?,?,?)");
        $stmt->bind_param('idsss', $uid, $grandTotal, $address, $notes, $payment);
        $stmt->execute();
        $orderId = $db->insert_id;

        foreach ($items as $item) {
            $stmt2 = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
            $stmt2->bind_param('iiid', $orderId, $item['id'], $item['quantity'], $item['price']);
            $stmt2->execute();
            $db->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['id']}");
        }

        $db->query("DELETE FROM cart WHERE user_id=$uid");
        redirect("orders.php?success=$orderId");
    }
}

include 'includes/header.php';
?>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="cart.php">السلة</a></li>
            <li class="breadcrumb-item active">إتمام الطلب</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <!-- Steps -->
    <div class="steps-track mb-5">
        <div class="step-item done">
            <div class="step-icon"><i class="fas fa-shopping-cart"></i></div>
            <div class="step-label">السلة</div>
        </div>
        <div class="step-item active">
            <div class="step-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="step-label">الشحن</div>
        </div>
        <div class="step-item">
            <div class="step-icon">3</div>
            <div class="step-label">الدفع</div>
        </div>
        <div class="step-item">
            <div class="step-icon">4</div>
            <div class="step-label">تأكيد</div>
        </div>
    </div>

    <?php if($error): ?><div class="alert alert-danger rounded-3"><?= $error ?></div><?php endif; ?>

    <form method="POST" id="checkoutForm">
        <div class="row g-4">
            <!-- Shipping Details -->
            <div class="col-lg-7">
                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-3"><i class="fas fa-map-marker-alt text-primary me-2"></i>عنوان الشحن</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الاسم الكامل</label>
                            <input type="text" class="form-control" value="<?= clean($user['name']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" placeholder="01000000000" value="<?= clean($user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">العنوان بالتفصيل <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3" placeholder="المحافظة، المدينة، الشارع، رقم المبنى..." required><?= clean($user['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">ملاحظات إضافية</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="أي تعليمات خاصة للتوصيل..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-4 p-4 shadow-sm">
                    <h5 class="fw-bold mb-4 border-bottom pb-3"><i class="fas fa-credit-card text-primary me-2"></i>طريقة الدفع</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="d-flex align-items-center gap-3 border rounded-3 p-3 cursor-pointer payment-opt <?= ($_POST['payment']??'cash_on_delivery')=='cash_on_delivery'?'border-primary bg-primary bg-opacity-10':'' ?>">
                                <input type="radio" name="payment" value="cash_on_delivery" class="form-check-input m-0" <?= ($_POST['payment']??'cash_on_delivery')=='cash_on_delivery'?'checked':'' ?>>
                                <i class="fas fa-money-bill-wave fs-4 text-success"></i>
                                <div>
                                    <div class="fw-bold">الدفع عند الاستلام</div>
                                    <small class="text-muted">ادفع نقداً عند استلام طلبك</small>
                                </div>
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="d-flex align-items-center gap-3 border rounded-3 p-3 cursor-pointer payment-opt">
                                <input type="radio" name="payment" value="credit_card" class="form-check-input m-0">
                                <i class="fab fa-cc-visa fs-4 text-primary"></i>
                                <div>
                                    <div class="fw-bold">بطاقة ائتمانية</div>
                                    <small class="text-muted">Visa / Mastercard - دفع آمن ومشفر</small>
                                </div>
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="d-flex align-items-center gap-3 border rounded-3 p-3 cursor-pointer payment-opt">
                                <input type="radio" name="payment" value="vodafone_cash" class="form-check-input m-0">
                                <i class="fas fa-mobile-alt fs-4 text-danger"></i>
                                <div>
                                    <div class="fw-bold">فودافون كاش</div>
                                    <small class="text-muted">ادفع عن طريق محفظة فودافون كاش</small>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="bg-white rounded-4 p-4 shadow-sm sticky-top" style="top:80px">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">ملخص طلبك</h5>
                    <?php foreach($items as $item): ?>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="position-relative">
                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center" style="width:55px;height:55px;font-size:1.5rem;color:#999">
                                <i class="fas fa-box"></i>
                            </div>
                            <span class="position-absolute top-0 start-0 badge rounded-pill bg-primary" style="font-size:10px;transform:translate(-30%,-30%)"><?= $item['quantity'] ?></span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold small"><?= clean($item['name_ar']?:$item['name']) ?></div>
                            <div class="text-muted small"><?= number_format($item['price'],2) ?> × <?= $item['quantity'] ?></div>
                        </div>
                        <div class="fw-bold text-primary"><?= number_format($item['subtotal'],2) ?></div>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">المجموع</span>
                        <span><?= number_format($total,2) ?> <?= CURRENCY ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">الشحن</span>
                        <span class="<?= $shipping==0?'text-success':'' ?>"><?= $shipping==0?'مجاني':number_format($shipping,2).' '.CURRENCY ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-black fs-5">الإجمالي</span>
                        <span class="fw-black fs-5 text-primary"><?= number_format($grandTotal,2) ?> <?= CURRENCY ?></span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
                        <i class="fas fa-check-circle me-2"></i>تأكيد الطلب
                    </button>
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>بيانات الطلب محمية ومشفرة</small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
