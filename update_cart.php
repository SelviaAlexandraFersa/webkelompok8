<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: keranjang.php"); exit; }
$index = isset($_POST['index']) ? (int)$_POST['index'] : -1;
$qty = isset($_POST['qty']) ? max(1,(int)$_POST['qty']) : 1;

if (isset($_SESSION['cart'][$index])) {
    $_SESSION['cart'][$index]['qty'] = $qty;
}
header("Location: keranjang.php");
exit;
