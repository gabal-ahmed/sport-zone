<?php
$cartCount = getCartCount();
$favCount  = getFavCount();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold fs-4" href="<?= SITE_URL ?>">
            <i class="fas fa-running text-primary me-1"></i><?= SITE_NAME ?>
        </a>

        <!-- Search (Desktop) -->
        <form class="d-none d-lg-flex mx-3 flex-grow-1" action="<?= SITE_URL ?>/products.php" method="GET">
            <div class="input-group">
                <input type="text" class="form-control" name="search" placeholder="ابحث عن منتج..." value="<?= isset($_GET['search']) ? clean($_GET['search']) : '' ?>">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <!-- Icons (Desktop) -->
        <div class="d-none d-lg-flex align-items-center gap-3">
            <a href="<?= SITE_URL ?>/favorites.php" class="text-white position-relative text-decoration-none">
                <i class="fas fa-heart fs-5"></i>
                <?php if($favCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px"><?= $favCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= SITE_URL ?>/cart.php" class="text-white position-relative text-decoration-none">
                <i class="fas fa-shopping-cart fs-5"></i>
                <?php if($cartCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size:10px"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <?php if(isLoggedIn()): ?>
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fs-5 me-1"></i><?= clean($_SESSION['user_name'] ?? 'حسابي') ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user me-2 text-primary"></i>الملف الشخصي</a></li>
                    <li><a class="dropdown-item" href="<?= SITE_URL ?>/orders.php"><i class="fas fa-box me-2 text-primary"></i>طلباتي</a></li>
                    <li><a class="dropdown-item" href="<?= SITE_URL ?>/favorites.php"><i class="fas fa-heart me-2 text-danger"></i>المفضلة</a></li>
                    <?php if(isAdmin()): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= SITE_URL ?>/admin/"><i class="fas fa-cog me-2 text-warning"></i>لوحة التحكم</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج</a></li>
                </ul>
            </div>
            <?php else: ?>
            <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline-light btn-sm">دخول</a>
            <a href="<?= SITE_URL ?>/signup.php" class="btn btn-primary btn-sm">إنشاء حساب</a>
            <?php endif; ?>
        </div>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapse Menu -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='index.php'?'active':'' ?>" href="<?= SITE_URL ?>">الرئيسية</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $currentPage=='products.php'?'active':'' ?>" href="#" data-bs-toggle="dropdown">المنتجات</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/products.php">جميع المنتجات</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/products.php?filter=new">الجديد</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/products.php?filter=sale">العروض</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/products.php?filter=featured">المميزة</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link <?= $currentPage=='about.php'?'active':'' ?>" href="<?= SITE_URL ?>/about.php">عنا</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage=='contact.php'?'active':'' ?>" href="<?= SITE_URL ?>/contact.php">تواصل</a></li>
            </ul>
            <!-- Mobile Search -->
            <form class="d-flex d-lg-none my-2" action="<?= SITE_URL ?>/products.php" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="ابحث...">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <!-- Mobile Icons -->
            <div class="d-flex d-lg-none gap-3 py-2">
                <a href="<?= SITE_URL ?>/cart.php" class="text-white"><i class="fas fa-shopping-cart"></i> سلة (<?= $cartCount ?>)</a>
                <a href="<?= SITE_URL ?>/favorites.php" class="text-white"><i class="fas fa-heart"></i> مفضلة (<?= $favCount ?>)</a>
                <?php if(isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> خروج</a>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="text-white"><i class="fas fa-sign-in-alt"></i> دخول</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
