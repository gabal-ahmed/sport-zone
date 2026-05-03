<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'إدارة الطلبات';
$db = getDB();

// Update status
if (isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = clean($_POST['status']);
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (in_array($status, $allowed)) {
        $db->query("UPDATE orders SET status='$status' WHERE id=$oid");
    }
}

$status_filter = clean($_GET['status'] ?? '');
$where = $status_filter ? "WHERE o.status='$status_filter'" : '';
$orders = $db->query("
    SELECT o.*, u.name as user_name, u.email, u.phone as user_phone
    FROM orders o JOIN users u ON o.user_id=u.id
    $where ORDER BY o.created_at DESC
");

$statusOptions = ['pending'=>'انتظار','processing'=>'تجهيز','shipped'=>'شحن','delivered'=>'تسليم','cancelled'=>'ملغي'];
$statusClasses = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary','delivered'=>'bg-success','cancelled'=>'bg-danger'];

// View single order
$viewOrder = null;
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $viewOrder = $db->query("SELECT o.*, u.name as user_name, u.email, u.phone as user_phone FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=$vid")->fetch_assoc();
    $viewItems = $db->query("SELECT oi.*, p.name_ar, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE oi.order_id=$vid");
}

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <h5 class="fw-bold mb-4">إدارة الطلبات</h5>

    <!-- Filter Tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="orders.php" class="btn btn-sm <?= !$status_filter?'btn-primary':'btn-outline-secondary' ?>">الكل</a>
        <?php foreach($statusOptions as $k=>$v): ?>
        <a href="orders.php?status=<?= $k ?>" class="btn btn-sm <?= $status_filter==$k?$statusClasses[$k]:'btn-outline-secondary' ?>"><?= $v ?></a>
        <?php endforeach; ?>
    </div>

    <?php if($viewOrder): ?>
    <!-- Single Order View -->
    <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold mb-0">تفاصيل طلب #<?= $viewOrder['id'] ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <form method="POST" class="d-flex gap-2 align-items-center">
                    <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
                    <select name="status" class="form-select form-select-sm w-auto">
                        <?php foreach($statusOptions as $k=>$v): ?>
                        <option value="<?= $k ?>" <?= $viewOrder['status']==$k?'selected':'' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button name="update_status" class="btn btn-sm btn-primary">تحديث</button>
                </form>
                <a href="orders.php" class="btn btn-sm btn-outline-secondary">عودة</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">بيانات العميل</h6>
                <p><strong>الاسم:</strong> <?= clean($viewOrder['user_name']) ?></p>
                <p><strong>البريد:</strong> <?= clean($viewOrder['email']) ?></p>
                <p><strong>الهاتف:</strong> <?= clean($viewOrder['user_phone']) ?></p>
                <p><strong>العنوان:</strong> <?= clean($viewOrder['shipping_address']) ?></p>
                <?php if($viewOrder['notes']): ?><p><strong>ملاحظات:</strong> <?= clean($viewOrder['notes']) ?></p><?php endif; ?>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">تفاصيل الطلب</h6>
                <p><strong>التاريخ:</strong> <?= date('d/m/Y H:i', strtotime($viewOrder['created_at'])) ?></p>
                <p><strong>الدفع:</strong> <?= clean($viewOrder['payment_method']) ?></p>
                <p><strong>الحالة:</strong> <span class="badge <?= $statusClasses[$viewOrder['status']] ?>"><?= $statusOptions[$viewOrder['status']] ?></span></p>
                <p class="fw-black fs-5 text-primary"><strong>الإجمالي:</strong> <?= number_format($viewOrder['total_amount'],2) ?> <?= CURRENCY ?></p>
            </div>
            <div class="col-12">
                <h6 class="fw-bold mb-3">المنتجات</h6>
                <table class="table table-bordered align-middle">
                    <thead class="table-light"><tr><th>المنتج</th><th>الكمية</th><th>السعر</th><th>المجموع</th></tr></thead>
                    <tbody>
                    <?php while($item = $viewItems->fetch_assoc()): ?>
                    <tr>
                        <td><?= clean($item['name_ar']?:$item['name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'],2) ?> <?= CURRENCY ?></td>
                        <td><?= number_format($item['price']*$item['quantity'],2) ?> <?= CURRENCY ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Orders Table -->
    <div class="bg-white rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>العميل</th><th>المبلغ</th><th>الدفع</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr>
                </thead>
                <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $order['id'] ?></strong></td>
                    <td>
                        <div class="fw-bold"><?= clean($order['user_name']) ?></div>
                        <small class="text-muted"><?= clean($order['email']) ?></small>
                    </td>
                    <td class="fw-bold text-primary"><?= number_format($order['total_amount'],2) ?> <?= CURRENCY ?></td>
                    <td><small><?= clean($order['payment_method']) ?></small></td>
                    <td><span class="badge <?= $statusClasses[$order['status']] ?>"><?= $statusOptions[$order['status']] ?></span></td>
                    <td><small><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small></td>
                    <td>
                        <a href="orders.php?view=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i>عرض</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
