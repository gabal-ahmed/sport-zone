<?php
require_once 'config/database.php';
if (isLoggedIn()) redirect('index.php');
$pageTitle = 'إنشاء حساب';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($_POST['name']     ?? '');
    $email    = clean($_POST['email']    ?? '');
    $phone    = clean($_POST['phone']    ?? '');
    $password = $_POST['password']       ?? '';
    $confirm  = $_POST['confirm']        ?? '';
    $terms    = isset($_POST['terms']);

    if (!$name)     $errors[] = 'الاسم مطلوب';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'البريد الإلكتروني غير صحيح';
    if (strlen($password) < 6) $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    if ($password !== $confirm) $errors[] = 'كلمتا المرور غير متطابقتين';
    if (!$terms) $errors[] = 'يجب الموافقة على الشروط والأحكام';

    if (!$errors) {
        $db = getDB();
        $check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'البريد الإلكتروني مسجل مسبقاً';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $email, $phone, $hash);
            if ($stmt->execute()) {
                $uid = $db->insert_id;
                $_SESSION['user_id']   = $uid;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = 'user';
                redirect('index.php');
            } else {
                $errors[] = 'حدث خطأ أثناء التسجيل، حاول مرة أخرى';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - <?= $pageTitle ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-wrapper">
<div class="container py-4">
    <div class="d-flex justify-content-center">
        <div class="auth-card" style="max-width:520px">
            <div class="text-center mb-4">
                <a href="index.php" class="logo text-decoration-none"><i class="fas fa-running me-2"></i><?= SITE_NAME ?></a>
                <h5 class="mt-2 text-muted fw-normal">أنشئ حسابك مجاناً</h5>
            </div>

            <?php if($errors): ?>
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0 ps-3">
                    <?php foreach($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user text-primary"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="محمد أحمد" value="<?= clean($_POST['name']??'') ?>" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope text-primary"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="example@email.com" value="<?= clean($_POST['email']??'') ?>" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">رقم الهاتف</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone text-primary"></i></span>
                            <input type="tel" name="phone" class="form-control" placeholder="01000000000" value="<?= clean($_POST['phone']??'') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">كلمة المرور <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock text-primary"></i></span>
                            <input type="password" name="password" id="pass1" class="form-control" placeholder="••••••••" required>
                            <button type="button" class="input-group-text toggle-password" data-target="pass1"><i class="fas fa-eye"></i></button>
                        </div>
                        <div class="form-text">6 أحرف على الأقل</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock text-primary"></i></span>
                            <input type="password" name="confirm" id="pass2" class="form-control" placeholder="••••••••" required>
                            <button type="button" class="input-group-text toggle-password" data-target="pass2"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms" id="terms" <?= isset($_POST['terms'])?'checked':'' ?> required>
                            <label class="form-check-label" for="terms">
                                أوافق على <a href="#" class="text-primary">الشروط والأحكام</a> و<a href="#" class="text-primary">سياسة الخصوصية</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold fs-6">
                            <i class="fas fa-user-plus me-2"></i>إنشاء الحساب
                        </button>
                    </div>
                </div>
            </form>

            <div class="auth-divider">أو</div>

            <div class="text-center">
                <p class="text-muted mb-0">لديك حساب بالفعل؟ <a href="login.php" class="text-primary fw-bold">تسجيل الدخول</a></p>
            </div>

            <div class="text-center mt-3">
                <a href="index.php" class="text-muted text-decoration-none small"><i class="fas fa-arrow-right me-1"></i>العودة للرئيسية</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
