<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 
include 'includes/fungsi_obat.php'; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 

$error = ""; 
$data  = ['kode_obat' => '', 'nama_obat' => '', 'satuan' => '', 'kategori' => 
'', 'harga_jual' => '', 'stok' => '']; 

// ===== PROSES SIMPAN ===== 
if (isset($_POST['simpan'])) { 
    foreach ($data as $kolom => $nilai) { 
        $data[$kolom] = trim($_POST[$kolom] ?? ''); 
    }

    $error = validasi_obat($data); 

    if ($error == "") { 
        try { 
            $stmt = mysqli_prepare($koneksi, "INSERT INTO obat (kode_obat, 
              nama_obat, satuan, kategori, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)"); 
            $harga = (int)$data['harga_jual']; 
            $stok  = (int)$data['stok']; 
            mysqli_stmt_bind_param($stmt, "ssssii", $data['kode_obat'], 
              $data['nama_obat'], $data['satuan'], $data['kategori'], $harga, $stok); 
            mysqli_stmt_execute($stmt); 

            $_SESSION['flash'] = ['tipe' => 'sukses', 'teks' => 'Obat "' . $data['nama_obat'] . '" berhasil ditambahkan.']; 
            header("Location: obat.php"); 
            exit; 

        } catch (mysqli_sql_exception $e) { 
            if ($e->getCode() == 1062) { 
                $error = "Kode obat \"" . $data['kode_obat'] . "\" sudah dipakai obat lain."; 
            } else { 
                $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => 'Gagal menyimpan data obat. Silakan coba lagi.']; 
                header("Location: obat.php"); 
                exit; 
            } 
        } 
    } 
}
$judul = "Tambah Obat"; 
include 'includes/header.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    <link rel="stylesheet" href="assets/css/obat.css"> 
</head>
<body>
    <h2>Tambah Obat</h2> 

    <?php if ($error != ""): ?> 
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div> 
    <?php endif; ?>

    <div id="pesan-js" class="alert alert-error" style="display:none;"></div> 
    <form method="POST" action="" class="form-obat" novalidate onsubmit="return validasiFormObat()">

    <label for="kode_obat">Kode Obat</label> 
    <input type="text" id="kode_obat" name="kode_obat" maxlength="20" placeholder="Contoh: OBT009" 
        value="<?= htmlspecialchars($data['kode_obat']) ?>"> 

    <label for="nama_obat">Nama Obat</label> 
    <input type="text" id="nama_obat" name="nama_obat" maxlength="100" placeholder="Contoh: Paracetamol 500 mg" 
        value="<?= htmlspecialchars($data['nama_obat']) ?>">

    <div class="baris-dua"> 
        <div> 
            <label for="kategori">Kategori</label> 
            <input type="text" id="kategori" name="kategori" maxlength="50" placeholder="Contoh: Analgesik" 
                value="<?= htmlspecialchars($data['kategori']) ?>"> 
        </div>
        <div> 
            <label for="satuan">Satuan</label> 
            <input type="text" id="satuan" name="satuan" maxlength="30" placeholder="Contoh: Strip" 
                value="<?= htmlspecialchars($data['satuan']) ?>"> 
        </div> 
    </div>

    <div class="baris-dua"> 
        <div> 
            <label for="harga_jual">Harga Jual (Rp)</label> 
            <input type="number" id="harga_jual" name="harga_jual" min="0" step="1" placeholder="Contoh: 5000" 
                value="<?= htmlspecialchars($data['harga_jual']) ?>"> 
        </div> 
        <div> 
            <label for="stok">Stok</label> 
            <input type="number" id="stok" name="stok" min="0" step="1" placeholder="Contoh: 100" 
                value="<?= htmlspecialchars($data['stok']) ?>"> 
        </div> 
    </div>
    
    <div class="tombol"> 
        <button type="submit" name="simpan" class="btn btn-utama">Simpan</button> 
        <a href="obat.php" class="btn btn-abu">Batal</a> 
    </div> 
</form>

<script src="assets/js/obat.js"></script> 
<?php include 'includes/footer.php'; ?>

</body>
</html>