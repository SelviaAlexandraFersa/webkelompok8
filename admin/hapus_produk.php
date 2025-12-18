<?php
session_start();
include "../config.php";

// Cek login & role admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID produk
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: produk_list.php");
    exit;
}

// Ambil data gambar (jika mau dihapus juga)
$stmt = $conn->prepare("SELECT gambar FROM products WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

// Hapus produk dari database
$stmt = $conn->prepare("DELETE FROM products WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Hapus file gambar (optional tapi disarankan)
if ($data && !empty($data['gambar'])) {
    $file = "buku/" . $data['gambar'];
    if (file_exists($file)) {
        unlink($file);
    }
}

// Kembali ke list produk
header("Location: produk_list.php");
exit;
