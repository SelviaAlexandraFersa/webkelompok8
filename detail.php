<?php
// detail.php
include "config.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'ID tidak valid']);
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT id, judul, penulis, harga, gambar, deskripsi FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();

if (!$book) {
    echo json_encode(['error' => 'Buku tidak ditemukan']);
    exit;
}

// kirim json
echo json_encode($book);
