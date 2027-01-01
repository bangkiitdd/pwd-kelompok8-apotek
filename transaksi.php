<?php
include 'cek_login.php';
include 'config/koneksi.php';

// Supaya error MySQL dilempar sebagai Exception (dipakai untuk rollback)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error        = "";
$tanggal_form = date('Y-m-d');
$baris_lama   = [];   // isi ulang form kalau penyimpanan gagal

// ===== Ambil daftar obat untuk dropdown =====
$daftar_obat = [];
$q_obat = mysqli_query($koneksi, "SELECT id_obat, kode_obat, nama_obat, satuan, harga_jual, stok FROM obat ORDER BY nama_obat");
while ($r = mysqli_fetch_assoc($q_obat)) {
    $daftar_obat[] = $r;
}

// ===== PROSES SIMPAN TRANSAKSI =====
if (isset($_POST['simpan'])) {
    $tanggal_form = $_POST['tanggal'] ?? '';
    $id_obat_post = (isset($_POST['id_obat']) && is_array($_POST['id_obat'])) ? $_POST['id_obat'] : [];
    $jumlah_post  = (isset($_POST['jumlah'])  && is_array($_POST['jumlah']))  ? $_POST['jumlah']  : [];

    // simpan input lama untuk mengisi ulang form bila gagal
    foreach ($id_obat_post as $i => $id) {
        $baris_lama[] = ['id_obat' => $id, 'jumlah' => $jumlah_post[$i] ?? 1];
    }

    try {
        // 1. Validasi tanggal
        $d = DateTime::createFromFormat('Y-m-d', $tanggal_form);
        if (!$d || $d->format('Y-m-d') !== $tanggal_form) {
            throw new Exception("Format tanggal tidak valid.");
        }
        $waktu = $tanggal_form . ' ' . date('H:i:s');

        // 2. Kumpulkan item (obat yang sama digabung jumlahnya)
        $items = [];
        foreach ($id_obat_post as $i => $id) {
            $id  = (int)$id;
            $jml = (int)($jumlah_post[$i] ?? 0);
            if ($id <= 0 || $jml <= 0) {
                throw new Exception("Setiap baris harus memilih obat dan jumlah minimal 1.");
            }
            $items[$id] = ($items[$id] ?? 0) + $jml;
        }
        if (count($items) == 0) {
            throw new Exception("Minimal harus ada 1 item obat.");
        }

        // 3. Simpan dengan DB transaction (semua berhasil, atau batal semua)
        mysqli_begin_transaction($koneksi);

        // 3a. Simpan data utama ke tabel transaksi
        $id_user = $_SESSION['id_user'];
        $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (tanggal_transaksi, id_user, total) VALUES (?, ?, 0)");
        mysqli_stmt_bind_param($stmt, "si", $waktu, $id_user);
        mysqli_stmt_execute($stmt);

        // 3b. Ambil id_transaksi yang baru terbentuk
        $id_transaksi = mysqli_insert_id($koneksi);

        // 3c. Simpan tiap item ke detail_transaksi + kurangi stok
        $stmt_cek    = mysqli_prepare($koneksi, "SELECT nama_obat, harga_jual, stok FROM obat WHERE id_obat = ? FOR UPDATE");
        $stmt_detail = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_obat, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        $stmt_stok   = mysqli_prepare($koneksi, "UPDATE obat SET stok = stok - ? WHERE id_obat = ?");

        $total = 0;
        foreach ($items as $id_obat => $jumlah) {
            // harga & stok diambil dari DATABASE (bukan dari kiriman browser)
            mysqli_stmt_bind_param($stmt_cek, "i", $id_obat);
            mysqli_stmt_execute($stmt_cek);
            $obat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));

            if (!$obat) {
                throw new Exception("Obat tidak ditemukan.");
            }
            if ($jumlah > $obat['stok']) {
                throw new Exception("Stok " . $obat['nama_obat'] . " tidak cukup (sisa " . $obat['stok'] . ").");
            }

            $subtotal = $obat['harga_jual'] * $jumlah;
            $total   += $subtotal;

            mysqli_stmt_bind_param($stmt_detail, "iiid", $id_transaksi, $id_obat, $jumlah, $subtotal);
            mysqli_stmt_execute($stmt_detail);

            mysqli_stmt_bind_param($stmt_stok, "ii", $jumlah, $id_obat);
            mysqli_stmt_execute($stmt_stok);
        }

        // 3d. Isi total transaksi
        $stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET total = ? WHERE id_transaksi = ?");
        mysqli_stmt_bind_param($stmt, "di", $total, $id_transaksi);
        mysqli_stmt_execute($stmt);

        mysqli_commit($koneksi);

        header("Location: detail_transaksi.php?id_transaksi=" . $id_transaksi . "&sukses=1");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $error = $e->getMessage();
    }
}

$judul = "Transaksi Baru";
include 'includes/header.php';
?>

<h2>Transaksi Baru</h2>

<?php if ($error != ""): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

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