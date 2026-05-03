<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'إدارة المستخدمين';
$db = getDB();

$users = $db->query("
    SELECT u.*,
           COUNT(DISTINCT o.id) as orders_count,
           COALESCE(SUM(o.total_amount),0) as total_spent
    FROM users u
    LEFT JOIN orders o ON u.id=o.user_id AND o.status != 'cancelled'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <h5 class="fw-bold mb-4">إدارة المستخدمين</h5>

    <div class="bg-white rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>المستخدم</th><th>الهاتف</th><th>الدور</th><th>الطلبات</th><th>إجمالي الإنفاق</th><th>تاريخ التسجيل</th></tr>
                </thead>
                <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:38px;height:38px">
                                <?= mb_substr($user['name'], 0, 1) ?>
                            </div>
                            <div>
                                <div class="fw-bold"><?= clean($user['name']) ?></div>
                                <small class="text-muted"><?= clean($user['email']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= clean($user['phone'] ?? '-') ?></td>
                    <td>
                        <span class="badge <?= $user['role']=='admin'?'bg-warning text-dark':'bg-light text-dark border' ?>">
                            <?= $user['role']=='admin'?'مدير':'مستخدم' ?>
                        </span>
                    </td>
                    <td><span class="fw-bold"><?= $user['orders_count'] ?></span></td>
                    <td class="fw-bold text-primary"><?= number_format($user['total_spent'],2) ?> <?= CURRENCY ?></td>
                    <td><small><?= date('d/m/Y', strtotime($user['created_at'])) ?></small></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
