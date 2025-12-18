<?php
session_start();
include "config.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === '' || $password === '') {
        $msg = "Email dan password wajib diisi.";
    } else {

        // AMBIL USER + ROLE
        $stmt = $conn->prepare(
            "SELECT id_user, email, password, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            // SET SESSION
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id']   = $user['id_user'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];

            // REDIRECT SESUAI ROLE
            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;

        } else {
            $msg = "Email atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id_user">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - BukuKita</title>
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
    <h2>Login</h2>

    <?php if($msg): ?>
      <div class="alert error"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn btn-blue">Login</button>

      <p class="reg-link">
        Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
      </p>
    </form>
  </div>
</section>

</body>
</html>
