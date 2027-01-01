<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 

$data  = ['kode_obat' => '', 'nama_obat' => '', 'satuan' => '', 'kategori' => 
'', 'harga_jual' => '', 'stok' => '']; 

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