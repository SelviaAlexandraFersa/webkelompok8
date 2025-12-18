<?php
session_start();
include "config.php";

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// Ambil semua pesanan user
$orders = $conn->prepare(
    "SELECT * FROM orders 
     WHERE id_user = ? 
     ORDER BY created_at DESC"
);
$orders->bind_param("i", $id_user);
$orders->execute();
$result = $orders->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<link rel="stylesheet" href="style.css">
<style>
body { 
  font-family: Arial; 
  background: linear-gradient(135deg, #e0ecff, #f4f6fb);
}

.container { 
  max-width: 800px; 
  margin: 40px auto; 
}

h2{
  color:#1e3a8a;
  text-align:center;
  margin-bottom:30px;
}

.order-box {
  background: linear-gradient(145deg, #ffffff, #f0f6ff);
  padding: 20px;
  border-radius: 14px;
  margin-bottom: 22px;
  box-shadow: 0 10px 30px rgba(37,99,235,.15);
  border-left: 6px solid #2563eb;
}

.order-box p{
  margin:6px 0;
}

.order-box h4{
  margin-top:15px;
  color:#1e40af;
}

.order-box ul{
  padding-left:20px;
}

.order-box li{
  margin-bottom:6px;
  color:#1e3a8a;
}

/* STATUS */
.status { 
  font-weight: bold; 
  color: #2563eb; 
}

/* TOMBOL */
.btn-katalog {
  display: inline-block;
  margin-top: 30px;
  padding: 12px 22px;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  text-decoration: none;
  border-radius: 10px;
  font-weight: bold;
  box-shadow: 0 8px 20px rgba(37,99,235,.3);
}

.btn-katalog:hover{
  background: linear-gradient(135deg, #1d4ed8, #1e40af);
}

.btn-katalog {
  display:inline-block;
  margin-top:20px;
  padding:10px 18px;
  background:#2563eb;
  color:#fff;
  text-decoration:none;
  border-radius:8px;
}
.status { font-weight:bold; color:#2563eb; }
</style>
</head>
<body>

<div class="container">
  <h2>Riwayat Pesanan Saya</h2>

  <?php if ($result->num_rows == 0): ?>
    <p>Belum ada pesanan.</p>
  <?php endif; ?>

  <?php while($o = $result->fetch_assoc()): ?>
    <div class="order-box">

      <p><strong>Tanggal:</strong> <?= $o['created_at'] ?></p>
      <p><strong>Status:</strong> <span class="status"><?= $o['status'] ?></span></p>
      <p><strong>Total:</strong> Rp <?= number_format($o['total'],0,',','.') ?></p>

      <h4>Detail Produk</h4>
      <ul>
      <?php
        $items = $conn->prepare(
          "SELECT oi.qty, oi.harga, p.judul
           FROM order_items oi
           JOIN products p ON oi.id_produk = p.id_produk
           WHERE oi.id_orders = ?"
        );
        $items->bind_param("i", $o['id_orders']);
        $items->execute();
        $detail = $items->get_result();

        while($d = $detail->fetch_assoc()):
      ?>
        <li>
          <?= $d['judul'] ?> —
          <?= $d['qty'] ?> x Rp <?= number_format($d['harga'],0,',','.') ?>
        </li>
      <?php endwhile; ?>
      </ul>

    </div>
  <?php endwhile; ?>

  <!-- LINK KEMBALI KE KATALOG -->
  <a href="katalog.php" class="btn-katalog">
    ⬅ Kembali ke Katalog
  </a>
</div>

</body>
</html>
