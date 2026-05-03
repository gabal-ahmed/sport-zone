<?php
require_once 'config/database.php';
$db = getDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { redirect('products.php'); }

// Update view count
$db->query("UPDATE products SET views = views + 1 WHERE id = $id");

// Product
$stmt = $db->prepare("
    SELECT p.*, c.name_ar as cat_name, c.id as cid,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id=c.id
    LEFT JOIN reviews r ON p.id=r.product_id
    WHERE p.id = ?
    GROUP BY p.id
");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { redirect('products.php'); }

// Reviews
$reviews = $db->query("
    SELECT r.*, u.name, u.avatar FROM reviews r
    JOIN users u ON r.user_id=u.id
    WHERE r.product_id=$id ORDER BY r.created_at DESC
");

// User's review
$myReview = null;
if (isLoggedIn()) {
    $uid = (int)$_SESSION['user_id'];
    $res = $db->query("SELECT * FROM reviews WHERE user_id=$uid AND product_id=$id");
    $myReview = $res->fetch_assoc();
}

// Related Products
$related = $db->query("
    SELECT p.*, COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN reviews r ON p.id=r.product_id
    WHERE p.category_id={$p['cid']} AND p.id != $id
    GROUP BY p.id LIMIT 4
");

$isFav = isFavorite($id);
$ratingInfo = getProductRating($id);
$pageTitle  = $p['name_ar'] ?: $p['name'];

// Handle review submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isLoggedIn()) { redirect('login.php'); }
    $rating  = max(1, min(5, (int)$_POST['rating']));
    $comment = clean($_POST['comment']);
    $uid = (int)$_SESSION['user_id'];

    if ($myReview) {
        $db->query("UPDATE reviews SET rating=$rating, comment='$comment' WHERE user_id=$uid AND product_id=$id");
    } else {
        $db->query("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES ($uid, $id, $rating, '$comment')");
    }
    redirect("product-detail.php?id=$id#reviews");
}

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="container">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="products.php?cat=<?= $p['cid'] ?>"><?= clean($p['cat_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= clean($pageTitle) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-5">
        <!-- Images -->
        <div class="col-lg-5">
            <div class="position-relative">
                <?php
                $icons = ['1'=>'fa-futbol','2'=>'fa-basketball-ball','3'=>'fa-table-tennis','4'=>'fa-swimmer','5'=>'fa-running','6'=>'fa-dumbbell','7'=>'fa-bicycle','8'=>'fa-fist-raised'];
                $catIcon = $icons[$p['category_id']] ?? 'fa-box';
                ?>
                <?php if($p['image'] && file_exists("assets/images/products/".$p['image'])): ?>
                <img id="mainProductImg" src="assets/images/products/<?= clean($p['image']) ?>" class="product-detail-img w-100" alt="<?= clean($pageTitle) ?>">
                <?php else: ?>
                <div class="product-img-placeholder" style="height:400px;border-radius:16px;font-size:8rem;">
                    <i class="fas <?= $catIcon ?>"></i>
                </div>
                <?php endif; ?>
                <!-- Badges -->
                <div class="position-absolute top-0 start-0 p-3 d-flex flex-column gap-2">
                    <?php if($p['is_sale'] && $p['old_price']): $disc=round((1-$p['price']/$p['old_price'])*100); ?>
                    <span class="badge bg-danger fs-6">-<?= $disc ?>% خصم</span>
                    <?php endif; ?>
                    <?php if($p['is_new']): ?><span class="badge bg-success fs-6">جديد</span><?php endif; ?>
                </div>
            </div>
            <!-- Thumbnail placeholder row -->
            <?php if($p['images']): ?>
            <div class="d-flex gap-2 mt-3">
                <?php foreach(explode(',',$p['images']) as $img): $img=trim($img); ?>
                <?php if($img && file_exists("assets/images/products/$img")): ?>
                <img src="assets/images/products/<?= clean($img) ?>" class="thumbnail-img" alt="">
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Details -->
        <div class="col-lg-7">
            <p class="text-muted mb-1"><i class="fas fa-tag me-1"></i><?= clean($p['cat_name']) ?> | <strong><?= clean($p['brand']) ?></strong></p>
            <h1 class="fw-bold fs-2 mb-2"><?= clean($pageTitle) ?></h1>

            <!-- Rating Summary -->
            <div class="d-flex align-items-center gap-3 mb-3">
                <div><?= renderStars($p['avg_rating']) ?></div>
                <span class="text-muted"><?= number_format($p['avg_rating'],1) ?>/5 (<?= $p['review_count'] ?> تقييم)</span>
                <span class="text-muted">|</span>
                <a href="#reviews" class="text-primary text-decoration-none">اقرأ التقييمات</a>
            </div>

            <!-- Price -->
            <div class="mb-4">
                <span class="fs-2 fw-black text-primary"><?= number_format($p['price'], 2) ?> <?= CURRENCY ?></span>
                <?php if($p['old_price']): ?>
                <span class="text-muted text-decoration-line-through fs-5 ms-3"><?= number_format($p['old_price'],2) ?> <?= CURRENCY ?></span>
                <?php endif; ?>
            </div>

            <!-- Stock -->
            <div class="mb-3">
                <?php if($p['stock'] > 10): ?>
                <span class="badge bg-success-subtle text-success border border-success"><i class="fas fa-check-circle me-1"></i>متوفر في المخزون (<?= $p['stock'] ?>)</span>
                <?php elseif($p['stock'] > 0): ?>
                <span class="badge bg-warning-subtle text-warning border border-warning"><i class="fas fa-exclamation-circle me-1"></i>كمية محدودة (<?= $p['stock'] ?> قطعة)</span>
                <?php else: ?>
                <span class="badge bg-danger-subtle text-danger border border-danger"><i class="fas fa-times-circle me-1"></i>نفد المخزون</span>
                <?php endif; ?>
                <span class="ms-3 text-muted small">SKU: <?= clean($p['sku']) ?></span>
            </div>

            <!-- Description -->
            <?php if($p['description']): ?>
            <div class="mb-4 p-3 bg-light rounded-3">
                <p class="mb-0"><?= nl2br(clean($p['description'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Add to Cart -->
            <?php if($p['stock'] > 0): ?>
            <div class="d-flex gap-3 align-items-center mb-4 flex-wrap">
                <div class="d-flex align-items-center border rounded-3 overflow-hidden">
                    <button class="btn btn-light px-3 py-2 qty-minus border-0"><i class="fas fa-minus"></i></button>
                    <input type="number" id="qty_<?= $p['id'] ?>" class="form-control border-0 text-center qty-input" value="1" min="1" max="<?= $p['stock'] ?>">
                    <button class="btn btn-light px-3 py-2 qty-plus border-0"><i class="fas fa-plus"></i></button>
                </div>
                <button class="btn btn-primary btn-lg px-5 add-cart-btn flex-grow-1" data-id="<?= $p['id'] ?>">
                    <i class="fas fa-cart-plus me-2"></i>أضف للسلة
                </button>
            </div>
            <?php else: ?>
            <button class="btn btn-secondary btn-lg w-100 mb-4" disabled>نفد المخزون</button>
            <?php endif; ?>

            <!-- Fav & Share -->
            <div class="d-flex gap-3 mb-4">
                <button class="btn <?= $isFav?'btn-danger':'btn-outline-danger' ?> fav-btn" data-id="<?= $p['id'] ?>">
                    <i class="<?= $isFav?'fas':'far' ?> fa-heart me-1"></i><?= $isFav?'في المفضلة':'أضف للمفضلة' ?>
                </button>
                <a href="https://wa.me/?text=<?= urlencode($pageTitle . ' - ' . SITE_URL . '/product-detail.php?id=' . $id) ?>" target="_blank" class="btn btn-outline-success">
                    <i class="fab fa-whatsapp me-1"></i>شارك
                </a>
            </div>

            <!-- Features -->
            <div class="row g-3">
                <div class="col-6"><div class="d-flex align-items-center gap-2 text-muted"><i class="fas fa-shipping-fast text-primary"></i><small>شحن سريع خلال 48 ساعة</small></div></div>
                <div class="col-6"><div class="d-flex align-items-center gap-2 text-muted"><i class="fas fa-undo text-primary"></i><small>إرجاع مجاني 30 يوم</small></div></div>
                <div class="col-6"><div class="d-flex align-items-center gap-2 text-muted"><i class="fas fa-shield-alt text-primary"></i><small>ضمان الأصالة</small></div></div>
                <div class="col-6"><div class="d-flex align-items-center gap-2 text-muted"><i class="fas fa-lock text-primary"></i><small>دفع آمن 100%</small></div></div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div id="reviews" class="mt-5">
        <h3 class="section-title">التقييمات والمراجعات</h3>
        <div class="row g-4">
            <!-- Rating Summary -->
            <div class="col-md-3">
                <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                    <div class="display-2 fw-black text-primary"><?= number_format($p['avg_rating'],1) ?></div>
                    <div class="my-2"><?= renderStars($p['avg_rating']) ?></div>
                    <div class="text-muted"><?= $p['review_count'] ?> تقييم</div>
                    <!-- Rating Bars -->
                    <?php for($star=5;$star>=1;$star--): ?>
                    <?php
                    $count = $db->query("SELECT COUNT(*) as c FROM reviews WHERE product_id=$id AND rating=$star")->fetch_assoc()['c'];
                    $pct = $p['review_count'] > 0 ? round($count/$p['review_count']*100) : 0;
                    ?>
                    <div class="d-flex align-items-center gap-2 my-1">
                        <small class="text-nowrap"><?= $star ?> <i class="fas fa-star text-warning small"></i></small>
                        <div class="progress flex-grow-1" style="height:6px">
                            <div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div>
                        </div>
                        <small class="text-muted"><?= $count ?></small>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Reviews List -->
            <div class="col-md-9">
                <!-- Add Review Form -->
                <?php if(isLoggedIn()): ?>
                <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                    <h6 class="fw-bold mb-3"><?= $myReview ? 'تعديل تقييمك' : 'أضف تقييمك' ?></h6>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">تقييمك:</label>
                            <div class="star-rating">
                                <?php for($i=1;$i<=5;$i++): ?>
                                <i class="<?= ($myReview && $myReview['rating']>=$i)?'fas':'far' ?> fa-star" data-value="<?= $i ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="<?= $myReview['rating'] ?? 0 ?>" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="comment" rows="3" placeholder="اكتب تعليقك هنا..."><?= clean($myReview['comment'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i><?= $myReview ? 'تحديث التقييم' : 'إرسال التقييم' ?>
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="alert alert-info rounded-4 mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <a href="login.php">سجل دخول</a> لإضافة تقييمك
                </div>
                <?php endif; ?>

                <!-- Reviews -->
                <?php if($reviews->num_rows > 0): ?>
                <?php while($rev = $reviews->fetch_assoc()): ?>
                <div class="bg-white rounded-4 p-4 shadow-sm mb-3">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:45px;height:45px;font-size:1.2rem">
                            <?= mb_substr($rev['name'], 0, 1) ?>
                        </div>
                        <div>
                            <div class="fw-bold"><?= clean($rev['name']) ?></div>
                            <small class="text-muted"><?= date('d/m/Y', strtotime($rev['created_at'])) ?></small>
                        </div>
                        <div class="ms-auto"><?= renderStars($rev['rating']) ?></div>
                    </div>
                    <?php if($rev['comment']): ?>
                    <p class="mb-0 text-secondary"><?= clean($rev['comment']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-comments fa-3x mb-3 opacity-25"></i>
                    <p>لا توجد تقييمات بعد. كن أول من يقيّم!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if($related->num_rows > 0): ?>
    <div class="mt-5">
        <h3 class="section-title">منتجات ذات صلة</h3>
        <div class="row g-4">
            <?php while($p = $related->fetch_assoc()): ?>
            <?php include 'includes/product_card.php'; ?>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
