<?php
session_start();
include "config.php";

if (!isset($_SESSION['logged_in']) || !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];

if (!isset($_FILES['foto'])) {
    header("Location: edit_profil.php");
    exit;
}

$allowed = ['jpg', 'jpeg', 'png'];
$namaFile = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    die("Format foto harus JPG / PNG");
}

// Ambil foto lama
$stmt = $conn->prepare("SELECT foto FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Hapus foto lama (kecuali default)
if (!empty($user['foto']) && $user['foto'] !== 'default.png') {
    $old = "uploads/" . $user['foto'];
    if (file_exists($old)) {
        unlink($old);
    }
}

// Simpan foto baru
$namaBaru = uniqid("user_") . "." . $ext;
move_uploaded_file($tmp, "uploads/" . $namaBaru);

// Update database
$stmt = $conn->prepare("UPDATE users SET foto = ? WHERE email = ?");
$stmt->bind_param("ss", $namaBaru, $email);
$stmt->execute();

header("Location: profil.php");
exit;
