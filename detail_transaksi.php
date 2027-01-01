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

    <?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-sukses">Transaksi berhasil disimpan.</div>
  <?php endif; ?>

  <p><strong>Tanggal:</strong> <?= date('d-m-Y H:i', strtotime($info['tanggal_transaksi'])) ?></p>
  <p><strong>Petugas:</strong> <?= htmlspecialchars($info['petugas']) ?></p>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama Obat</th>
        <th>Satuan</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($items as $item): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($item['kode_obat']) ?></td>
          <td><?= htmlspecialchars($item['nama_obat']) ?></td>
          <td><?= htmlspecialchars($item['satuan']) ?></td>
          <td>Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
          <td><?= $item['jumlah'] ?></td>
          <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="6"><strong>TOTAL</strong></td>
        <td><strong>Rp <?= number_format($info['total'], 0, ',', '.') ?></strong></td>
      </tr>
    </tbody>
  </table>

  <p>
    <a href="riwayat.php" class="btn btn-utama">Kembali ke Riwayat</a>
    <a href="transaksi.php" class="btn btn-sukses">+ Transaksi Baru</a>
  </p>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>