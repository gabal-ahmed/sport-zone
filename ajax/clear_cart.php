<?php
require_once '../config/database.php';
if (!isLoggedIn()) redirect('../login.php');
$uid = (int)$_SESSION['user_id'];
getDB()->query("DELETE FROM cart WHERE user_id=$uid");
redirect('../cart.php');
