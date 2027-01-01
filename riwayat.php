<?php
include 'cek_login.php';
include 'config/koneksi.php';

// JOIN transaksi dengan users untuk menampilkan nama petugas
$query = "SELECT t.id_transaksi, t.tanggal_transaksi, t.total,
                 u.nama AS petugas,
                 COUNT(d.id_detail) AS jumlah_item
          FROM transaksi t
          JOIN users u ON u.id_user = t.id_user
          LEFT JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
          GROUP BY t.id_transaksi, t.tanggal_transaksi, t.total, u.nama
          ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC";
$hasil = mysqli_query($koneksi, $query);

$judul = "Riwayat Transaksi";
include 'includes/header.php';
?>

<h2>Riwayat Transaksi</h2>
<a href="transaksi.php" class="btn btn-sukses">+ Transaksi Baru</a>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>ID Transaksi</th>
      <th>Tanggal</th>
      <th>Petugas</th>
      <th>Jumlah Item</th>
      <th>Total</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php if (mysqli_num_rows($hasil) == 0): ?>
      <tr><td colspan="7">Belum ada transaksi.</td></tr>
    <?php else: ?>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td>#<?= $row['id_transaksi'] ?></td>
          <td><?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
          <td><?= htmlspecialchars($row['petugas']) ?></td>
          <td><?= $row['jumlah_item'] ?></td>
          <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
          <td><a href="detail_transaksi.php?id_transaksi=<?= $row['id_transaksi'] ?>" class="btn btn-utama">Detail</a></td>
        </tr>
      <?php endwhile; ?>
    <?php endif; ?>
  </tbody>
</table>

<?php include 'includes/footer.php'; ?>