<?php
require_once 'config/database.php';
$db = getDB();

// Filters
$cat    = isset($_GET['cat'])    ? (int)$_GET['cat']    : 0;
$filter = isset($_GET['filter']) ? clean($_GET['filter']): '';
$search = isset($_GET['search']) ? clean($_GET['search']): '';
$sort   = isset($_GET['sort'])   ? clean($_GET['sort'])  : 'newest';
$brand  = isset($_GET['brand'])  ? clean($_GET['brand']) : '';
$maxPrice = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 9999;
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Build WHERE clause
$where  = ['1=1'];
$params = [];
if ($cat)    { $where[] = 'p.category_id = ?'; $params[] = $cat; }
if ($search) { $where[] = '(p.name LIKE ? OR p.name_ar LIKE ? OR p.brand LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($filter === 'new')      $where[] = 'p.is_new = 1';
if ($filter === 'sale')     $where[] = 'p.is_sale = 1';
if ($filter === 'featured') $where[] = 'p.is_featured = 1';
if ($brand) { $where[] = 'p.brand = ?'; $params[] = $brand; }
$where[] = 'p.price <= ?'; $params[] = $maxPrice;

$whereStr = implode(' AND ', $where);

$orderBy = match($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'rating'     => 'avg_rating DESC',
    'popular'    => 'p.views DESC',
    default      => 'p.created_at DESC'
};

// Count query
$countSql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE $whereStr";
$countStmt = $db->prepare($countSql);
if ($params) {
    $types = str_repeat('s', count($params));
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalProducts = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $perPage);

// Products query
$sql = "
    SELECT p.*, c.name_ar as cat_name,
           COALESCE(AVG(r.rating),0) AS avg_rating,
           COUNT(r.id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id=c.id
    LEFT JOIN reviews r ON p.id=r.product_id
    WHERE $whereStr
    GROUP BY p.id
    ORDER BY $orderBy
    LIMIT ? OFFSET ?
";
$stmtParams = array_merge($params, [$perPage, $offset]);
$stmt = $db->prepare($sql);
$types = str_repeat('s', count($params)) . 'ii';
$stmt->bind_param($types, ...$stmtParams);
$stmt->execute();
$products = $stmt->get_result();

// Categories for sidebar
$categories = $db->query("SELECT c.*, COUNT(p.id) as pcount FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id");

// Brands for filter
$brands = $db->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand");

$currentCat = $cat ? $db->query("SELECT * FROM categories WHERE id=$cat")->fetch_assoc() : null;
$pageTitle = $currentCat ? $currentCat['name_ar'] : 'المنتجات';
include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="container">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item active"><?= $pageTitle ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <form method="GET" id="filterForm">
                <input type="hidden" name="sort" value="<?= $sort ?>">
                <div class="filters-card mb-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-filter me-2 text-primary"></i>التصنيفات</h6>
                    <div class="filter-check">
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-auto-submit" type="radio" name="cat" id="cat0" value="0" <?= !$cat ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cat0">الكل</label>
                        </div>
                        <?php while($c = $categories->fetch_assoc()): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-auto-submit" type="radio" name="cat" id="cat<?= $c['id'] ?>" value="<?= $c['id'] ?>" <?= $cat==$c['id'] ? 'checked':'' ?>>
                            <label class="form-check-label" for="cat<?= $c['id'] ?>">
                                <i class="<?= clean($c['icon']) ?> me-1 text-primary"></i>
                                <?= clean($c['name_ar']) ?> <span class="text-muted">(<?= $c['pcount'] ?>)</span>
                            </label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="filters-card mb-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-money-bill me-2 text-primary"></i>السعر الأقصى</h6>
                    <input type="range" class="form-range price-range" id="priceRange" name="max_price" min="50" max="2000" step="50" value="<?= $maxPrice ?>">
                    <div class="text-center fw-bold text-primary" id="priceDisplay"><?= number_format($maxPrice) ?> ج.م</div>
                    <button class="btn btn-outline-primary btn-sm w-100 mt-2">تطبيق</button>
                </div>

                <div class="filters-card mb-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-tag me-2 text-primary"></i>الماركة</h6>
                    <div class="filter-check">
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-auto-submit" type="radio" name="brand" value="" id="brandAll" <?= !$brand ? 'checked':'' ?>>
                            <label class="form-check-label" for="brandAll">الكل</label>
                        </div>
                        <?php while($b = $brands->fetch_assoc()): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-auto-submit" type="radio" name="brand" value="<?= clean($b['brand']) ?>" id="brand<?= md5($b['brand']) ?>" <?= $brand==$b['brand']?'checked':'' ?>>
                            <label class="form-check-label" for="brand<?= md5($b['brand']) ?>"><?= clean($b['brand']) ?></label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="filters-card">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-sliders-h me-2 text-primary"></i>العروض</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="products.php?filter=new" class="btn btn-sm <?= $filter=='new'?'btn-success':'btn-outline-success' ?>"><i class="fas fa-star me-1"></i>الجديد</a>
                        <a href="products.php?filter=sale" class="btn btn-sm <?= $filter=='sale'?'btn-danger':'btn-outline-danger' ?>"><i class="fas fa-percent me-1"></i>العروض</a>
                        <a href="products.php?filter=featured" class="btn btn-sm <?= $filter=='featured'?'btn-warning text-dark':'btn-outline-warning' ?>"><i class="fas fa-medal me-1"></i>المميزة</a>
                        <?php if($filter||$cat||$search||$brand): ?>
                        <a href="products.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times me-1"></i>مسح الفلاتر</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0"><?= $pageTitle ?></h5>
                    <small class="text-muted"><?= $totalProducts ?> منتج</small>
                    <?php if($search): ?><span class="badge bg-light text-dark border ms-2">نتائج: "<?= $search ?>"</span><?php endif; ?>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <?php if($search): ?>
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm" value="<?= $search ?>" placeholder="ابحث...">
                        <button class="btn btn-primary btn-sm ms-1"><i class="fas fa-search"></i></button>
                    </form>
                    <?php endif; ?>
                    <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()" form="filterForm">
                        <option value="newest"     <?= $sort=='newest'?'selected':'' ?>>الأحدث</option>
                        <option value="price_asc"  <?= $sort=='price_asc'?'selected':'' ?>>السعر: الأقل</option>
                        <option value="price_desc" <?= $sort=='price_desc'?'selected':'' ?>>السعر: الأعلى</option>
                        <option value="rating"     <?= $sort=='rating'?'selected':'' ?>>الأعلى تقييماً</option>
                    </select>
                </div>
            </div>

            <?php if($products->num_rows > 0): ?>
            <div class="row g-4">
                <?php while($p = $products->fetch_assoc()): ?>
                <?php include 'includes/product_card.php'; ?>
                <?php endwhile; ?>
            </div>
            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>">السابق</a></li>
                    <?php endif; ?>
                    <?php for($i=1;$i<=$totalPages;$i++): ?>
                    <li class="page-item <?= $i==$page?'active':'' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    <?php if($page < $totalPages): ?>
                    <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">التالي</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search text-muted" style="font-size:5rem;opacity:.3"></i>
                <h4 class="mt-3 text-muted">لا توجد منتجات</h4>
                <p class="text-muted">لم يتم العثور على منتجات بهذه المعايير</p>
                <a href="products.php" class="btn btn-primary mt-2">عرض جميع المنتجات</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
