<?php
session_start();
include "config.php";

/* FOTO PROFIL */
$foto_profil = "uploads/default.png";
if (isset($_SESSION['logged_in'])) {
    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT foto FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!empty($user['foto'])) {
        $foto_profil = "uploads/" . $user['foto'];
    }
}

$nama_toko = "BukuKita";

/* AMBIL DATA BUKU */
$books = [];
$result = $conn->query("SELECT * FROM products ORDER BY id_produk DESC");
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog - <?= $nama_toko ?></title>
<link rel="stylesheet" href="style.css">
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}
body{margin:0;background:#f4f6f8}



/* PROFIL */
.nav-foto{
  width:40px;height:40px;border-radius:50%;
  object-fit:cover;border:2px solid #725d5dff;cursor:pointer
}
.profile-wrapper{position:relative}
.profile-dropdown{
  display:none;position:absolute;right:0;top:50px;
  background:#fff;border-radius:10px;
  box-shadow:0 8px 25px rgba(0,0,0,.15);
  min-width:180px;z-index:999
}
.profile-dropdown a{
  display:block;padding:12px 15px;
  color:#333;text-decoration:none;font-size:14px
}
.profile-dropdown a:hover{background:#f3f4f6}
.dropdown-divider{height:1px;background:#e5e7eb;margin:6px 0}

/* KATALOG */
.katalog{padding:30px}
.book-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
  gap:20px
}
.book-card{
  background:#fff;padding:15px;border-radius:12px;
  box-shadow:0 5px 20px rgba(0,0,0,.1);
  text-align:center
}
.book-card img{
  width:100%;height:220px;object-fit:cover;border-radius:8px
}
.book-card h3{margin:10px 0 4px}
.book-card p{margin:4px 0;font-size:14px}
.harga{font-weight:bold;color:#2563eb;margin:8px 0}

/* BUTTON */
.btn{
  padding:8px 14px;border:none;border-radius:6px;
  background:#2563eb;color:#fff;cursor:pointer;
  margin-top:6px
}
.btn:hover{opacity:.9}

/* MODAL DETAIL */
#modalDetail{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.5);
  z-index:9999;
  align-items:center;
  justify-content:center;
}
.modal-box{
  background:#fff;
  padding:25px;
  border-radius:12px;
  max-width:420px;
  width:90%;
  position:relative;
}
.modal-box h3{margin-top:0}
.close{
  position:absolute;
  right:12px;top:10px;
  font-size:20px;
  border:none;background:none;cursor:pointer
}
</style>
</head>

<body>

<header>
  <div class="logo"><?= $nama_toko ?></div>
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="katalog.php">Katalog</a></li>
      <li>
        <a href="keranjang.php">
          Keranjang
          <?php
          if (!empty($_SESSION['cart'])) {
            echo ' (' . array_sum(array_column($_SESSION['cart'], 'qty')) . ')';
          }
          ?>
        </a>
      </li>

      <?php if(isset($_SESSION['logged_in'])): ?>
      <li class="profile-wrapper">
        <img src="<?= $foto_profil ?>" class="nav-foto" id="profileBtn">
        <div class="profile-dropdown" id="profileMenu">
          <a href="edit_profil.php">✏️ Edit Profil</a>
          <div class="dropdown-divider"></div>
          <a href="riwayat_pesanan.php">📦 Riwayat Pesanan</a>
          <a href="logout.php">🚪 Logout</a>
        </div>
      </li>
      <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<section class="katalog">
  <h1>Katalog Buku</h1>

  <div class="book-grid">
    <?php if(count($books) > 0): ?>
      <?php foreach ($books as $b): ?>
      <div class="book-card">
        <img src="buku/<?= htmlspecialchars($b['gambar']) ?>">
        <h3><?= htmlspecialchars($b['judul']) ?></h3>
        <p><?= htmlspecialchars($b['penulis']) ?></p>
        <p class="harga">Rp <?= number_format($b['harga'],0,',','.') ?></p>

        <!-- DETAIL -->
        <button class="btn"
          onclick='showDetail(<?= json_encode($b) ?>)'>
          Detail
        </button>

        <!-- BELI -->
        <form action="tambah_keranjang.php" method="POST">
          <input type="hidden" name="id_produk" value="<?= $b['id_produk'] ?>">
          <input type="hidden" name="judul" value="<?= $b['judul'] ?>">
          <input type="hidden" name="harga" value="<?= $b['harga'] ?>">
          <input type="hidden" name="gambar" value="<?= $b['gambar'] ?>">
          <button type="submit" class="btn">Beli</button>
        </form>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada buku.</p>
    <?php endif; ?>
  </div>
</section>

<!-- MODAL DETAIL -->
<div id="modalDetail">
  <div class="modal-box">
    <button class="close" onclick="closeDetail()">&times;</button>
    <h3 id="dJudul"></h3>
    <p><strong>Penulis:</strong> <span id="dPenulis"></span></p>
    <p><strong>Harga:</strong> Rp <span id="dHarga"></span></p>
    <p id="dDeskripsi" style="margin-top:10px"></p>
  </div>
</div>

<script>
/* DETAIL MODAL */
function showDetail(b){
  document.getElementById("dJudul").innerText = b.judul;
  document.getElementById("dPenulis").innerText = b.penulis;
  document.getElementById("dHarga").innerText =
    new Intl.NumberFormat('id-ID').format(b.harga);
  document.getElementById("dDeskripsi").innerText = b.deskripsi;

  document.getElementById("modalDetail").style.display = "flex";
}
function closeDetail(){
  document.getElementById("modalDetail").style.display = "none";
}

/* DROPDOWN PROFIL */
const profileBtn=document.getElementById("profileBtn");
const profileMenu=document.getElementById("profileMenu");
if(profileBtn){
  profileBtn.onclick=()=>profileMenu.style.display=
    profileMenu.style.display==="block"?"none":"block";
  window.onclick=e=>{
    if(!profileBtn.contains(e.target)&&!profileMenu.contains(e.target)){
      profileMenu.style.display="none";
    }
  }
}
</script>

</body>
</html>
