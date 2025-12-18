<?php
session_start();
include "../config.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: produk_list.php");
    exit;
}

// ambil data buku
$stmt = $conn->prepare("SELECT * FROM products WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: produk_list.php");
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

        // jika upload gambar baru
        if (!empty($_FILES['gambar']['name'])) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = time() . "_" . rand(100,999) . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../buku/" . $gambar);

            $stmt = $conn->prepare(
                "UPDATE produk 
                 SET judul=?, penulis=?, harga=?, deskripsi=?, gambar=?
                 WHERE id_produk=?"
            );
            $stmt->bind_param("ssissi", $judul, $penulis, $harga, $deskripsi, $gambar, $id);
        } else {
            // tanpa ganti gambar
            $stmt = $conn->prepare(
                "UPDATE products 
                 SET judul=?, penulis=?, harga=?, deskripsi=?
                 WHERE id_produk=?"
            );
            $stmt->bind_param("ssisi", $judul, $penulis, $harga, $deskripsi, $id);
        }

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
<title>Edit Buku</title>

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
}

img.preview {
  width: 90px;
  height: 120px;
  object-fit: cover;
  border-radius: 4px;
  margin-bottom: 10px;
  display: block;
}

button {
  padding: 10px;
  background: #3498db;
  color: #fff;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

button:hover {
  background: #2980b9;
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

  <h2>Edit Buku</h2>

  <?php if ($msg): ?>
    <div class="alert"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">

    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>

    <input type="text" name="penulis" value="<?= htmlspecialchars($data['penulis']) ?>" required>

    <input type="number" name="harga" value="<?= $data['harga'] ?>" required>

    <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

    <?php if ($data['gambar']): ?>
      <img src="../uploads/<?= $data['gambar'] ?>" class="preview">
    <?php endif; ?>

    <input type="file" name="gambar" accept="image/*">

    <button type="submit">Update Buku</button>
  </form>

  <a href="produk_list.php" class="back">← Kembali ke Daftar Buku</a>

</div>

</body>
</html>
