<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success'=>false,'message'=>'يجب تسجيل الدخول أولاً','redirect'=>SITE_URL.'/login.php']);
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
$qty       = max(1, (int)($_POST['qty'] ?? 1));

if (!$productId) {
    echo json_encode(['success'=>false,'message'=>'منتج غير صالح']);
    exit;
}

$db  = getDB();
$uid = (int)$_SESSION['user_id'];

// Check stock
$product = $db->query("SELECT stock FROM products WHERE id=$productId")->fetch_assoc();
if (!$product || $product['stock'] < 1) {
    echo json_encode(['success'=>false,'message'=>'المنتج غير متوفر في المخزون']);
    exit;
}

// Check if already in cart
$existing = $db->query("SELECT id, quantity FROM cart WHERE user_id=$uid AND product_id=$productId")->fetch_assoc();

if ($existing) {
    $newQty = min($existing['quantity'] + $qty, $product['stock']);
    $db->query("UPDATE cart SET quantity=$newQty WHERE id={$existing['id']}");
} else {
    $db->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $productId, $qty)");
}

$cartCount = getCartCount();
echo json_encode(['success'=>true,'message'=>'تم إضافة المنتج للسلة','cart_count'=>$cartCount]);
