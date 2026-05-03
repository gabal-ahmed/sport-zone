// ============================================
// Sport Zone - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Toast Helper ----
    window.showToast = function (msg, type = 'success') {
        const toast = document.getElementById('liveToast');
        const msgEl = document.getElementById('toastMessage');
        if (!toast || !msgEl) return;
        toast.className = 'toast align-items-center text-white border-0 bg-' + type;
        msgEl.textContent = msg;
        const bsToast = bootstrap.Toast.getOrCreateInstance(toast, { delay: 3000 });
        bsToast.show();
    };

    // ---- Back to Top ----
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.style.display = window.scrollY > 300 ? 'flex' : 'none';
        });
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // ---- Add to Cart ----
    document.querySelectorAll('.add-cart-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const qty = document.getElementById('qty_' + productId)?.value || 1;
            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&qty=${qty}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartBadge(data.cart_count);
                } else {
                    showToast(data.message, 'danger');
                    if (data.redirect) window.location.href = data.redirect;
                }
            })
            .catch(() => showToast('حدث خطأ، حاول مرة أخرى', 'danger'));
        });
    });

    // ---- Add to Favorites ----
    document.querySelectorAll('.fav-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const productId = this.dataset.id;
            fetch('ajax/toggle_favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, data.added ? 'success' : 'warning');
                    this.classList.toggle('active', data.added);
                    const icon = this.querySelector('i');
                    if (icon) icon.className = data.added ? 'fas fa-heart' : 'far fa-heart';
                    updateFavBadge(data.fav_count);
                } else {
                    showToast(data.message, 'danger');
                    if (data.redirect) window.location.href = data.redirect;
                }
            })
            .catch(() => showToast('حدث خطأ، حاول مرة أخرى', 'danger'));
        });
    });

    // ---- Cart Badge Update ----
    function updateCartBadge(count) {
        document.querySelectorAll('.cart-badge').forEach(el => {
            el.textContent = count;
            el.style.display = count > 0 ? 'inline' : 'none';
        });
    }

    // ---- Fav Badge Update ----
    function updateFavBadge(count) {
        document.querySelectorAll('.fav-badge').forEach(el => {
            el.textContent = count;
            el.style.display = count > 0 ? 'inline' : 'none';
        });
    }

    // ---- Cart Quantity Controls ----
    document.querySelectorAll('.qty-plus').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.previousElementSibling;
            input.value = parseInt(input.value || 1) + 1;
            if (this.dataset.auto) updateCartItem(input);
        });
    });
    document.querySelectorAll('.qty-minus').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.nextElementSibling;
            const val = parseInt(input.value || 1);
            if (val > 1) { input.value = val - 1; if (this.dataset.auto) updateCartItem(input); }
        });
    });

    function updateCartItem(input) {
        const cartId = input.dataset.cartId;
        const qty = input.value;
        fetch('ajax/update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `cart_id=${cartId}&qty=${qty}`
        })
        .then(r => r.json())
        .then(data => { if (data.success) location.reload(); });
    }

    // ---- Star Rating ----
    const stars = document.querySelectorAll('.star-rating i');
    const ratingInput = document.getElementById('ratingInput');
    if (stars.length && ratingInput) {
        stars.forEach((star, i) => {
            star.addEventListener('mouseover', () => highlightStars(i));
            star.addEventListener('mouseleave', () => highlightStars(parseInt(ratingInput.value) - 1));
            star.addEventListener('click', () => {
                ratingInput.value = i + 1;
                highlightStars(i);
            });
        });

        function highlightStars(index) {
            stars.forEach((s, i) => {
                s.className = i <= index ? 'fas fa-star' : 'far fa-star';
            });
        }

        if (ratingInput.value) highlightStars(parseInt(ratingInput.value) - 1);
    }

    // ---- Product Image Gallery ----
    document.querySelectorAll('.thumbnail-img').forEach(thumb => {
        thumb.addEventListener('click', function () {
            const mainImg = document.getElementById('mainProductImg');
            if (mainImg) mainImg.src = this.src;
            document.querySelectorAll('.thumbnail-img').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // ---- Price Range Filter ----
    const priceRange = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    if (priceRange && priceDisplay) {
        priceRange.addEventListener('input', function () {
            priceDisplay.textContent = parseInt(this.value).toLocaleString('ar-EG') + ' ج.م';
        });
    }

    // ---- Product Filter Form Auto Submit ----
    document.querySelectorAll('.filter-auto-submit').forEach(el => {
        el.addEventListener('change', function () {
            this.closest('form').submit();
        });
    });

    // ---- Confirm Delete ----
    document.querySelectorAll('.confirm-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('هل أنت متأكد من حذف هذا العنصر؟')) e.preventDefault();
        });
    });

    // ---- Checkout Form Validation ----
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (e) {
            if (!this.checkValidity()) { e.preventDefault(); this.classList.add('was-validated'); }
        });
    }

    // ---- Copy Coupon ----
    document.querySelectorAll('.copy-coupon').forEach(btn => {
        btn.addEventListener('click', function () {
            navigator.clipboard.writeText(this.dataset.code).then(() => showToast('تم نسخ الكود!', 'success'));
        });
    });

    // ---- Password Toggle ----
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            if (!input) return;
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            this.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
        });
    });

    // ---- Smooth Scroll ----
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
        });
    });

});
