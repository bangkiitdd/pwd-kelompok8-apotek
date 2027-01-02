<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 
include 'includes/fungsi_obat.php'; 
 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
 
$id_obat = (int)($_POST['id_obat'] ?? $_GET['id_obat'] ?? 0); 

// ===== Ambil data obat lama ===== 
$stmt = mysqli_prepare($koneksi, "SELECT kode_obat, nama_obat, satuan, 
kategori, harga_jual, stok FROM obat WHERE id_obat = ?"); 
mysqli_stmt_bind_param($stmt, "i", $id_obat); 
mysqli_stmt_execute($stmt); 
$obat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); 

if (!$obat) { 
    $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => 'Data obat tidak ditemukan.']; 
    header("Location: obat.php"); 
    exit; 
} 

$error = ""; 
$data  = [ 
    'kode_obat'  => $obat['kode_obat'], 
    'nama_obat'  => $obat['nama_obat'], 
    'satuan'     => $obat['satuan'], 
    'kategori'   => $obat['kategori'] ?? '', 
    'harga_jual' => (string)round($obat['harga_jual']), 
    'stok'       => (string)$obat['stok'], 
]; 

if (isset($_POST['simpan'])) { 
    foreach ($data as $kolom => $nilai) { 
        $data[$kolom] = trim($_POST[$kolom] ?? ''); 
    } 

    $error = validasi_obat($data); 

    if ($error == "") { 
        try { 
            $stmt = mysqli_prepare($koneksi, "UPDATE obat SET kode_obat = ?, 
               nama_obat = ?, satuan = ?, kategori = ?, harga_jual = ?, stok = ? WHERE id_obat = ?"); 
            $harga = (int)$data['harga_jual']; 
            $stok  = (int)$data['stok']; 
            mysqli_stmt_bind_param($stmt, "ssssiii", $data['kode_obat'], 
               $data['nama_obat'], $data['satuan'], $data['kategori'], $harga, $stok, $id_obat); 
            mysqli_stmt_execute($stmt); 

            $_SESSION['flash'] = ['tipe' => 'sukses', 'teks' => 'Data obat "' 
               . $data['nama_obat'] . '" berhasil diubah.']; 
            header("Location: obat.php"); 
            exit; 

        } catch (mysqli_sql_exception $e) { 
            if ($e->getCode() == 1062) { 
                $error = "Kode obat \"" . $data['kode_obat'] . "\" sudah dipakai obat lain."; 
            } else { 
                $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => 'Gagal mengubah data obat. Silakan coba lagi.']; 
                header("Location: obat.php"); 
                exit; 
            } 
        } 
    } 
}

$judul = "Ubah Obat"; 
include 'includes/header.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Obat</title>
    <link rel="stylesheet" href="assets/css/obat.css"> 
</head>
<body>
    <h2>Ubah Data Obat</h2> 

    <?php if ($error != ""): ?> 
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div> 
    <?php endif; ?> 

    <div id="pesan-js" class="alert alert-error" style="display:none;"></div>
   <form method="POST" action="" class="form-obat" novalidate onsubmit="return validasiFormObat()">
        <input type="hidden" name="id_obat" value="<?= $id_obat ?>"> 
        
        <label for="kode_obat">Kode Obat</label> 
        <input type="text" id="kode_obat" name="kode_obat" maxlength="20" 
               value="<?= htmlspecialchars($data['kode_obat']) ?>"> 
        
        <label for="nama_obat">Nama Obat</label> 
        <input type="text" id="nama_obat" name="nama_obat" maxlength="100" 
               value="<?= htmlspecialchars($data['nama_obat']) ?>"> 

        <div class="baris-dua"> 
            <div> 
                <label for="kategori">Kategori</label> 
                <input type="text" id="kategori" name="kategori" maxlength="50" 
                       value="<?= htmlspecialchars($data['kategori']) ?>"> 
            </div> 
            <div> 
                <label for="satuan">Satuan</label> 
                <input type="text" id="satuan" name="satuan" maxlength="30" 
                       value="<?= htmlspecialchars($data['satuan']) ?>"> 
            </div> 
        </div>

        <div class="baris-dua"> 
            <div> 
                <label for="harga_jual">Harga Jual (Rp)</label> 
                <input type="number" id="harga_jual" name="harga_jual" min="0" step="1" 
                       value="<?= htmlspecialchars($data['harga_jual']) ?>"> 
            </div> 
            <div> 
                <label for="stok">Stok</label> 
                <input type="number" id="stok" name="stok" min="0" step="1" 
                       value="<?= htmlspecialchars($data['stok']) ?>"> 
            </div>
        </div> 

    <div class="tombol"> 
        <button type="submit" name="simpan" class="btn btn-utama">Simpan Perubahan</button> 
        <a href="obat.php" class="btn btn-abu">Batal</a> 
    </div> 
</form> 

<script src="assets/js/obat.js"></script> 
<?php include 'includes/footer.php'; ?>

</body>
</html>