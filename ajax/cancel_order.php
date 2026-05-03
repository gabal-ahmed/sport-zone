<?php
require_once '../config/database.php';
if (!isLoggedIn()) redirect('../login.php');
$orderId = (int)($_GET['id'] ?? 0);
$uid     = (int)$_SESSION['user_id'];
if ($orderId) {
    getDB()->query("UPDATE orders SET status='cancelled' WHERE id=$orderId AND user_id=$uid AND status='pending'");
}
redirect('../orders.php');
