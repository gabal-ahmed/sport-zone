<?php
require_once 'config/database.php';
if (!isLoggedIn()) redirect('login.php?redirect=favorites.php');
$pageTitle = 'المفضلة';
$db  = getDB();
$uid = (int)$_SESSION['user_id'];

$favorites = $db->query("
    SELECT p.*, c.name_ar as cat_name, f.created_at as fav_date,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM favorites f
    JOIN products p ON f.product_id = p.id
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE f.user_id = $uid
    GROUP BY p.id, f.created_at
    ORDER BY f.created_at DESC
");

include 'includes/header.php';
?>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">المفضلة</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">قائمة المفضلة <span class="badge bg-danger ms-2"><?= $favorites->num_rows ?></span></h2>
        <?php if($favorites->num_rows > 0): ?>
        <a href="ajax/clear_favorites.php" class="btn btn-outline-danger btn-sm confirm-delete"><i class="fas fa-trash me-1"></i>مسح الكل</a>
        <?php endif; ?>
    </div>

    <?php if($favorites->num_rows == 0): ?>
    <div class="text-center py-5">
        <i class="fas fa-heart text-muted" style="font-size:6rem;opacity:.2"></i>
        <h4 class="mt-4 text-muted">قائمة المفضلة فارغة!</h4>
        <p class="text-muted">لم تضف أي منتجات للمفضلة بعد. ابدأ التسوق الآن!</p>
        <a href="products.php" class="btn btn-primary btn-lg mt-2 px-5">اكتشف المنتجات</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php while($p = $favorites->fetch_assoc()): ?>
        <?php include 'includes/product_card.php'; ?>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
