<?php
session_start();
include 'config/koneksi.php';

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Proses login saat form dikirim
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username (prepared statement = aman dari SQL injection)
    $stmt = mysqli_prepare($koneksi, "SELECT id_user, nama, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user  = mysqli_fetch_assoc($hasil);

    // Cocokkan password dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);   // ID session baru setelah login berhasil
        $_SESSION['id_user']  = $user['id_user'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Apotek Medika</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="halaman-login">

  <div class="kotak-login">
    <h2>Apotek Medika</h2>
    <p class="sub">Silakan login untuk melanjutkan</p>

    <?php if ($error != ""): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div id="pesan-js" class="alert alert-error" style="display:none;"></div>

    <form method="POST" action="" id="form-login" onsubmit="return validasiLogin()">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Masukkan username">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password">

      <button type="submit" name="login" class="btn btn-utama btn-penuh">Login</button>
    </form>
  </div>

    <script src="assets/js/login.js"></script>
</body>
</html>