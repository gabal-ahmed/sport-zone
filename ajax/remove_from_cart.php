<?php
require_once '../config/database.php';
if (!isLoggedIn()) redirect('../login.php');
$cartId = (int)($_GET['cart_id'] ?? 0);
$uid    = (int)$_SESSION['user_id'];
if ($cartId) getDB()->query("DELETE FROM cart WHERE id=$cartId AND user_id=$uid");
redirect('../cart.php');
