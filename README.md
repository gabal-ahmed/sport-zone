# 🏋️ Sport Zone - متجر الأدوات الرياضية

<div align="center">

![Sport Zone](https://img.shields.io/badge/Sport%20Zone-متجر%20رياضي-blue?style=for-the-badge&logo=shopping-cart)
![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**متجر إلكتروني متكامل لبيع الأدوات الرياضية مبني بـ PHP و MySQL و Bootstrap 5**

[🚀 عرض حي](#) • [📸 صور المشروع](#screenshots) • [⚙️ طريقة التشغيل](#installation)

</div>

---

## 📋 محتويات الـ README

- [مميزات المشروع](#features)
- [التقنيات المستخدمة](#tech-stack)
- [هيكل الملفات](#structure)
- [طريقة التشغيل](#installation)
- [بيانات الدخول](#credentials)
- [صور المشروع](#screenshots)

---

## ✨ مميزات المشروع <a name="features"></a>

### 👤 للمستخدم
- ✅ تسجيل حساب جديد وتسجيل الدخول
- ✅ تصفح المنتجات مع فلترة متقدمة (تصنيف، سعر، ماركة)
- ✅ البحث عن المنتجات
- ✅ صفحة تفاصيل المنتج مع معرض صور
- ✅ نظام تقييم ومراجعات بالنجوم (1-5)
- ✅ سلة التسوق مع تحديث الكمية
- ✅ قائمة المفضلة (Wishlist)
- ✅ إتمام الطلب مع اختيار طريقة الدفع
- ✅ تتبع حالة الطلبات مع خطوات مرئية
- ✅ الملف الشخصي وتغيير كلمة المرور
- ✅ شحن مجاني عند الطلبات فوق 500 ج.م

### 🔧 للأدمن (لوحة التحكم)
- ✅ داشبورد بإحصاءات المبيعات والطلبات
- ✅ إدارة المنتجات (إضافة / تعديل / حذف)
- ✅ رفع صور المنتجات
- ✅ إدارة الطلبات وتحديث حالتها
- ✅ إدارة المستخدمين
- ✅ إدارة التصنيفات

### 💡 تقني
- ✅ تصميم RTL عربي كامل
- ✅ متجاوب مع جميع الشاشات (Responsive)
- ✅ AJAX لإضافة السلة والمفضلة بدون reload
- ✅ Toast Notifications
- ✅ حماية ضد XSS و SQL Injection
- ✅ نظام جلسات آمن

---

## 🛠️ التقنيات المستخدمة <a name="tech-stack"></a>

| التقنية | الإصدار | الاستخدام |
|---------|---------|-----------|
| PHP | 8.x | Backend / Server-side logic |
| MySQL | 8.x | قاعدة البيانات |
| Bootstrap | 5.3 RTL | التصميم المتجاوب |
| Font Awesome | 6.4 | الأيقونات |
| jQuery / Vanilla JS | ES6+ | التفاعلية و AJAX |
| Google Fonts (Cairo) | - | الخط العربي |

---

## 📁 هيكل الملفات <a name="structure"></a>

```
shop/
├── 📄 index.php              # الصفحة الرئيسية
├── 📄 products.php           # قائمة المنتجات مع فلترة
├── 📄 product-detail.php     # تفاصيل المنتج والتقييمات
├── 📄 login.php              # تسجيل الدخول
├── 📄 signup.php             # إنشاء حساب
├── 📄 cart.php               # سلة التسوق
├── 📄 checkout.php           # إتمام الطلب
├── 📄 favorites.php          # المفضلة
├── 📄 orders.php             # طلباتي
├── 📄 profile.php            # الملف الشخصي
├── 📄 about.php              # عن المتجر
├── 📄 contact.php            # تواصل معنا
│
├── 📁 config/
│   └── database.php          # إعدادات DB + Helper Functions
│
├── 📁 includes/
│   ├── header.php            # رأس الصفحة
│   ├── navbar.php            # شريط التنقل
│   ├── footer.php            # تذييل الصفحة
│   └── product_card.php      # كارد المنتج المشترك
│
├── 📁 auth/
│   └── logout.php            # تسجيل الخروج
│
├── 📁 ajax/
│   ├── add_to_cart.php       # إضافة للسلة (AJAX)
│   ├── toggle_favorite.php   # إضافة/إزالة المفضلة (AJAX)
│   ├── update_cart.php       # تحديث كمية السلة
│   ├── remove_from_cart.php  # حذف من السلة
│   ├── clear_cart.php        # إفراغ السلة
│   ├── clear_favorites.php   # مسح المفضلة
│   └── cancel_order.php      # إلغاء طلب
│
├── 📁 admin/
│   ├── index.php             # داشبورد الأدمن
│   ├── products.php          # إدارة المنتجات
│   ├── add_product.php       # إضافة منتج
│   ├── edit_product.php      # تعديل منتج
│   ├── orders.php            # إدارة الطلبات
│   ├── users.php             # إدارة المستخدمين
│   ├── categories.php        # إدارة التصنيفات
│   └── includes/
│       ├── admin_header.php
│       └── admin_footer.php
│
├── 📁 assets/
│   ├── css/style.css         # الـ CSS المخصص
│   ├── js/main.js            # الـ JavaScript
│   └── images/products/      # صور المنتجات
│
└── 📁 database/
    └── sports_store.sql      # ملف قاعدة البيانات
```

---

## ⚙️ طريقة التشغيل <a name="installation"></a>

### المتطلبات الأساسية

قبل ما تبدأ، تأكد إن عندك:

- [XAMPP](https://www.apachefriends.org/) أو [WAMP](https://www.wampserver.com/) مثبّت
- PHP نسخة 7.4 أو أحدث
- MySQL نسخة 5.7 أو أحدث
- متصفح حديث (Chrome / Firefox / Edge)

---

### 🔽 الخطوة 1: تحميل المشروع

**الطريقة الأولى - عن طريق Git:**
```bash
git clone https://github.com/gabal-ahmed/sport-zone.git
```

**الطريقة الثانية - تحميل مباشر:**
1. اضغط الزر الأخضر **Code** في أعلى الصفحة
2. اختر **Download ZIP**
3. فك الضغط

---

### 📂 الخطوة 2: نقل المشروع

**XAMPP:**
```
C:\xampp\htdocs\shop\
```

**WAMP:**
```
C:\wamp64\www\shop\
```

> ⚠️ تأكد إن اسم المجلد هو `shop` بالظبط

---

### 🗄️ الخطوة 3: إنشاء قاعدة البيانات

1. افتح المتصفح واكتب:
   ```
   http://localhost/phpmyadmin
   ```

2. من القائمة الجانبية اضغط **New** لإنشاء قاعدة بيانات جديدة

3. اكتب الاسم: `sports_store` ثم اضغط **Create**

4. بعد ما تتفتح قاعدة البيانات، اضغط على تبويب **Import** من الأعلى

5. اضغط **Choose File** واختار الملف:
   ```
   shop/database/sports_store.sql
   ```

6. اضغط **Import** في الأسفل

7. لو ظهرت رسالة **Import has been successfully finished** → تمام ✅

---

### ⚙️ الخطوة 4: ضبط الإعدادات

افتح الملف `config/database.php` وعدّل البيانات دي:

```php
define('DB_HOST', 'localhost');   // ← مش بيتغير عادةً
define('DB_USER', 'root');        // ← اسم مستخدم MySQL (الافتراضي: root)
define('DB_PASS', '');            // ← كلمة مرور MySQL (الافتراضي: فارغة)
define('DB_NAME', 'sports_store');// ← اسم قاعدة البيانات
define('SITE_URL', 'http://localhost/shop'); // ← غيّر shop لو سميت المجلد بشكل تاني
```

> 💡 لو بتستخدم XAMPP الافتراضي مش هتحتاج تغير أي حاجة

---

### ▶️ الخطوة 5: تشغيل المشروع

1. افتح **XAMPP Control Panel**
2. اشغّل **Apache** و **MySQL**
3. افتح المتصفح واكتب:
   ```
   http://localhost/shop
   ```

🎉 **المشروع شغال!**

---

## 🔑 بيانات الدخول <a name="credentials"></a>

### حساب الأدمن
| البيان | القيمة |
|--------|--------|
| البريد الإلكتروني | `admin@sportsstore.com` |
| كلمة المرور | `password` |
| لوحة التحكم | `http://localhost/shop/admin/` |

### إنشاء حساب مستخدم
- اذهب إلى `http://localhost/shop/signup.php`
- سجّل بأي بيانات

---

## 🗃️ جداول قاعدة البيانات

| الجدول | الوصف |
|--------|-------|
| `users` | بيانات المستخدمين |
| `categories` | تصنيفات المنتجات (8 تصنيفات) |
| `products` | المنتجات (16 منتج تجريبي) |
| `reviews` | التقييمات والمراجعات |
| `favorites` | المفضلة لكل مستخدم |
| `cart` | سلة التسوق |
| `orders` | الطلبات |
| `order_items` | تفاصيل عناصر كل طلب |

---

## 📸 صور المشروع <a name="screenshots"></a>

> قريباً سيتم إضافة صور للمشروع

---

## 🤝 المساهمة

المساهمات مرحب بها! افتح Issue أو ابعت Pull Request.

---

## 📄 الرخصة

هذا المشروع مرخص تحت [MIT License](LICENSE).

---

<div align="center">
صُنع بـ ❤️ لمحبي الرياضة
</div>
