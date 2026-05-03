<?php
$isFav = isFavorite($p['id']);
$icons = ['1'=>'fa-futbol','2'=>'fa-basketball-ball','3'=>'fa-table-tennis','4'=>'fa-swimmer','5'=>'fa-running','6'=>'fa-dumbbell','7'=>'fa-bicycle','8'=>'fa-fist-raised'];
$catIcon = $icons[$p['category_id'] ?? ''] ?? 'fa-box';
?>
<div class="col-sm-6 col-lg-3 fade-in-up">
    <div class="product-card h-100">
        <div class="product-img-wrapper">
            <!-- Badges -->
            <div class="product-badges">
                <?php if($p['is_sale'] && $p['old_price']): $disc = round((1-$p['price']/$p['old_price'])*100); ?>
                <span class="badge badge-sale">-<?= $disc ?>%</span>
                <?php endif; ?>
                <?php if($p['is_new']): ?><span class="badge badge-new">جديد</span><?php endif; ?>
                <?php if($p['is_featured']): ?><span class="badge badge-feat">مميز</span><?php endif; ?>
            </div>
            <!-- Fav Button -->
            <button class="fav-btn <?= $isFav ? 'active' : '' ?>" data-id="<?= $p['id'] ?>">
                <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart <?= $isFav ? 'text-danger' : '' ?>"></i>
            </button>
            <!-- Image -->
            <?php if($p['image'] && file_exists("assets/images/products/" . $p['image'])): ?>
            <img src="assets/images/products/<?= clean($p['image']) ?>" class="card-img-top" alt="<?= clean($p['name_ar'] ?: $p['name']) ?>">
            <?php else: ?>
            <div class="product-img-placeholder">
                <i class="fas <?= $catIcon ?>"></i>
            </div>
            <?php endif; ?>
        </div>
        <div class="card-body d-flex flex-column">
            <div class="brand"><i class="fas fa-tag me-1"></i><?= clean($p['brand'] ?? '') ?></div>
            <h6 class="card-title">
                <a href="product-detail.php?id=<?= $p['id'] ?>" class="text-decoration-none text-dark">
                    <?= clean($p['name_ar'] ?: $p['name']) ?>
                </a>
            </h6>
            <div class="rating-row">
                <?= renderStars($p['avg_rating'] ?? 0) ?>
                <small class="text-muted">(<?= (int)($p['review_count'] ?? 0) ?>)</small>
            </div>
            <div class="price-wrapper mt-auto mb-2">
                <span class="price"><?= number_format($p['price'], 2) ?> <?= CURRENCY ?></span>
                <?php if($p['old_price']): ?>
                <span class="old-price"><?= number_format($p['old_price'], 2) ?></span>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary add-cart-btn flex-grow-1" data-id="<?= $p['id'] ?>">
                    <i class="fas fa-cart-plus me-1"></i>أضف للسلة
                </button>
                <a href="product-detail.php?id=<?= $p['id'] ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-eye"></i>
                </a>
            </div>
        </div>
    </div>
</div>
