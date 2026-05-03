<?php
require_once 'config/database.php';
if (!isLoggedIn()) redirect('login.php');
$pageTitle = 'طلباتي';
$db  = getDB();
$uid = (int)$_SESSION['user_id'];

// Success after checkout?
$successOrderId = isset($_GET['success']) ? (int)$_GET['success'] : 0;

// Get orders
$orders = $db->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");

$statusLabels = [
    'pending'    => ['label'=>'قيد الانتظار',   'class'=>'bg-warning text-dark'],
    'processing' => ['label'=>'جاري التجهيز',   'class'=>'bg-info text-dark'],
    'shipped'    => ['label'=>'تم الشحن',        'class'=>'bg-primary'],
    'delivered'  => ['label'=>'تم التسليم',      'class'=>'bg-success'],
    'cancelled'  => ['label'=>'ملغي',            'class'=>'bg-danger'],
];

include 'includes/header.php';
?>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">طلباتي</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <?php if($successOrderId): ?>
    <div class="alert alert-success rounded-4 text-center py-4 mb-4">
        <i class="fas fa-check-circle fa-3x mb-3"></i>
        <h4 class="fw-bold">تم تقديم طلبك بنجاح!</h4>
        <p class="mb-1">رقم طلبك: <strong>#<?= $successOrderId ?></strong></p>
        <p class="mb-3">سيتم التواصل معك لتأكيد الطلب قريباً</p>
        <a href="products.php" class="btn btn-success px-5">متابعة التسوق</a>
    </div>
    <?php endif; ?>

    <h2 class="section-title">طلباتي</h2>

    <?php if($orders->num_rows == 0): ?>
    <div class="text-center py-5">
        <i class="fas fa-box-open text-muted" style="font-size:6rem;opacity:.2"></i>
        <h4 class="mt-4 text-muted">لا توجد طلبات</h4>
        <p class="text-muted">لم تقم بأي طلبات بعد</p>
        <a href="products.php" class="btn btn-primary btn-lg mt-2 px-5">ابدأ التسوق</a>
    </div>
    <?php else: ?>
    <?php while($order = $orders->fetch_assoc()):
        $statusInfo = $statusLabels[$order['status']] ?? ['label'=>$order['status'], 'class'=>'bg-secondary'];
        $orderItems = $db->query("
            SELECT oi.*, p.name_ar, p.name, p.image
            FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id
            WHERE oi.order_id={$order['id']}
        ");
    ?>
    <div class="bg-white rounded-4 shadow-sm mb-4 overflow-hidden">
        <!-- Order Header -->
        <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-bold fs-5">طلب #<?= $order['id'] ?></div>
                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge <?= $statusInfo['class'] ?> px-3 py-2 rounded-pill"><?= $statusInfo['label'] ?></span>
                <div class="fw-black text-primary"><?= number_format($order['total_amount'],2) ?> <?= CURRENCY ?></div>
            </div>
        </div>
        <!-- Order Items -->
        <div class="p-4">
            <div class="row g-2 mb-3">
                <?php while($item = $orderItems->fetch_assoc()): ?>
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3">
                        <div class="bg-white rounded-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;font-size:1.5rem;color:#ccc">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold small"><?= clean($item['name_ar']?:$item['name']) ?></div>
                            <div class="text-muted small"><?= $item['quantity'] ?> × <?= number_format($item['price'],2) ?> <?= CURRENCY ?></div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <!-- Delivery Steps -->
            <div class="steps-track my-3">
                <?php
                $steps = ['pending'=>0,'processing'=>1,'shipped'=>2,'delivered'=>3];
                $curStep = $steps[$order['status']] ?? 0;
                $stepDefs = [
                    ['icon'=>'fas fa-box', 'label'=>'تم الطلب'],
                    ['icon'=>'fas fa-cog', 'label'=>'جاري التجهيز'],
                    ['icon'=>'fas fa-truck', 'label'=>'في الطريق'],
                    ['icon'=>'fas fa-home', 'label'=>'تم التسليم'],
                ];
                foreach($stepDefs as $i=>$step):
                    $cls = $i < $curStep ? 'done' : ($i == $curStep ? 'active' : '');
                    if($order['status'] == 'cancelled') $cls = $i==0?'done':'';
                ?>
                <div class="step-item <?= $cls ?>">
                    <div class="step-icon"><i class="<?= $step['icon'] ?>"></i></div>
                    <div class="step-label"><?= $step['label'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="d-flex gap-2 mt-3 flex-wrap">
                <button class="btn btn-sm btn-outline-primary" onclick="this.closest('.bg-white').querySelector('.order-details').classList.toggle('d-none')">
                    <i class="fas fa-info-circle me-1"></i>تفاصيل الطلب
                </button>
                <?php if($order['status'] == 'pending'): ?>
                <a href="ajax/cancel_order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-danger confirm-delete">
                    <i class="fas fa-times me-1"></i>إلغاء الطلب
                </a>
                <?php endif; ?>
            </div>
            <!-- Collapsible Details -->
            <div class="order-details d-none mt-3 p-3 bg-light rounded-3">
                <div class="row g-2">
                    <div class="col-md-4"><strong>طريقة الدفع:</strong> <?= clean($order['payment_method']) ?></div>
                    <div class="col-md-8"><strong>عنوان الشحن:</strong> <?= clean($order['shipping_address']) ?></div>
                    <?php if($order['notes']): ?>
                    <div class="col-12"><strong>ملاحظات:</strong> <?= clean($order['notes']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
