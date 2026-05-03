<?php
require_once 'config/database.php';
$pageTitle = 'تواصل معنا';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($_POST['name']    ?? '');
    $email   = clean($_POST['email']   ?? '');
    $subject = clean($_POST['subject'] ?? '');
    $message = clean($_POST['message'] ?? '');

    if (!$name || !$email || !$subject || !$message) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صحيح';
    } else {
        $success = 'شكراً على تواصلك! سنرد عليك في أقرب وقت ممكن.';
    }
}

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);padding:60px 0;color:white;text-align:center">
    <div class="container">
        <h1 class="display-5 fw-black mb-2">تواصل معنا</h1>
        <p class="text-white-50">نحن هنا للمساعدة - أرسل لنا رسالتك</p>
    </div>
</div>

<div class="breadcrumb-wrapper">
    <div class="container">
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
            <li class="breadcrumb-item active">تواصل معنا</li>
        </ol></nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-5">
        <!-- Info -->
        <div class="col-lg-4">
            <h3 class="section-title">معلومات التواصل</h3>

            <?php
            $info = [
                ['icon'=>'fas fa-map-marker-alt','color'=>'primary','title'=>'العنوان','value'=>'القاهرة، شارع الرياضة، مجمع Sport Zone'],
                ['icon'=>'fas fa-phone','color'=>'success','title'=>'الهاتف','value'=>'+20 100 000 0000'],
                ['icon'=>'fas fa-envelope','color'=>'warning','title'=>'البريد الإلكتروني','value'=>'info@sportzone.com'],
                ['icon'=>'fas fa-clock','color'=>'info','title'=>'ساعات العمل','value'=>'السبت - الخميس: 9ص - 10م'],
                ['icon'=>'fab fa-whatsapp','color'=>'success','title'=>'واتساب','value'=>'+20 100 000 0000'],
            ];
            foreach($info as $i): ?>
            <div class="d-flex align-items-start gap-3 mb-4">
                <div class="bg-<?= $i['color'] ?> bg-opacity-10 rounded-3 p-3 text-<?= $i['color'] ?>">
                    <i class="<?= $i['icon'] ?> fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold"><?= $i['title'] ?></div>
                    <div class="text-muted"><?= $i['value'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="mt-4">
                <h6 class="fw-bold mb-3">تابعنا على السوشيال ميديا</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-primary btn-sm rounded-circle" style="width:40px;height:40px"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-danger btn-sm rounded-circle" style="width:40px;height:40px"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-info btn-sm rounded-circle" style="width:40px;height:40px"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-danger btn-sm rounded-circle" style="width:40px;height:40px"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="col-lg-8">
            <div class="bg-white rounded-4 p-5 shadow-sm">
                <h3 class="fw-bold mb-4">أرسل رسالة</h3>

                <?php if($success): ?>
                <div class="alert alert-success rounded-3"><?= $success ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                <div class="alert alert-danger rounded-3"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= clean($_POST['name']??'') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= clean($_POST['email']??'') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control" value="<?= clean($_POST['phone']??'') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الموضوع <span class="text-danger">*</span></label>
                            <select name="subject" class="form-select" required>
                                <option value="">اختر الموضوع</option>
                                <option value="order" <?= ($_POST['subject']??'')=='order'?'selected':'' ?>>استفسار عن طلب</option>
                                <option value="product" <?= ($_POST['subject']??'')=='product'?'selected':'' ?>>استفسار عن منتج</option>
                                <option value="return" <?= ($_POST['subject']??'')=='return'?'selected':'' ?>>طلب إرجاع/استبدال</option>
                                <option value="complaint" <?= ($_POST['subject']??'')=='complaint'?'selected':'' ?>>شكوى</option>
                                <option value="other" <?= ($_POST['subject']??'')=='other'?'selected':'' ?>>أخرى</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">رسالتك <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="6" placeholder="اكتب رسالتك هنا..." required><?= clean($_POST['message']??'') ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">
                                <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Map placeholder -->
    <div class="map-placeholder mt-5">
        <div class="text-center">
            <i class="fas fa-map-marked-alt d-block mb-3" style="font-size:4rem;color:#667eea88"></i>
            <p class="text-muted">خريطة موقعنا</p>
            <small class="text-muted">(ستُضاف هنا خريطة Google Maps)</small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
