<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['success'=>false]); exit; }

$cartId = (int)($_POST['cart_id'] ?? 0);
$qty    = max(1, (int)($_POST['qty'] ?? 1));
$uid    = (int)$_SESSION['user_id'];
$db     = getDB();

// Verify ownership & stock
$cart = $db->query("SELECT c.id, p.stock FROM cart c JOIN products p ON c.product_id=p.id WHERE c.id=$cartId AND c.user_id=$uid")->fetch_assoc();
if (!$cart) { echo json_encode(['success'=>false]); exit; }

$qty = min($qty, $cart['stock']);
$db->query("UPDATE cart SET quantity=$qty WHERE id=$cartId");
echo json_encode(['success'=>true]);
