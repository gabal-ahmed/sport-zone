<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'إدارة التصنيفات';
$db = getDB();

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cat'])) {
    $name    = clean($_POST['name']    ?? '');
    $name_ar = clean($_POST['name_ar'] ?? '');
    $icon    = clean($_POST['icon']    ?? 'fas fa-box');
    if (!$name_ar) { $error = 'اسم التصنيف مطلوب'; }
    else {
        $db->query("INSERT INTO categories (name, name_ar, icon) VALUES ('$name','$name_ar','$icon')");
        $success = 'تم إضافة التصنيف';
    }
}

if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $db->query("DELETE FROM categories WHERE id=$did");
    redirect('categories.php');
}

$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id");

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <h5 class="fw-bold mb-4">إدارة التصنيفات</h5>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="bg-white rounded-4 p-4 shadow-sm">
                <h6 class="fw-bold border-bottom pb-3 mb-4">إضافة تصنيف جديد</h6>
                <?php if($error): ?><div class="alert alert-danger rounded-3"><?= $error ?></div><?php endif; ?>
                <?php if($success): ?><div class="alert alert-success rounded-3"><?= $success ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">الاسم (عربي) *</label>
                        <input type="text" name="name_ar" class="form-control" placeholder="كرة القدم" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">الاسم (إنجليزي)</label>
                        <input type="text" name="name" class="form-control" placeholder="Football">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">أيقونة Font Awesome</label>
                        <input type="text" name="icon" class="form-control" placeholder="fas fa-futbol">
                        <div class="form-text">مثال: fas fa-futbol, fas fa-dumbbell</div>
                    </div>
                    <button type="submit" name="add_cat" class="btn btn-primary w-100 fw-bold">
                        <i class="fas fa-plus me-2"></i>إضافة التصنيف
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="bg-white rounded-4 shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>الأيقونة</th><th>الاسم (عربي)</th><th>الاسم (إنجليزي)</th><th>المنتجات</th><th>حذف</th></tr>
                    </thead>
                    <tbody>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><i class="<?= clean($cat['icon']) ?> fs-4 text-primary"></i></td>
                        <td class="fw-bold"><?= clean($cat['name_ar']) ?></td>
                        <td><?= clean($cat['name']) ?></td>
                        <td><span class="badge bg-primary"><?= $cat['product_count'] ?></span></td>
                        <td>
                            <a href="categories.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger confirm-delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
