<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'لوحة التحكم';
$db = getDB();

$stats = [
    'products' => $db->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'],
    'orders'   => $db->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'],
    'users'    => $db->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'],
    'revenue'  => $db->query("SELECT COALESCE(SUM(total_amount),0) as r FROM orders WHERE status != 'cancelled'")->fetch_assoc()['r'],
];

$recentOrders = $db->query("
    SELECT o.*, u.name as user_name FROM orders o
    JOIN users u ON o.user_id=u.id
    ORDER BY o.created_at DESC LIMIT 10
");

$topProducts = $db->query("
    SELECT p.name_ar, p.name, p.price, p.stock,
           SUM(oi.quantity) as sold,
           COALESCE(AVG(r.rating),0) as rating
    FROM products p
    LEFT JOIN order_items oi ON p.id=oi.product_id
    LEFT JOIN reviews r ON p.id=r.product_id
    GROUP BY p.id ORDER BY sold DESC LIMIT 5
");

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <h4 class="fw-bold mb-4"><i class="fas fa-tachometer-alt me-2 text-primary"></i>لوحة التحكم</h4>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card blue p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-black"><?= number_format($stats['products']) ?></div><div>المنتجات</div></div>
                    <i class="fas fa-box fs-2 opacity-50"></i>
                </div>
                <a href="products.php" class="text-white-50 text-decoration-none small mt-2 d-block">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card green p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-black"><?= number_format($stats['orders']) ?></div><div>الطلبات</div></div>
                    <i class="fas fa-shopping-bag fs-2 opacity-50"></i>
                </div>
                <a href="orders.php" class="text-white-50 text-decoration-none small mt-2 d-block">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card orange p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-black"><?= number_format($stats['users']) ?></div><div>المستخدمون</div></div>
                    <i class="fas fa-users fs-2 opacity-50"></i>
                </div>
                <a href="users.php" class="text-white-50 text-decoration-none small mt-2 d-block">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card red p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-black"><?= number_format($stats['revenue'], 0) ?></div><div>إجمالي المبيعات (<?= CURRENCY ?>)</div></div>
                    <i class="fas fa-dollar-sign fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="bg-white rounded-4 shadow-sm">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">آخر الطلبات</h6>
                    <a href="orders.php" class="btn btn-sm btn-outline-primary">عرض الكل</a>
                </div>
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th><th>العميل</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th><th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $statusClasses = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary','delivered'=>'bg-success','cancelled'=>'bg-danger'];
                            $statusAr = ['pending'=>'انتظار','processing'=>'تجهيز','shipped'=>'شحن','delivered'=>'تسليم','cancelled'=>'ملغي'];
                            while($order = $recentOrders->fetch_assoc()):
                            ?>
                            <tr>
                                <td><span class="fw-bold">#<?= $order['id'] ?></span></td>
                                <td><?= clean($order['user_name']) ?></td>
                                <td class="fw-bold text-primary"><?= number_format($order['total_amount'],2) ?> <?= CURRENCY ?></td>
                                <td><span class="badge <?= $statusClasses[$order['status']] ?>"><?= $statusAr[$order['status']] ?></span></td>
                                <td><small><?= date('d/m/Y', strtotime($order['created_at'])) ?></small></td>
                                <td>
                                    <a href="orders.php?view=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="bg-white rounded-4 shadow-sm">
                <div class="p-4 border-bottom">
                    <h6 class="fw-bold mb-0">أفضل المنتجات مبيعاً</h6>
                </div>
                <div class="p-4">
                    <?php while($p = $topProducts->fetch_assoc()): ?>
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-2 text-primary">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold small"><?= clean(mb_substr($p['name_ar']?:$p['name'],0,25)) ?>...</div>
                            <small class="text-muted"><?= number_format($p['price'],2) ?> <?= CURRENCY ?> | مباع: <?= (int)$p['sold'] ?></small>
                        </div>
                        <div><?= renderStars($p['rating']) ?></div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
