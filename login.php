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