<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'إدارة المنتجات';
$db = getDB();

// Delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $db->query("DELETE FROM products WHERE id=$did");
    redirect('products.php?msg=deleted');
}

$search = clean($_GET['search'] ?? '');
$cat    = (int)($_GET['cat'] ?? 0);
$where  = $search ? "WHERE p.name LIKE '%$search%' OR p.name_ar LIKE '%$search%'" : 'WHERE 1=1';
if ($cat) $where .= " AND p.category_id=$cat";

$products = $db->query("
    SELECT p.*, c.name_ar as cat_name,
           COALESCE(AVG(r.rating),0) as avg_rating,
           COUNT(r.id) as review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id=c.id
    LEFT JOIN reviews r ON p.id=r.product_id
    $where
    GROUP BY p.id
    ORDER BY p.created_at DESC
");

$categories = $db->query("SELECT * FROM categories");
include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success rounded-3">
        <?= $_GET['msg']=='deleted'?'تم حذف المنتج':'تمت العملية بنجاح' ?>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">إدارة المنتجات <span class="badge bg-primary ms-2"><?= $products->num_rows ?></span></h5>
        <a href="add_product.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>إضافة منتج</a>
    </div>

    <!-- Filters -->
    <form class="row g-3 mb-4" method="GET">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="ابحث بالاسم..." value="<?= $search ?>">
        </div>
        <div class="col-md-4">
            <select name="cat" class="form-select">
                <option value="">كل التصنيفات</option>
                <?php $categories->data_seek(0); while($c=$categories->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>" <?= $cat==$c['id']?'selected':'' ?>><?= clean($c['name_ar']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100"><i class="fas fa-search me-1"></i>بحث</button>
        </div>
    </form>

    <div class="bg-white rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>المنتج</th><th>التصنيف</th><th>السعر</th><th>المخزون</th><th>التقييم</th><th>مميز</th><th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($p = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td>
                        <div class="fw-bold"><?= clean(mb_substr($p['name_ar']?:$p['name'],0,30)) ?></div>
                        <small class="text-muted"><?= clean($p['brand']) ?> | <?= clean($p['sku']) ?></small>
                    </td>
                    <td><?= clean($p['cat_name'] ?? '-') ?></td>
                    <td>
                        <span class="fw-bold text-primary"><?= number_format($p['price'],2) ?> <?= CURRENCY ?></span>
                        <?php if($p['old_price']): ?><br><small class="text-muted text-decoration-line-through"><?= number_format($p['old_price'],2) ?></small><?php endif; ?>
                    </td>
                    <td>
                        <span class="badge <?= $p['stock']>10?'bg-success':($p['stock']>0?'bg-warning text-dark':'bg-danger') ?>">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td><?= renderStars($p['avg_rating']) ?> <small>(<?= $p['review_count'] ?>)</small></td>
                    <td>
                        <?php if($p['is_featured']): ?><span class="badge bg-warning text-dark">مميز</span><?php endif; ?>
                        <?php if($p['is_new']): ?><span class="badge bg-success">جديد</span><?php endif; ?>
                        <?php if($p['is_sale']): ?><span class="badge bg-danger">خصم</span><?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="../product-detail.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info" target="_blank"><i class="fas fa-eye"></i></a>
                            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger confirm-delete"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
