<?php
include 'cek_login.php';
include 'config/koneksi.php';

$judul = "Dashboard";
include 'includes/header.php';
?>

<h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
<p>Anda login sebagai <?= htmlspecialchars($_SESSION['role']) ?>.</p>

<?php include 'includes/footer.php'; ?>