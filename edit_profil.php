<?php
session_start();
include "config.php";

// 🔒 Proteksi halaman
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];

// Ambil data user
$stmt = $conn->prepare("SELECT foto FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$foto = !empty($user['foto']) ? $user['foto'] : 'default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Profil - BukuKita</title>
<link rel="stylesheet" href="style.css">
<style>
     body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .box {
            width: 450px;
            padding: 20px;
            margin: auto;
            border-radius: 10px;
            background: #151330ff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #2527b3ff;
        }
        input[type=text], input[type=email] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #4532b1ff;
        }
        button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #0275d8;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        a {
            text-decoration: none;
            color: #d9534f;
            font-weight: bold;
        }
.profil-foto {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid #1e90ff;
}
form {
  display: flex;
  flex-direction: column;
  gap: 16px;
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
      <li><a href="profil.php">Profil</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header>

<section class="login-page">
  <div class="login-box">
    <h2>Edit Profil</h2>

    <!-- FOTO LAMA -->
    <img src="uploads/<?= htmlspecialchars($foto) ?>" class="profil-foto" alt="Foto Profil">

    <!-- FORM EDIT -->
    <form action="proses_edit_profil.php" method="POST" enctype="multipart/form-data">
      <label>Ganti Foto Profil</label>
      <input type="file" name="foto" accept="image/*" required>
      <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
      <a href="profil.php" class="btn btn-gray">Batal</a>
    </form>
  </div>
</section>

</body>
</html>
