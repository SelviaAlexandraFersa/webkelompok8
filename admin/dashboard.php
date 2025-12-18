<?php
session_start();

// PROTEKSI HALAMAN ADMIN
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../style.css">
<style>
body { background:#f4f6f8; font-family: Arial, sans-serif; }
.dashboard { padding:40px; }
.header { margin-bottom:30px; }
.card {
  background:#fff;
  padding:20px;
  border-radius:8px;
  box-shadow:0 2px 6px rgba(0,0,0,.1);
  margin-bottom:20px;
}
.menu a {
  display:block;
  padding:12px;
  margin-bottom:10px;
  background:#3498db;
  color:#fff;
  text-decoration:none;
  border-radius:6px;
}
.menu a:hover { background:#2980b9; }
.logout {
  display:inline-block;
  margin-top:20px;
  color:#e74c3c;
  text-decoration:none;
}
</style>
</head>
<body>

<section class="dashboard">

  <div class="header">
    <h2>Dashboard Admin</h2>
    <p>Login sebagai: <b><?= htmlspecialchars($_SESSION['email']) ?></b></p>
  </div>

  <div class="card">
    <h3>Menu Admin</h3>
    <div class="menu">
      <a href="produk_list.php">Kelola Produk</a>
    </div>
  </div>

  <a href="../logout.php" class="logout">Logout</a>

</section>

</body>
</html>