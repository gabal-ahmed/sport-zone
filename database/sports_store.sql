-- =============================================
-- Sports Store Database
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS sports_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sports_store;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255) DEFAULT 'default.png',
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100),
    icon VARCHAR(100),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    name VARCHAR(200) NOT NULL,
    name_ar VARCHAR(200),
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) DEFAULT 'default-product.jpg',
    images TEXT,
    brand VARCHAR(100),
    sku VARCHAR(100) UNIQUE,
    is_featured TINYINT(1) DEFAULT 0,
    is_new TINYINT(1) DEFAULT 0,
    is_sale TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews / Ratings Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Favorites (Wishlist) Table
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cash_on_delivery',
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT DEFAULT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- Sample Data
-- =============================================

-- Admin User (password: password)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@sportsstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Categories
INSERT INTO categories (name, name_ar, icon) VALUES
('Football',    'كرة القدم',     'fas fa-futbol'),
('Basketball',  'كرة السلة',     'fas fa-basketball-ball'),
('Tennis',      'التنس',         'fas fa-table-tennis'),
('Swimming',    'السباحة',       'fas fa-swimmer'),
('Running',     'الجري',         'fas fa-running'),
('Gym',         'الجيم واللياقة','fas fa-dumbbell'),
('Cycling',     'الدراجات',      'fas fa-bicycle'),
('Boxing',      'الملاكمة',      'fas fa-fist-raised');

-- Products
INSERT INTO products (category_id, name, name_ar, description, price, old_price, stock, brand, sku, is_featured, is_new, is_sale) VALUES
(1,'Professional Football','كرة قدم احترافية','كرة قدم احترافية مناسبة للملاعب والتدريبات عالية المستوى.',299.99,399.99,50,'Nike','NK-FB-001',1,0,1),
(1,'Football Cleats','حذاء كرة قدم','حذاء كرة قدم خفيف الوزن مع نعال مثبتة.',499.99,NULL,30,'Adidas','AD-FC-001',1,1,0),
(1,'Football Jersey','قميص كرة قدم','قميص رياضي مصنوع من قماش DryFit.',199.99,249.99,100,'Nike','NK-FJ-001',0,0,1),
(2,'Basketball','كرة السلة','كرة سلة رسمية المقاس.',349.99,NULL,40,'Spalding','SP-BB-001',1,0,0),
(2,'Basketball Shoes','حذاء كرة السلة','حذاء يوفر دعماً ممتازاً للكاحل.',599.99,750.00,25,'Jordan','JD-BS-001',1,1,1),
(3,'Tennis Racket','مضرب تنس','مضرب تنس احترافي من الكربون الخفيف.',459.99,NULL,35,'Wilson','WL-TR-001',0,1,0),
(3,'Tennis Balls Pack','كرات تنس','علبة تحتوي على 4 كرات تنس معتمدة.',89.99,110.00,200,'Wilson','WL-TB-001',0,0,1),
(4,'Swimming Goggles','نظارة سباحة','نظارة مضادة للضباب مع حماية UV.',149.99,NULL,60,'Speedo','SP-SG-001',0,0,0),
(4,'Swimming Cap','طاقية سباحة','طاقية سيليكون لا تؤذي الشعر.',59.99,79.99,150,'Speedo','SP-SC-001',0,0,1),
(5,'Running Shoes','حذاء الجري','حذاء جري خفيف مع نعل هوائي.',649.99,799.99,45,'Nike','NK-RS-001',1,0,1),
(5,'Running Shorts','شورت الجري','شورت جري خفيف سريع التجفيف.',129.99,NULL,80,'Under Armour','UA-RS-001',0,1,0),
(6,'Dumbbells Set','طقم دمبلز','طقم دمبلز مطلية بالمطاط من 2 إلى 20 كيلو.',899.99,1200.00,20,'PowerBlock','PB-DB-001',1,0,1),
(6,'Yoga Mat','حصيرة يوغا','حصيرة مضادة للانزلاق بسماكة 6mm.',199.99,NULL,90,'Manduka','MD-YM-001',0,1,0),
(7,'Bike Helmet','خوذة دراجة','خوذة خفيفة مع تهوية ممتازة.',399.99,499.99,30,'Bell','BL-MH-001',0,0,1),
(8,'Boxing Gloves','قفازات ملاكمة','قفازات مصنوعة من الجلد الحقيقي.',349.99,NULL,40,'Everlast','EV-BG-001',1,1,0),
(8,'Punching Bag','كيس الملاكمة','كيس ملاكمة معلق وزن 40 كيلو.',799.99,999.99,15,'Everlast','EV-PB-001',0,0,1);
