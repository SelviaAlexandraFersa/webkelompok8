<?php
session_start();
include "config.php";

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: keranjang.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// Hitung total
$total = 0;
foreach ($cart as $item) {
    $total += $item['harga'] * $item['qty'];
}

$conn->begin_transaction();

try {

    // =====================
    // INSERT KE ORDERS
    // =====================
    $stmt = $conn->prepare(
        "INSERT INTO orders (id_user, total, status)
         VALUES (?, ?, 'Diproses')"
    );
    $stmt->bind_param("ii", $id_user, $total);
    $stmt->execute();

    $id_orders = $stmt->insert_id;

    // =====================
    // INSERT KE ORDER_ITEMS
    // =====================
    $stmtItem = $conn->prepare(
        "INSERT INTO order_items (id_orders, id_produk, harga, qty)
         VALUES (?, ?, ?, ?)"
    );

    foreach ($cart as $item) {

        // VALIDASI PENTING
        if (empty($item['id_produk'])) {
            throw new Exception("ID Produk tidak valid");
        }

        $stmtItem->bind_param(
            "iiii",
            $id_orders,
            $item['id_produk'],   // 🔥 FIX UTAMA
            $item['harga'],
            $item['qty']
        );
        $stmtItem->execute();
    }

    // =====================
    // COMMIT & RESET CART
    // =====================
    $conn->commit();
    unset($_SESSION['cart']);

    header("Location: riwayat_pesanan.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Checkout gagal: " . $e->getMessage());
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout Berhasil - BukuKita</title>
<link rel="stylesheet" href="style.css">
<style>
body { background:#f4f6fb; font-family:Arial }
.checkout-success { padding:120px 20px; display:flex; justify-content:center }
.success-box {
  background:#fff; max-width:500px; width:100%;
  padding:30px; border-radius:14px; text-align:center;
  box-shadow:0 8px 30px rgba(0,0,0,.1)
}
.success-box h1 { color:#2563eb }
.total span { color:#2563eb; font-weight:bold }
.btn-home {
  display:inline-block; margin-top:20px;
  padding:12px 20px; background:#2563eb;
  color:#fff; text-decoration:none; border-radius:8px
}
</style>
</head>
<body>

<section class="checkout-success">
  <div class="success-box">
    <h1>Checkout Berhasil</h1>
    <p>Terima kasih! Pesanan Anda berhasil diproses.</p>
    <p class="total">
      Total dibayar:
      <span>Rp <?= number_format($total,0,',','.') ?></span>
    </p>
    <a href="riwayat_pesanan.php" class="btn-home">
      Lihat Riwayat Pesanan
    </a>
  </div>
</section>

</body>
</html>
