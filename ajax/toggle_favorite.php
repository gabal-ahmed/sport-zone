<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success'=>false,'message'=>'يجب تسجيل الدخول أولاً','redirect'=>SITE_URL.'/login.php']);
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
if (!$productId) { echo json_encode(['success'=>false,'message'=>'منتج غير صالح']); exit; }

$db  = getDB();
$uid = (int)$_SESSION['user_id'];

$existing = $db->query("SELECT id FROM favorites WHERE user_id=$uid AND product_id=$productId")->fetch_assoc();

if ($existing) {
    $db->query("DELETE FROM favorites WHERE user_id=$uid AND product_id=$productId");
    $added = false;
    $msg   = 'تم الإزالة من المفضلة';
} else {
    $db->query("INSERT INTO favorites (user_id, product_id) VALUES ($uid, $productId)");
    $added = true;
    $msg   = 'تم الإضافة للمفضلة';
}

$favCount = getFavCount();
echo json_encode(['success'=>true,'message'=>$msg,'added'=>$added,'fav_count'=>$favCount]);
