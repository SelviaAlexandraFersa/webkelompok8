<?php
session_start();

$nama_toko = "BukuKita";
$tahun = date("Y");
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Keranjang - <?= $nama_toko ?></title>

<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}
body{margin:0;background:#f4f6f8;padding:30px}
h1{text-align:center;margin-bottom:30px}

.cart-container{
  display:flex;gap:25px;margin:auto;max-width:1200px
}
.cart-left{flex:2}
.cart-right{
  flex:1;background:#fff;padding:20px;border-radius:12px;
  box-shadow:0 2px 8px rgba(0,0,0,.1);height:fit-content
}

.cart-item{
  display:flex;gap:15px;padding:15px;background:#fff;
  border-radius:12px;box-shadow:0 2px 5px rgba(0,0,0,.08);
  margin-bottom:15px;align-items:center
}

.cart-item img{
  width:90px;height:120px;
  object-fit:cover;border-radius:8px
}

.cart-info{flex:1}
.cart-title{font-size:18px;font-weight:600}
.cart-penulis{font-size:14px;color:#666;margin:3px 0}

.qty-input{width:60px;padding:4px}

.cart-item form{display:inline-block}

.btn-delete{
  background:#e74c3c;color:#fff;border:none;
  padding:6px 12px;border-radius:6px;cursor:pointer
}

.btn-checkout{
  margin-top:20px;width:100%;padding:14px;
  background:#2563eb;color:#fff;border:none;
  font-size:18px;border-radius:8px;cursor:pointer
}

.link-katalog{
  display:block;margin-top:12px;text-align:center;
  text-decoration:none;color:#2563eb;font-weight:600
}

@media(max-width:850px){
  .cart-container{flex-direction:column}
}
</style>
</head>
<body>

<h1>Keranjang Belanja</h1>

<?php if(empty($cart)): ?>
  <p style="text-align:center;">Keranjang kosong.</p>
  <a href="katalog.php" class="link-katalog">← Kembali ke Katalog</a>
<?php else: ?>

<?php
$subtotal = 0;
foreach($cart as $c){
  $subtotal += $c['harga'] * $c['qty'];
}
?>

<div class="cart-container">

  <!-- ================= LEFT ================= -->
  <div class="cart-left">
  <?php foreach($cart as $idx => $c): ?>
    <div class="cart-item">

      <!-- GAMBAR FIX -->
      <img src="buku/<?= htmlspecialchars($c['gambar']) ?>"
           alt="<?= htmlspecialchars($c['judul']) ?>">

      <div class="cart-info">
        <div class="cart-title"><?= htmlspecialchars($c['judul']) ?></div>
        <div class="cart-penulis"><?= htmlspecialchars($c['penulis']) ?></div>
        <div><b>Rp <?= number_format($c['harga'],0,',','.') ?></b></div>
      </div>

      <!-- UPDATE QTY -->
      <form action="update_cart.php" method="POST">
        <input type="hidden" name="index" value="<?= $idx ?>">
        <input type="number" name="qty" value="<?= $c['qty'] ?>" min="1" class="qty-input">
        <button>Update</button>
      </form>

      <!-- HAPUS -->
      <form action="remove_cart.php" method="POST">
        <input type="hidden" name="index" value="<?= $idx ?>">
        <button class="btn-delete">Hapus</button>
      </form>

    </div>
  <?php endforeach; ?>
  </div>

  <!-- ================= RIGHT ================= -->
  <div class="cart-right">
    <h2>Ringkasan</h2>

    <p>
      Total Belanja:<br>
      <b style="font-size:20px;">
        Rp <?= number_format($subtotal,0,',','.') ?>
      </b>
    </p>

    <form action="checkout.php" method="POST">
      <input type="hidden" name="total" value="<?= $subtotal ?>">
      <button class="btn-checkout">Checkout</button>
    </form>

    <a href="katalog.php" class="link-katalog">← Pilih Buku Lagi</a>
  </div>

</div>
<?php endif; ?>

</body>
</html>
