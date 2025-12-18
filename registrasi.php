<?php
session_start();
include "config.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email === "" || $password === "") {
        $msg = "Email dan password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $msg = "Password minimal 6 karakter.";
    } else {

        // Cek email sudah terdaftar atau belum
        $stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $msg = "Email sudah terdaftar. Silakan gunakan email lain.";
        } else {

            // HASH PASSWORD
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $email, $hashed_password);
            
if ($stmt->execute()) {
    header("Location: login.php?register=success");
    exit;
} else {
    $msg = "Terjadi kesalahan saat registrasi.";
}

          
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id_user">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registrasi - BukuKita</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="logo">BukuKita</div>
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="katalog.php">Katalog</a></li>
    </ul>
  </nav>
</header>

<section class="login-page">
  <div class="login-box">
    <h2>Registrasi</h2>

    <?php if ($msg): ?>
      <div class="alert error"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" class="btn btn-blue">Daftar</button>

      <p class="reg-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
      </p>
    </form>
  </div>
</section>

</body>
</html>
