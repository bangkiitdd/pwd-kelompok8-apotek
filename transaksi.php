<?php
include 'cek_login.php';
include 'config/koneksi.php';

$error        = "";
$tanggal_form = date('Y-m-d');
$baris_lama   = [];   // isi ulang form kalau penyimpanan gagal

// ===== Ambil daftar obat untuk dropdown =====
$daftar_obat = [];
$q_obat = mysqli_query($koneksi, "SELECT id_obat, kode_obat, nama_obat, satuan, harga_jual, stok FROM obat ORDER BY nama_obat");
while ($r = mysqli_fetch_assoc($q_obat)) {
    $daftar_obat[] = $r;
}

$judul = "Transaksi Baru";
include 'includes/header.php';
?>

<h2>Transaksi Baru</h2>


<div id="pesan-js" class="alert alert-error" style="display:none;"></div>

<form method="POST" action="" id="form-transaksi" onsubmit="return validasiTransaksi()">

  <label for="tanggal">Tanggal Transaksi</label>
  <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($tanggal_form) ?>">

  <label>Petugas</label>
  <input type="text" value="<?= htmlspecialchars($_SESSION['nama']) ?>" readonly>

  <h3>Item Obat</h3>
  <table>
    <thead>
      <tr>
        <th>Obat</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="body-item"></tbody>
  </table>
  
  <p><button type="button" class="btn btn-sukses" onclick="tambahBaris()">+ Tambah Item</button></p>
  
  <h3>Total: <span id="total-tampil">Rp 0</span></h3>

  <button type="submit" name="simpan" class="btn btn-utama">Simpan Transaksi</button>
  <a href="riwayat.php" class="btn btn-bahaya">Batal</a>
</form>

<script>
  // Data dari PHP untuk dipakai JavaScript
  var daftarObat = <?= json_encode($daftar_obat) ?>;
  var barisLama  = <?= json_encode($baris_lama) ?>;
</script>
<script src="assets/js/transaksi.js"></script>

<?php include 'includes/footer.php'; ?>