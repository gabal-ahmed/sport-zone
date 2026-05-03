<?php
require_once 'config/database.php';
$pageTitle = 'عن المتجر';
include 'includes/header.php';
?>

<!-- Hero -->
<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);padding:80px 0;color:white;text-align:center">
    <div class="container">
        <h1 class="display-4 fw-black mb-3"><i class="fas fa-running text-primary me-3"></i><?= SITE_NAME ?></h1>
        <p class="fs-5 text-white-50">متجرك الأول للأدوات الرياضية عالية الجودة</p>
    </div>
</div>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">عن المتجر</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <!-- Story -->
    <div class="row align-items-center g-5 py-5">
        <div class="col-lg-6">
            <h2 class="section-title">قصتنا</h2>
            <p class="text-muted fs-5 lh-lg">
                تأسس <strong>Sport Zone</strong> عام 2020 بهدف توفير أفضل المعدات الرياضية لكل محبي الرياضة في مصر والوطن العربي. بدأنا كمتجر صغير وتحولنا إلى منصة شاملة تضم الآلاف من المنتجات الرياضية الأصيلة.
            </p>
            <p class="text-muted lh-lg">
                نؤمن بأن الرياضة أسلوب حياة، ونسعى دائماً لتوفير كل ما يحتاجه الرياضي من معدات ومستلزمات بأعلى جودة وأفضل سعر.
            </p>
            <div class="row g-3 mt-2">
                <div class="col-6">
                    <div class="bg-primary text-white rounded-4 p-3 text-center">
                        <div class="display-6 fw-black">5k+</div>
                        <div>منتج أصلي</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-success text-white rounded-4 p-3 text-center">
                        <div class="display-6 fw-black">50k+</div>
                        <div>عميل راضٍ</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-warning text-dark rounded-4 p-3 text-center">
                        <div class="display-6 fw-black">30+</div>
                        <div>ماركة عالمية</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-info text-dark rounded-4 p-3 text-center">
                        <div class="display-6 fw-black">27</div>
                        <div>محافظة توصيل</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <div class="bg-light rounded-4 p-5" style="font-size:10rem;color:#0d6efd33">
                <i class="fas fa-store"></i>
            </div>
        </div>
    </div>

    <!-- Values -->
    <div class="py-5 border-top">
        <h2 class="section-title text-center">قيمنا</h2>
        <div class="row g-4">
            <?php
            $values = [
                ['icon'=>'fas fa-medal', 'color'=>'primary', 'title'=>'الجودة أولاً', 'desc'=>'نختار كل منتج بعناية ليكون الأفضل في فئته'],
                ['icon'=>'fas fa-handshake', 'color'=>'success', 'title'=>'الأمانة والشفافية', 'desc'=>'نلتزم بالصدق مع عملائنا في كل الأوقات'],
                ['icon'=>'fas fa-heart', 'color'=>'danger', 'title'=>'خدمة من القلب', 'desc'=>'عملاؤنا هم أولويتنا الأولى والأخيرة'],
                ['icon'=>'fas fa-leaf', 'color'=>'info', 'title'=>'الاستدامة', 'desc'=>'نسعى لمستقبل رياضي أخضر ومستدام'],
            ];
            foreach($values as $v): ?>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="rounded-circle bg-<?= $v['color'] ?> bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;font-size:1.8rem;color:var(--bs-<?= $v['color'] ?>)">
                        <i class="<?= $v['icon'] ?>"></i>
                    </div>
                    <h6 class="fw-bold"><?= $v['title'] ?></h6>
                    <p class="text-muted mb-0"><?= $v['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Team -->
    <div class="py-5 border-top">
        <h2 class="section-title text-center">فريقنا</h2>
        <div class="row g-4 justify-content-center">
            <?php
            $team = [
                ['name'=>'أحمد محمد', 'role'=>'المؤسس والرئيس التنفيذي', 'icon'=>'👨‍💼'],
                ['name'=>'سارة علي',  'role'=>'مدير المنتجات',            'icon'=>'👩‍💼'],
                ['name'=>'محمد خالد', 'role'=>'مدير التقنية',             'icon'=>'👨‍💻'],
                ['name'=>'نور حسن',  'role'=>'مدير التسويق',             'icon'=>'👩‍💻'],
            ];
            foreach($team as $member): ?>
            <div class="col-md-6 col-lg-3">
                <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                    <div class="display-4 mb-3"><?= $member['icon'] ?></div>
                    <h6 class="fw-bold"><?= $member['name'] ?></h6>
                    <small class="text-muted"><?= $member['role'] ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Partners/Brands -->
    <div class="py-5 border-top text-center">
        <h2 class="section-title text-center">ماركاتنا المعتمدة</h2>
        <div class="d-flex flex-wrap justify-content-center gap-4 align-items-center">
            <?php foreach(['Nike','Adidas','Puma','Under Armour','Reebok','Speedo','Wilson','Spalding','Everlast','Jordan'] as $brand): ?>
            <span class="badge bg-light text-dark border px-4 py-3 fs-6 rounded-pill"><?= $brand ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
