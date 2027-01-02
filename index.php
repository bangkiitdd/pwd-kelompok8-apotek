<?php
include 'cek_login.php';
include 'config/koneksi.php';

// Ringkasan data
$q_obat = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM obat");
$jml_obat = mysqli_fetch_assoc($q_obat)['jumlah'];

$q_trx = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah, COALESCE(SUM(total),0) AS pendapatan FROM transaksi");
$data_trx = mysqli_fetch_assoc($q_trx);
$jml_trx    = $data_trx['jumlah'];
$pendapatan = $data_trx['pendapatan'];

$q_stok = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM obat WHERE stok <= 10");
$stok_menipis = mysqli_fetch_assoc($q_stok)['jumlah'];

$judul = "Dashboard";
include 'includes/header.php';
?>

<h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
<p>Ringkasan data Apotek Medika saat ini.</p>

<div class="kartu-wrap">
  <div class="kartu">
    <div class="angka"><?= $jml_obat ?></div>
    <div class="label">Jumlah Data Obat</div>
  </div>
  <div class="kartu">
    <div class="angka"><?= $jml_trx ?></div>
    <div class="label">Jumlah Transaksi</div>
  </div>
  <div class="kartu">
    <div class="angka">Rp <?= number_format($pendapatan, 0, ',', '.') ?></div>
    <div class="label">Total Pendapatan</div>
  </div>
  <div class="kartu">
    <div class="angka"><?= $stok_menipis ?></div>
    <div class="label">Obat Stok Menipis (&le; 10)</div>
  </div>
</div>

<h3>Menu Cepat</h3>
<a href="obat.php" class="btn btn-utama">Master Obat</a>
<a href="transaksi.php" class="btn btn-utama">Transaksi Baru</a>
<a href="riwayat.php" class="btn btn-utama">Riwayat Transaksi</a>

<?php include 'includes/footer.php'; ?>