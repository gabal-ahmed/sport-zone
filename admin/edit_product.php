<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'تعديل منتج';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('products.php');

$product = $db->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if (!$product) redirect('products.php');

$categories = $db->query("SELECT * FROM categories");
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($_POST['name']    ?? '');
    $name_ar = clean($_POST['name_ar'] ?? '');
    $desc    = clean($_POST['description'] ?? '');
    $price   = (float)($_POST['price'] ?? 0);
    $old_price = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : null;
    $stock   = (int)($_POST['stock']   ?? 0);
    $brand   = clean($_POST['brand']   ?? '');
    $sku     = clean($_POST['sku']     ?? '');
    $cat_id  = (int)($_POST['category_id'] ?? 0);
    $featured= isset($_POST['is_featured']) ? 1 : 0;
    $is_new  = isset($_POST['is_new'])  ? 1 : 0;
    $is_sale = isset($_POST['is_sale']) ? 1 : 0;

    if (!$name_ar || !$price) {
        $error = 'يرجى ملء الحقول المطلوبة';
    } else {
        $img = $product['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $img = 'prod_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/products/$img");
        }

        $op = $old_price !== null ? $old_price : 'NULL';
        $db->query("UPDATE products SET
            category_id=$cat_id, name='$name', name_ar='$name_ar',
            description='$desc', price=$price, old_price=$op,
            stock=$stock, image='$img', brand='$brand', sku='$sku',
            is_featured=$featured, is_new=$is_new, is_sale=$is_sale
            WHERE id=$id");
        $success = 'تم تحديث المنتج بنجاح';
        $product = $db->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    }
}

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">تعديل: <?= clean($product['name_ar']?:$product['name']) ?></h5>
        <div class="d-flex gap-2">
            <a href="../product-detail.php?id=<?= $id ?>" class="btn btn-outline-info" target="_blank"><i class="fas fa-eye me-1"></i>معاينة</a>
            <a href="products.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-right me-2"></i>العودة</a>
        </div>
    </div>

    <?php if($error): ?><div class="alert alert-danger rounded-3"><?= $error ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success rounded-3"><?= $success ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">معلومات المنتج</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">اسم المنتج (عربي) *</label>
                            <input type="text" name="name_ar" class="form-control" value="<?= clean($product['name_ar']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">اسم المنتج (إنجليزي)</label>
                            <input type="text" name="name" class="form-control" value="<?= clean($product['name']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">الوصف</label>
                            <textarea name="description" class="form-control" rows="4"><?= clean($product['description']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الماركة</label>
                            <input type="text" name="brand" class="form-control" value="<?= clean($product['brand']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SKU</label>
                            <input type="text" name="sku" class="form-control" value="<?= clean($product['sku']) ?>">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">التسعير والمخزون</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر *</label>
                            <div class="input-group">
                                <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $product['price'] ?>" required>
                                <span class="input-group-text"><?= CURRENCY ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر القديم</label>
                            <div class="input-group">
                                <input type="number" name="old_price" class="form-control" step="0.01" min="0" value="<?= $product['old_price'] ?>">
                                <span class="input-group-text"><?= CURRENCY ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">الكمية</label>
                            <input type="number" name="stock" class="form-control" min="0" value="<?= $product['stock'] ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">التصنيف</h6>
                    <select name="category_id" class="form-select">
                        <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= $product['category_id']==$cat['id']?'selected':'' ?>><?= clean($cat['name_ar']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">الصورة الحالية</h6>
                    <div class="product-img-placeholder mb-3" style="height:150px;font-size:4rem">
                        <i class="fas fa-image"></i>
                    </div>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <div class="form-text">اترك فارغاً للاحتفاظ بالصورة الحالية</div>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">خصائص المنتج</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" <?= $product['is_featured']?'checked':'' ?>>
                        <label class="form-check-label fw-bold"><i class="fas fa-medal text-warning me-1"></i>منتج مميز</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_new" <?= $product['is_new']?'checked':'' ?>>
                        <label class="form-check-label fw-bold"><i class="fas fa-star text-success me-1"></i>منتج جديد</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_sale" <?= $product['is_sale']?'checked':'' ?>>
                        <label class="form-check-label fw-bold"><i class="fas fa-percent text-danger me-1"></i>منتج في خصم</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
                    <i class="fas fa-save me-2"></i>حفظ التغييرات
                </button>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
