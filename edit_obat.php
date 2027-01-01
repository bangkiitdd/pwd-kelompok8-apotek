<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 

// id_obat dari URL (saat membuka form) atau dari form (saat menyimpan) 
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

$data  = [ 
    'kode_obat'  => $obat['kode_obat'], 
    'nama_obat'  => $obat['nama_obat'], 
    'satuan'     => $obat['satuan'], 
    'kategori'   => $obat['kategori'] ?? '', 
    'harga_jual' => (string)round($obat['harga_jual']), 
    'stok'       => (string)$obat['stok'], 
]; 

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

    <form method="POST" action="" class="form-obat"> 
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

<?php include 'includes/footer.php'; ?>

</body>
</html>