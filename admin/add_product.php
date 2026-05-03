<?php
require_once '../config/database.php';
if (!isAdmin()) redirect('../login.php');
$pageTitle = 'إضافة منتج';
$db = getDB();
$categories = $db->query("SELECT * FROM categories");
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($_POST['name']     ?? '');
    $name_ar  = clean($_POST['name_ar']  ?? '');
    $desc     = clean($_POST['description'] ?? '');
    $price    = (float)($_POST['price']  ?? 0);
    $old_price= $_POST['old_price'] ? (float)$_POST['old_price'] : 'NULL';
    $stock    = (int)($_POST['stock']    ?? 0);
    $brand    = clean($_POST['brand']    ?? '');
    $sku      = clean($_POST['sku']      ?? '');
    $cat_id   = (int)($_POST['category_id'] ?? 0);
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new   = isset($_POST['is_new'])   ? 1 : 0;
    $is_sale  = isset($_POST['is_sale'])  ? 1 : 0;

    if (!$name_ar || !$price || !$cat_id) {
        $error = 'يرجى ملء الحقول المطلوبة (الاسم، السعر، التصنيف)';
    } else {
        $img = 'default-product.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $img = 'prod_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/products/$img");
        }

        $op_val = is_numeric($old_price) ? $old_price : 'NULL';
        $stmt = $db->prepare("INSERT INTO products (category_id,name,name_ar,description,price,old_price,stock,image,brand,sku,is_featured,is_new,is_sale) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $op_bind = is_numeric($op_val) ? (float)$op_val : null;
        $stmt->bind_param('issssdisssiiii', $cat_id,$name,$name_ar,$desc,$price,$op_bind,$stock,$img,$brand,$sku,$featured,$is_new,$is_sale);

        if ($stmt->execute()) {
            $success = 'تم إضافة المنتج بنجاح! <a href="products.php">عرض المنتجات</a>';
        } else {
            $error = 'حدث خطأ: ' . $db->error;
        }
    }
}

include __DIR__.'/includes/admin_header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">إضافة منتج جديد</h5>
        <a href="products.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-right me-2"></i>العودة</a>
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
                            <label class="form-label fw-bold">اسم المنتج (عربي) <span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">اسم المنتج (إنجليزي)</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">الوصف</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="وصف تفصيلي للمنتج..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الماركة</label>
                            <input type="text" name="brand" class="form-control" placeholder="Nike, Adidas...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SKU / كود المنتج</label>
                            <input type="text" name="sku" class="form-control" placeholder="NK-001">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">التسعير والمخزون</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                                <span class="input-group-text"><?= CURRENCY ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر القديم (قبل الخصم)</label>
                            <div class="input-group">
                                <input type="number" name="old_price" class="form-control" step="0.01" min="0">
                                <span class="input-group-text"><?= CURRENCY ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">الكمية في المخزون <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" min="0" value="0" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">التصنيف</h6>
                    <select name="category_id" class="form-select" required>
                        <option value="">اختر التصنيف</option>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= clean($cat['name_ar']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">صورة المنتج</h6>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <div class="form-text">الأبعاد الموصى بها: 800×800px</div>
                </div>

                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold border-bottom pb-3 mb-4">خصائص المنتج</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured">
                        <label class="form-check-label fw-bold" for="isFeatured"><i class="fas fa-medal text-warning me-1"></i>منتج مميز</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_new" id="isNew">
                        <label class="form-check-label fw-bold" for="isNew"><i class="fas fa-star text-success me-1"></i>منتج جديد</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_sale" id="isSale">
                        <label class="form-check-label fw-bold" for="isSale"><i class="fas fa-percent text-danger me-1"></i>منتج في خصم</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
                    <i class="fas fa-save me-2"></i>حفظ المنتج
                </button>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__.'/includes/admin_footer.php'; ?>
