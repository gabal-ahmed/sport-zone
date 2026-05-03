<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sports_store');
define('SITE_NAME', 'Sport Zone');
define('SITE_URL', 'http://localhost/shop');
define('CURRENCY', 'ج.م');

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="text-align:center;padding:50px;font-family:sans-serif;"><h2 style="color:red;">خطأ في الاتصال بقاعدة البيانات</h2><p>' . $conn->connect_error . '</p></div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $id = (int)$_SESSION['user_id'];
    $r = $db->query("SELECT * FROM users WHERE id = $id");
    return $r ? $r->fetch_assoc() : null;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function clean($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function getCartCount() {
    if (!isLoggedIn()) return 0;
    $db = getDB();
    $uid = (int)$_SESSION['user_id'];
    $r = $db->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $row = $r->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

function getFavCount() {
    if (!isLoggedIn()) return 0;
    $db = getDB();
    $uid = (int)$_SESSION['user_id'];
    $r = $db->query("SELECT COUNT(*) as total FROM favorites WHERE user_id = $uid");
    $row = $r->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

function getProductRating($product_id) {
    $db = getDB();
    $pid = (int)$product_id;
    $r = $db->query("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = $pid");
    return $r->fetch_assoc();
}

function isFavorite($product_id) {
    if (!isLoggedIn()) return false;
    $db = getDB();
    $uid = (int)$_SESSION['user_id'];
    $pid = (int)$product_id;
    $r = $db->query("SELECT id FROM favorites WHERE user_id=$uid AND product_id=$pid");
    return $r->num_rows > 0;
}

function renderStars($rating) {
    $rating = round($rating * 2) / 2;
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) $html .= '<i class="fas fa-star text-warning"></i>';
        elseif ($i - 0.5 == $rating) $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
        else $html .= '<i class="far fa-star text-warning"></i>';
    }
    return $html;
}
