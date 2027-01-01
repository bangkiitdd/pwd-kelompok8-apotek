<?php
// Header + navbar bersama. Pemakaian di tiap halaman:
//   $judul = "Master Obat";
//   include 'includes/header.php';
// (cek_login.php & koneksi.php di-include dulu SEBELUM file ini)
// File ini hanya boleh dimuat lewat halaman yang sudah memanggil cek_login.php
if (!isset($_SESSION['id_user'])) {
    exit("Akses langsung tidak diizinkan.");
}

$halaman = basename($_SERVER['SCRIPT_NAME']);

// Halaman turunan ikut menyalakan menu induknya
$menu_induk = [
    'tambah_obat.php'      => 'obat.php',
    'edit_obat.php'        => 'obat.php',
    'detail_transaksi.php' => 'riwayat.php',
];
if (isset($menu_induk[$halaman])) {
    $halaman = $menu_induk[$halaman];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul ?? 'Apotek Medika') ?> - Apotek Medika</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
  <div class="brand">Apotek Medika</div>
  <ul class="menu">
    <li><a href="index.php"     class="<?= $halaman == 'index.php' ? 'aktif' : '' ?>">Dashboard</a></li>
    <li><a href="obat.php"      class="<?= $halaman == 'obat.php' ? 'aktif' : '' ?>">Master Obat</a></li>
    <li><a href="transaksi.php" class="<?= $halaman == 'transaksi.php' ? 'aktif' : '' ?>">Transaksi</a></li>
    <li><a href="riwayat.php"   class="<?= $halaman == 'riwayat.php' ? 'aktif' : '' ?>">Riwayat Transaksi</a></li>
    <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a></li>
  </ul>
  <div class="user-info">
    <?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
  </div>
</nav>

<div class="container">