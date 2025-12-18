<?php
session_start();

if (!isset($_POST['index'])) {
    header("Location: keranjang.php");
    exit();
}

$index = (int) $_POST['index'];

if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);

    // rapikan index
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: keranjang.php");
exit();
