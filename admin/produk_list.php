<?php
session_start();
include "../config.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* PASTIKAN NAMA TABEL BENAR */
$result = $conn->query("SELECT * FROM products ORDER BY id_produk DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Buku</title>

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

h2 {
  margin-bottom: 20px;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

a {
  text-decoration: none;
}

.btn {
  padding: 6px 12px;
  border-radius: 6px;
  color: #fff;
  font-size: 13px;
}

.btn-add { background: #2ecc71; }
.btn-edit { background: #3498db; }
.btn-delete { background: #e74c3c; }

table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
}

th, td {
  padding: 12px;
  border-bottom: 1px solid #ddd;
  text-align: left;
  vertical-align: top;
}

th {
  background: #f0f0f0;
}

tr:hover {
  background: #fafafa;
}

img.thumb {
  width: 60px;
  height: 80px;
  object-fit: cover;
  border-radius: 4px;
}

.desc {
  max-width: 280px;
  font-size: 14px;
  color: #555;
}

/* tombol kembali */
.back {
  display: inline-block;
  margin-top: 20px;
  padding: 8px 14px;
  background: #95a5a6;
  color: #fff;
  border-radius: 6px;
  font-size: 13px;
}

.back:hover {
  background: #7f8c8d;
}
</style>

</head>
<body>

<div class="container">

  <div class="top-bar">
    <h2>Daftar Buku</h2>
    <a href="tambah_produk.php" class="btn btn-add">+ Tambah Buku</a>
  </div>

  <table>
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Harga</th>
      <th>Deskripsi</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php $no=1; while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['penulis']) ?></td>
        <td>Rp <?= number_format($row['harga']) ?></td>
        <td class="desc">
          <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
        </td>
        <td>
          <?php if (!empty($row['gambar'])): ?>
            <img src="../buku/<?= htmlspecialchars($row['gambar']) ?>" class="thumb">
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
        <td>
          <a href="edit_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-edit">Edit</a>
          <a href="hapus_produk.php?id=<?= $row['id_produk'] ?>"
             class="btn btn-delete"
             onclick="return confirm('Hapus buku ini?')">
             Hapus
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="7" style="text-align:center;">Belum ada buku</td>
      </tr>
    <?php endif; ?>
  </table>

  <!-- TOMBOL KEMBALI -->
  <a href="dashboard.php" class="back">← Kembali ke Dashboard</a>

</div>

</body>
</html>
