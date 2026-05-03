<?php
require_once 'config/database.php';
$pageTitle = 'الرئيسية';
$db = getDB();

// Featured Products
$featured = $db->query("
    SELECT p.*, c.name_ar as cat_name,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.is_featured = 1
    GROUP BY p.id
    ORDER BY p.created_at DESC LIMIT 8
");

// New Products
$newProducts = $db->query("
    SELECT p.*, c.name_ar as cat_name,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.is_new = 1
    GROUP BY p.id
    ORDER BY p.created_at DESC LIMIT 8
");

// Sale Products
$saleProducts = $db->query("
    SELECT p.*, c.name_ar as cat_name,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.is_sale = 1 AND p.old_price IS NOT NULL
    GROUP BY p.id
    LIMIT 4
");

// Categories
$categories = $db->query("SELECT * FROM categories LIMIT 8");

include 'includes/header.php';
?>

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div style="height:520px;background:linear-gradient(135deg,#0f3460,#16213e,#1a1a2e);position:relative;display:flex;align-items:center;">
                <div class="container text-white text-center" style="position:relative;z-index:1">
                    <p class="text-primary fw-bold fs-5 mb-2"><i class="fas fa-star me-2"></i>وصل حديثاً</p>
                    <h1 class="display-3 fw-black mb-3">أحذية الجري الاحترافية</h1>
                    <p class="fs-5 mb-4 text-white-50">اكتشف تشكيلة Nike الجديدة - تقنية هوائية متطورة لأداء استثنائي</p>
                    <a href="products.php?cat=5" class="btn btn-primary btn-lg me-2 px-5">تسوق الآن</a>
                    <a href="products.php" class="btn btn-outline-light btn-lg px-5">استعرض الكل</a>
                </div>
                <div style="position:absolute;right:0;top:0;bottom:0;width:50%;background:url('assets/images/hero1.jpg') center/cover;opacity:.15;"></div>
                <div class="position-absolute" style="font-size:15rem;opacity:.05;right:-50px;top:-30px;"><i class="fas fa-running"></i></div>
            </div>
        </div>
        <div class="carousel-item">
            <div style="height:520px;background:linear-gradient(135deg,#1d3557,#457b9d,#a8dadc);position:relative;display:flex;align-items:center;">
                <div class="container text-white text-center" style="position:relative;z-index:1">
                    <p class="fw-bold fs-5 mb-2" style="color:#a8dadc"><i class="fas fa-tag me-2"></i>عروض حصرية</p>
                    <h1 class="display-3 fw-black mb-3">خصم حتى 40%</h1>
                    <p class="fs-5 mb-4 text-white-75">على مجموعة مختارة من معدات الجيم وأدوات اللياقة البدنية</p>
                    <a href="products.php?filter=sale" class="btn btn-warning btn-lg me-2 px-5 text-dark fw-bold">اكتشف العروض</a>
                </div>
                <div class="position-absolute" style="font-size:15rem;opacity:.05;left:-30px;bottom:-30px;"><i class="fas fa-dumbbell"></i></div>
            </div>
        </div>
        <div class="carousel-item">
            <div style="height:520px;background:linear-gradient(135deg,#1a1a1a,#2d2d2d,#4a4a4a);position:relative;display:flex;align-items:center;">
                <div class="container text-white text-center" style="position:relative;z-index:1">
                    <p class="text-danger fw-bold fs-5 mb-2"><i class="fas fa-fire me-2"></i>الأكثر مبيعاً</p>
                    <h1 class="display-3 fw-black mb-3">قفازات ملاكمة Everlast</h1>
                    <p class="fs-5 mb-4 text-white-50">تحمي يديك وتمنحك القوة - جلد حقيقي 100%</p>
                    <a href="product-detail.php?id=15" class="btn btn-danger btn-lg me-2 px-5">تفاصيل المنتج</a>
                    <a href="products.php?cat=8" class="btn btn-outline-light btn-lg px-5">المزيد</a>
                </div>
                <div class="position-absolute" style="font-size:15rem;opacity:.05;right:-20px;top:-10px;"><i class="fas fa-fist-raised"></i></div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Stats Bar -->
<div class="bg-primary text-white py-3">
    <div class="container">
        <div class="row text-center g-2">
            <div class="col-6 col-md-3"><i class="fas fa-shipping-fast me-2"></i>شحن مجاني فوق 500 ج.م</div>
            <div class="col-6 col-md-3"><i class="fas fa-undo me-2"></i>إرجاع مجاني خلال 30 يوم</div>
            <div class="col-6 col-md-3"><i class="fas fa-lock me-2"></i>دفع آمن 100%</div>
            <div class="col-6 col-md-3"><i class="fas fa-headset me-2"></i>دعم 24/7</div>
        </div>
    </div>
</div>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center">تسوق حسب الرياضة</h2>
        <div class="row g-3">
            <?php while($cat = $categories->fetch_assoc()): ?>
            <div class="col-6 col-md-3 col-lg-3">
                <a href="products.php?cat=<?= $cat['id'] ?>" class="cat-card text-center py-4 px-2">
                    <div class="cat-icon">
                        <i class="<?= clean($cat['icon']) ?>"></i>
                    </div>
                    <div class="card-title"><?= clean($cat['name_ar']) ?></div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">المنتجات المميزة</h2>
            <a href="products.php?filter=featured" class="btn btn-outline-primary">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php while($p = $featured->fetch_assoc()): ?>
            <?php include 'includes/product_card.php'; ?>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Sale Banner -->
<section class="py-5" style="background:linear-gradient(135deg,#e74c3c,#c0392b)">
    <div class="container text-center text-white">
        <h2 class="display-5 fw-bold mb-2">تخفيضات ضخمة!</h2>
        <p class="fs-5 mb-4">وفر حتى 40% على أفضل المنتجات الرياضية</p>
        <a href="products.php?filter=sale" class="btn btn-warning btn-lg px-5 text-dark fw-bold">تسوق الآن</a>
    </div>
</section>

<!-- New Arrivals -->
<?php if($newProducts->num_rows > 0): ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0"><span class="badge bg-success me-2">NEW</span>أحدث المنتجات</h2>
            <a href="products.php?filter=new" class="btn btn-outline-primary">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php while($p = $newProducts->fetch_assoc()): ?>
            <?php include 'includes/product_card.php'; ?>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Us -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center">لماذا Sport Zone؟</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 rounded-4 border-0" style="background:#f0f4ff">
                    <i class="fas fa-medal text-primary" style="font-size:3rem"></i>
                    <h5 class="fw-bold mt-3">جودة مضمونة</h5>
                    <p class="text-muted mb-0">جميع منتجاتنا أصلية 100% من أشهر الماركات العالمية</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4" style="background:#f0fff4">
                    <i class="fas fa-truck-fast text-success" style="font-size:3rem"></i>
                    <h5 class="fw-bold mt-3">توصيل سريع</h5>
                    <p class="text-muted mb-0">توصيل خلال 24-48 ساعة لجميع محافظات مصر</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4" style="background:#fff8f0">
                    <i class="fas fa-headset text-warning" style="font-size:3rem"></i>
                    <h5 class="fw-bold mt-3">دعم متواصل</h5>
                    <p class="text-muted mb-0">فريق خدمة العملاء متاح 24/7 للمساعدة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4" style="background:#fff0f0">
                    <i class="fas fa-rotate-left text-danger" style="font-size:3rem"></i>
                    <h5 class="fw-bold mt-3">إرجاع مجاني</h5>
                    <p class="text-muted mb-0">ضمان الإرجاع والاستبدال خلال 30 يوماً</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sale Products -->
<?php if($saleProducts->num_rows > 0): ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0"><span class="badge bg-danger me-2">SALE</span>عروض اليوم</h2>
            <a href="products.php?filter=sale" class="btn btn-outline-danger">عرض الكل</a>
        </div>
        <div class="row g-4">
            <?php while($p = $saleProducts->fetch_assoc()): ?>
            <?php include 'includes/product_card.php'; ?>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
