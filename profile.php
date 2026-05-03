<?php
require_once 'config/database.php';
if (!isLoggedIn()) redirect('login.php');
$pageTitle = 'الملف الشخصي';
$db  = getDB();
$uid = (int)$_SESSION['user_id'];
$user = getCurrentUser();

$success = $error = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = clean($_POST['name']    ?? '');
    $phone   = clean($_POST['phone']   ?? '');
    $address = clean($_POST['address'] ?? '');
    if (!$name) { $error = 'الاسم مطلوب'; }
    else {
        $stmt = $db->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param('sssi', $name, $phone, $address, $uid);
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $success = 'تم تحديث الملف الشخصي بنجاح';
            $user = getCurrentUser();
        } else { $error = 'حدث خطأ أثناء الحفظ'; }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (!password_verify($old, $user['password'])) { $error = 'كلمة المرور الحالية غير صحيحة'; }
    elseif (strlen($new) < 6) { $error = 'كلمة المرور الجديدة قصيرة جداً (6 أحرف على الأقل)'; }
    elseif ($new !== $confirm) { $error = 'كلمتا المرور الجديدة غير متطابقتين'; }
    else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $db->query("UPDATE users SET password='$hash' WHERE id=$uid");
        $success = 'تم تغيير كلمة المرور بنجاح';
    }
}

// Orders count
$ordersCount = $db->query("SELECT COUNT(*) as c FROM orders WHERE user_id=$uid")->fetch_assoc()['c'];
$favsCount   = $db->query("SELECT COUNT(*) as c FROM favorites WHERE user_id=$uid")->fetch_assoc()['c'];
$reviewsCount= $db->query("SELECT COUNT(*) as c FROM reviews WHERE user_id=$uid")->fetch_assoc()['c'];

include 'includes/header.php';
?>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">الملف الشخصي</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="profile-sidebar text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 fw-black" style="width:90px;height:90px;font-size:2.5rem">
                    <?= mb_substr($user['name'], 0, 1) ?>
                </div>
                <h6 class="fw-bold"><?= clean($user['name']) ?></h6>
                <small class="text-muted"><?= clean($user['email']) ?></small>
                <?php if(isAdmin()): ?><span class="badge bg-warning text-dark mt-1">مدير</span><?php endif; ?>

                <div class="row g-2 mt-3 mb-4">
                    <div class="col-4">
                        <div class="bg-light rounded-3 p-2 text-center">
                            <div class="fw-black text-primary"><?= $ordersCount ?></div>
                            <small class="text-muted">طلبات</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded-3 p-2 text-center">
                            <div class="fw-black text-danger"><?= $favsCount ?></div>
                            <small class="text-muted">مفضلة</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded-3 p-2 text-center">
                            <div class="fw-black text-warning"><?= $reviewsCount ?></div>
                            <small class="text-muted">تقييم</small>
                        </div>
                    </div>
                </div>

                <nav class="profile-nav d-flex flex-column gap-1 text-start">
                    <a href="#personal" class="nav-link active" data-bs-toggle="pill" data-bs-target="#personal"><i class="fas fa-user me-2"></i>البيانات الشخصية</a>
                    <a href="#security" class="nav-link" data-bs-toggle="pill" data-bs-target="#security"><i class="fas fa-lock me-2"></i>الأمان</a>
                    <a href="orders.php" class="nav-link"><i class="fas fa-box me-2"></i>طلباتي</a>
                    <a href="favorites.php" class="nav-link"><i class="fas fa-heart me-2"></i>المفضلة</a>
                    <?php if(isAdmin()): ?><a href="admin/" class="nav-link"><i class="fas fa-cog me-2"></i>لوحة التحكم</a><?php endif; ?>
                    <a href="auth/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج</a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <?php if($success): ?><div class="alert alert-success rounded-3"><?= $success ?></div><?php endif; ?>
            <?php if($error):   ?><div class="alert alert-danger rounded-3"><?= $error ?></div><?php endif; ?>

            <div class="tab-content">
                <!-- Personal Info -->
                <div class="tab-pane fade show active" id="personal">
                    <div class="bg-white rounded-4 p-4 shadow-sm">
                        <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fas fa-user text-primary me-2"></i>البيانات الشخصية</h5>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الاسم الكامل</label>
                                    <input type="text" name="name" class="form-control" value="<?= clean($user['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" value="<?= clean($user['email']) ?>" readonly>
                                    <div class="form-text">لا يمكن تغيير البريد الإلكتروني</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">رقم الهاتف</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="01000000000" value="<?= clean($user['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">تاريخ الانضمام</label>
                                    <input type="text" class="form-control" value="<?= date('d/m/Y', strtotime($user['created_at'])) ?>" readonly>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">العنوان الافتراضي</label>
                                    <textarea name="address" class="form-control" rows="3" placeholder="المحافظة، المدينة، الشارع..."><?= clean($user['address'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="update_profile" class="btn btn-primary px-5">
                                        <i class="fas fa-save me-2"></i>حفظ التغييرات
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security -->
                <div class="tab-pane fade" id="security">
                    <div class="bg-white rounded-4 p-4 shadow-sm">
                        <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fas fa-lock text-primary me-2"></i>تغيير كلمة المرور</h5>
                        <form method="POST" style="max-width:400px">
                            <div class="mb-3">
                                <label class="form-label fw-bold">كلمة المرور الحالية</label>
                                <input type="password" name="old_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-warning px-5 fw-bold">
                                <i class="fas fa-key me-2"></i>تغيير كلمة المرور
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
