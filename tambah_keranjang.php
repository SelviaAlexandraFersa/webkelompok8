<?php
session_start();

if (!isset($_POST['id_produk'])) {
    header("Location: katalog.php");
    exit;
}

$id_produk = (int) $_POST['id_produk'];

$itemBaru = [
    'id_produk' => $id_produk,              // 🔥 WAJIB
    'judul'     => $_POST['judul'],
    'penulis'   => $_POST['penulis'],
    'harga'     => (int) $_POST['harga'],
    'qty'       => 1,
    'gambar'    => $_POST['gambar']
];

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Jika produk sudah ada → tambah qty
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if (isset($item['id_produk']) && $item['id_produk'] == $id_produk) {
        $item['qty'] += 1;
        $found = true;
        break;
    }
}

// Jika belum ada → tambah item baru
if (!$found) {
    $_SESSION['cart'][] = $itemBaru;
}

header("Location: keranjang.php");
exit;
