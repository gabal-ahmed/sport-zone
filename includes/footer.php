<footer class="footer bg-dark text-white mt-5 pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <i class="fas fa-running text-primary fs-2 me-2"></i>
                    <span class="fs-3 fw-bold"><?= SITE_NAME ?></span>
                </div>
                <p class="text-muted">متجرك الأول للأدوات الرياضية عالية الجودة. نقدم أفضل المنتجات من أشهر الماركات العالمية بأسعار تنافسية.</p>
                <div class="social-links mt-3">
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3 text-primary">روابط سريعة</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= SITE_URL ?>">الرئيسية</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php">المنتجات</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php">عن المتجر</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">تواصل معنا</a></li>
                    <?php if(isLoggedIn()): ?>
                    <li><a href="<?= SITE_URL ?>/orders.php">طلباتي</a></li>
                    <li><a href="<?= SITE_URL ?>/favorites.php">المفضلة</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-primary">التصنيفات</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= SITE_URL ?>/products.php?cat=1"><i class="fas fa-futbol me-2 text-primary"></i>كرة القدم</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?cat=2"><i class="fas fa-basketball-ball me-2 text-primary"></i>كرة السلة</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?cat=3"><i class="fas fa-table-tennis me-2 text-primary"></i>التنس</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?cat=5"><i class="fas fa-running me-2 text-primary"></i>الجري</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?cat=6"><i class="fas fa-dumbbell me-2 text-primary"></i>الجيم واللياقة</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?cat=8"><i class="fas fa-fist-raised me-2 text-primary"></i>الملاكمة</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-primary">تواصل معنا</h6>
                <ul class="list-unstyled contact-info">
                    <li><i class="fas fa-map-marker-alt text-primary me-2"></i>القاهرة، مصر</li>
                    <li><i class="fas fa-phone text-primary me-2"></i>01000000000+</li>
                    <li><i class="fas fa-envelope text-primary me-2"></i>info@sportzone.com</li>
                    <li><i class="fas fa-clock text-primary me-2"></i>السبت - الخميس: 9ص - 10م</li>
                </ul>
                <div class="mt-3">
                    <h6 class="fw-bold text-primary mb-2">النشرة البريدية</h6>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="بريدك الإلكتروني">
                        <button class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="row align-items-center pb-4">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <small class="text-muted">© <?= date('Y') ?> <?= SITE_NAME ?> - جميع الحقوق محفوظة</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <img src="<?= SITE_URL ?>/assets/images/payment-methods.png" alt="Payment Methods" height="30" onerror="this.style.display='none'">
                <div class="d-inline-flex gap-2 align-items-center">
                    <i class="fab fa-cc-visa fs-4 text-muted"></i>
                    <i class="fab fa-cc-mastercard fs-4 text-muted"></i>
                    <i class="fab fa-cc-paypal fs-4 text-muted"></i>
                    <i class="fas fa-money-bill-wave fs-5 text-muted"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="backToTop" class="btn btn-primary rounded-circle" style="position:fixed;bottom:30px;left:30px;display:none;z-index:999;width:45px;height:45px;">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="liveToast" class="toast align-items-center text-white border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
