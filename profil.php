<?php
session_start();
include "config.php";

// 🔒 Proteksi halaman
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email_session = $_SESSION['email'];

// Ambil data user LENGKAP
$stmt = $conn->prepare("SELECT email, foto FROM users WHERE email = ?");
$stmt->bind_param("s", $email_session);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Default foto
$foto = !empty($user['foto']) ? $user['foto'] : 'default.png';
$email = $user['email'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil - BukuKita</title>
<link rel="stylesheet" href="style.css">
<style>
.profil-foto {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid #1e90ff;
}
</style>
</head>
<body>

<header>
  <div class="logo">BukuKita</div>
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="katalog.php">Katalog</a></li>
      <li><a href="keranjang.php">Keranjang</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header>

<section class="login-page">
  <div class="login-box">
    <h2>Profil Saya</h2>

    <!-- FOTO PROFIL -->
    <img src="uploads/<?= htmlspecialchars($foto) ?>" class="profil-foto" alt="Foto Profil">

    <p>
      <strong>Email:</strong><br>
      <?= htmlspecialchars($email) ?>
    </p>

    <hr style="margin:15px 0;">

    <!-- TOMBOL EDIT PROFIL -->
    <a href="edit_profil.php" class="btn btn-blue">Edit Profil</a>
    <br><br>

    <a href="katalog.php" class="btn btn-gray">Belanja Buku</a>
  </div>
</section>

</body>
</html>
