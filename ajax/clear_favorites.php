<?php
require_once '../config/database.php';
if (!isLoggedIn()) redirect('../login.php');
$uid = (int)$_SESSION['user_id'];
getDB()->query("DELETE FROM favorites WHERE user_id=$uid");
redirect('../favorites.php');
