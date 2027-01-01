<?php
include 'cek_login.php';
include 'config/koneksi.php';

$id_transaksi = isset($_GET['id_transaksi']) ? (int)$_GET['id_transaksi'] : 0;

// JOIN 4 tabel: detail_transaksi + transaksi + obat + users
$sql = "SELECT t.id_transaksi, t.tanggal_transaksi, t.total,
               u.nama AS petugas,
               o.kode_obat, o.nama_obat, o.satuan, o.harga_jual,
               d.jumlah, d.subtotal
        FROM detail_transaksi d
        JOIN transaksi t ON t.id_transaksi = d.id_transaksi
        JOIN obat o      ON o.id_obat      = d.id_obat
        JOIN users u     ON u.id_user      = t.id_user
        WHERE d.id_transaksi = ?
        ORDER BY d.id_detail";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$items = [];
while ($row = mysqli_fetch_assoc($hasil)) {
    $items[] = $row;
}

$judul = "Detail Transaksi";
include 'includes/header.php';
?>

<?php if (count($items) == 0): ?>

  <div class="alert alert-error">Transaksi tidak ditemukan.</div>
  <a href="riwayat.php" class="btn btn-utama">Kembali ke Riwayat</a>

<?php else: $info = $items[0]; ?>

  <h2>Detail Transaksi #<?= $info['id_transaksi'] ?></h2>

  <p>Transaksi ini memiliki <?= count($items) ?> item obat.</p>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>