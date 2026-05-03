<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | <?= SITE_NAME ?> - <?= isset($pageTitle) ? clean($pageTitle) : '' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <style>
        body { background: #f5f6fa; }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main { flex: 1; overflow-x: hidden; }
    </style>
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <div class="admin-sidebar" style="width:250px;flex-shrink:0">
        <div class="p-4 text-white border-bottom border-secondary">
            <div class="fw-black fs-5"><i class="fas fa-running text-primary me-2"></i><?= SITE_NAME ?></div>
            <small class="text-muted">لوحة التحكم</small>
        </div>
        <nav class="py-3">
            <?php $cp = basename($_SERVER['PHP_SELF']); ?>
            <a href="<?= SITE_URL ?>/admin/index.php"       class="nav-link <?= $cp=='index.php'?'active':'' ?>"><i class="fas fa-tachometer-alt me-2"></i>الرئيسية</a>
            <a href="<?= SITE_URL ?>/admin/products.php"    class="nav-link <?= $cp=='products.php'?'active':'' ?>"><i class="fas fa-box me-2"></i>المنتجات</a>
            <a href="<?= SITE_URL ?>/admin/add_product.php" class="nav-link <?= $cp=='add_product.php'?'active':'' ?>"><i class="fas fa-plus me-2"></i>إضافة منتج</a>
            <a href="<?= SITE_URL ?>/admin/orders.php"      class="nav-link <?= $cp=='orders.php'?'active':'' ?>"><i class="fas fa-shopping-bag me-2"></i>الطلبات</a>
            <a href="<?= SITE_URL ?>/admin/users.php"       class="nav-link <?= $cp=='users.php'?'active':'' ?>"><i class="fas fa-users me-2"></i>المستخدمون</a>
            <a href="<?= SITE_URL ?>/admin/categories.php"  class="nav-link <?= $cp=='categories.php'?'active':'' ?>"><i class="fas fa-list me-2"></i>التصنيفات</a>
            <div class="border-top border-secondary my-3 mx-3"></div>
            <a href="<?= SITE_URL ?>" class="nav-link"><i class="fas fa-store me-2"></i>عرض المتجر</a>
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج</a>
        </nav>
    </div>

    <!-- Main -->
    <div class="admin-main">
        <!-- Top Bar -->
        <nav class="navbar navbar-light bg-white border-bottom px-4 py-3">
            <span class="fw-bold text-dark"><?= isset($pageTitle) ? clean($pageTitle) : '' ?></span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">مرحباً، <?= clean($_SESSION['user_name'] ?? 'Admin') ?></span>
                <a href="<?= SITE_URL ?>/auth/logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt me-1"></i>خروج</a>
            </div>
        </nav>
