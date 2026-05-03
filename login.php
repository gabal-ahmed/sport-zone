<?php
require_once 'config/database.php';
if (isLoggedIn()) redirect('index.php');
$pageTitle = 'تسجيل الدخول';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            $redirect = $_GET['redirect'] ?? ($user['role'] === 'admin' ? 'admin/' : 'index.php');
            redirect($redirect);
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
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
<div class="container">
    <div class="d-flex justify-content-center">
        <div class="auth-card">
            <!-- Logo -->
            <div class="text-center mb-4">
                <a href="index.php" class="logo text-decoration-none"><i class="fas fa-running me-2"></i><?= SITE_NAME ?></a>
                <h5 class="mt-2 text-muted fw-normal">أهلاً بك مجدداً!</h5>
            </div>

            <?php if($error): ?>
            <div class="alert alert-danger rounded-3"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope text-primary"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="example@email.com" value="<?= clean($_POST['email']??'') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">كلمة المرور</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock text-primary"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                        <button type="button" class="input-group-text toggle-password" data-target="passwordInput"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">تذكرني</label>
                    </div>
                    <a href="#" class="text-primary text-decoration-none small">نسيت كلمة المرور؟</a>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold fs-6">
                    <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
                </button>
            </form>

            <div class="auth-divider">أو</div>

            <div class="text-center">
                <p class="text-muted mb-0">ليس لديك حساب؟ <a href="signup.php" class="text-primary fw-bold">إنشاء حساب جديد</a></p>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-4 p-3 bg-light rounded-3">
                <small class="text-muted d-block text-center fw-bold mb-2">حسابات تجريبية للعرض:</small>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button class="btn btn-outline-primary btn-sm" onclick="document.querySelector('[name=email]').value='admin@sportsstore.com';document.querySelector('[name=password]').value='password'">
                        <i class="fas fa-cog me-1"></i>أدمن
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="document.querySelector('[name=email]').value='user@test.com';document.querySelector('[name=password]').value='password'">
                        <i class="fas fa-user me-1"></i>مستخدم
                    </button>
                </div>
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
