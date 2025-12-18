<?php
session_start();
include "config.php";

/* FOTO PROFIL */
$foto_profil = "uploads/default.png";
if (isset($_SESSION['logged_in']) && isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT foto FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!empty($user['foto'])) {
        $foto_profil = "uploads/" . $user['foto'];
    }
}

/* DATA BUKU */
$books = [
    ["id"=>1,"judul"=>"Dark Psychology","penulis"=>"Novita WD","harga"=>80000,"gambar"=>"dark psychology.jpg","deskripsi"=>"Membahas sisi gelap pikiran dan perilaku manusia."],
    ["id"=>2,"judul"=>"Is it Bad or Good Habits","penulis"=>"Sabrina Ara","harga"=>60000,"gambar"=>"is it bad or good habits.jpg","deskripsi"=>"Buku self-help tentang kebiasaan dan rutinitas."],
    ["id"=>3,"judul"=>"The Art of Stoicism","penulis"=>"Adora Kinara","harga"=>48000,"gambar"=>"theartofstoicism.jpg","deskripsi"=>"Filosofi stoikisme untuk hidup lebih tenang."],
    ["id"=>4,"judul"=>"Less Sensitive","penulis"=>"Restia Ningrum","harga"=>75000,"gambar"=>"less sensitive.jpg","deskripsi"=>"Belajar mengelola sensitivitas diri."]
];

$nama_toko = "BukuKita";
$tahun = date("Y");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $nama_toko ?></title>
<link rel="stylesheet" href="style.css">

<style>
.nav-foto{
  width:40px;height:40px;border-radius:50%;
  object-fit:cover;border:2px solid #2563eb;cursor:pointer;
}

.profile-wrapper{position:relative;margin-left:auto;}
.profile-dropdown{
  display:none;position:absolute;right:0;top:50px;
  background:#fff;border-radius:10px;
  box-shadow:0 8px 25px rgba(0,0,0,.15);
  min-width:180px;z-index:1000;
}
.profile-dropdown a{
  display:block;padding:12px 15px;
  color:#333;text-decoration:none;font-size:14px;
}
.profile-dropdown a:hover{background:#f3f4f6;}
.dropdown-divider{height:1px;background:#e5e7eb;margin:6px 0}

/* WELCOME BACKGROUND */
.welcome{
  position:relative;
  background-size:cover;
  background-position:center;
  transition:background-image 1s ease-in-out;
}
.welcome::after{
  content:"";
  position:absolute;inset:0;
  background:rgba(37,99,235,.55);
}
.welcome-box{position:relative;z-index:2}

/* BUTTON BELI */
.btn-green{
  background:#16a34a;
  color:#fff;
  padding:8px 14px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  margin-top:6px;
}
.btn-green:hover{background:#15803d}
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

<section class="welcome">
  <div class="welcome-box">
    <h1>Selamat Datang di <span><?= $nama_toko ?></span></h1>
    <p>Temukan buku terbaik untuk menambah wawasan.</p>
    <a href="katalog.php" class="btn btn-blue">Lihat Katalog Lengkap</a>
  </div>
</section>

<section class="katalog mini">
  <h2>Katalog Pilihan</h2>
  <div class="book-grid">

    <?php foreach($books as $b): ?>
    <div class="book-card">
      <img src="<?= $b['gambar'] ?>">
      <h3><?= $b['judul'] ?></h3>
      <p><?= $b['penulis'] ?></p>
      <p class="harga">Rp <?= number_format($b['harga'],0,',','.') ?></p>

      <button class="btn btn-blue"
        onclick='showDetail(<?= json_encode($b) ?>)'>Detail</button>

      <a href="tambah_keranjang.php?id=<?= $b['id'] ?>"
         class="btn-green">🛒 Beli</a>
    </div>
    <?php endforeach; ?>

  </div>
</section>

<footer>
  <p>&copy; <?= $tahun ?> <?= $nama_toko ?></p>
</footer>

<!-- MODAL -->
<div id="modalDetail" class="modal">
  <div class="modal-content">
    <button class="close" onclick="modalDetail.style.display='none'">&times;</button>
    <h3 id="detailJudul"></h3>
    <p id="detailDeskripsi"></p>
  </div>
</div>

<script>
function showDetail(b){
  detailJudul.innerText = b.judul;
  detailDeskripsi.innerText = b.deskripsi;
  modalDetail.style.display = "block";
}

/* BACKGROUND SLIDER */
const bgImages = ["images/bg1.jpg","images/bg2.jpg","images/bg3.jpg","images/bg4.jpg"];
let i=0;
const welcome=document.querySelector(".welcome");
welcome.style.backgroundImage=`url('${bgImages[0]}')`;
setInterval(()=>{
  i=(i+1)%bgImages.length;
  welcome.style.backgroundImage=`url('${bgImages[i]}')`;
},3000);

/* DROPDOWN */
const profileBtn=document.getElementById("profileBtn");
const profileMenu=document.getElementById("profileMenu");
if(profileBtn){
  profileBtn.onclick=()=>profileMenu.style.display=
    profileMenu.style.display==="block"?"none":"block";
  window.onclick=e=>{
    if(!profileBtn.contains(e.target)&&!profileMenu.contains(e.target)){
      profileMenu.style.display="none";
    }
  };
}
</script>

</body>
</html>
