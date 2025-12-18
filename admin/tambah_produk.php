<?php
session_start();
include "../config.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $harga = (int)$_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);

    if ($judul === "" || $penulis === "" || $harga <= 0) {
        $msg = "Judul, penulis, dan harga wajib diisi.";
    } else {

        $gambar = "";
        if (!empty($_FILES['gambar']['name'])) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = time() . "_" . rand(100,999) . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../buku/" . $gambar);
        }

        $stmt = $conn->prepare(
            "INSERT INTO products (judul, penulis, harga, deskripsi, gambar)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssiss", $judul, $penulis, $harga, $deskripsi, $gambar);
        $stmt->execute();

        header("Location: produk_list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Buku</title>

<style>
* {
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body {
  background: #f4f6f8;
  margin: 0;
}

.container {
  padding: 30px;
}

form {
  background: #fff;
  padding: 25px;
  width: 450px;
  border-radius: 8px;
}

h2 {
  margin-bottom: 20px;
}

input, textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
}

textarea {
  height: 120px;
  resize: vertical;
}

button {
  padding: 10px;
  background: #2ecc71;
  color: #fff;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

button:hover {
  background: #27ae60;
}

.back {
  display: inline-block;
  margin-top: 15px;
  color: #3498db;
  text-decoration: none;
}

.alert {
  background: #f8d7da;
  color: #842029;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 15px;
}
</style>

</head>
<body>

<div class="container">

  <h2>Tambah Buku</h2>

  <?php if ($msg): ?>
    <div class="alert"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">

    <input type="text" name="judul" placeholder="Judul Buku" required>

    <input type="text" name="penulis" placeholder="Penulis" required>

    <input type="number" name="harga" placeholder="Harga" required>

    <textarea name="deskripsi" placeholder="Deskripsi Buku"></textarea>

    <input type="file" name="gambar" accept="image/*">

    <button type="submit">Simpan Buku</button>
  </form>

  <a href="produk_list.php" class="back">← Kembali ke Daftar Buku</a>

</div>

</body>
</html>
