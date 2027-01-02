<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 

$flash = $_SESSION['flash'] ?? null; 
unset($_SESSION['flash']);

$hasil = mysqli_query($koneksi, "SELECT id_obat, kode_obat, nama_obat, 
kategori, satuan, harga_jual, stok FROM obat ORDER BY nama_obat"); 

$judul = "Master Obat"; 
include 'includes/header.php'; 
?> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Obat</title>
    <link rel="stylesheet" href="assets/css/obat.css">
</head>
<body>
    <h2>Data Master Obat</h2> 

    <?php if ($flash): ?> 
        <div class="alert alert-<?= $flash['tipe'] == 'sukses' ? 'sukses' : 'error' ?>"> 
            <?= htmlspecialchars($flash['teks']) ?> 
        </div> 
    <?php endif; ?>

    <div class="toolbar">
        <a href="tambah_obat.php" class="btn btn-sukses">+ Tambah Obat</a> 
        <span class="info-jumlah">Total: <?= mysqli_num_rows($hasil) ?> obat</span> 
    </div>

    <table> 
        <thead> 
            <tr> 
                <th>No</th> 
                <th>Kode</th> 
                <th>Nama Obat</th> 
                <th>Kategori</th> 
                <th>Satuan</th> 
                <th>Harga</th> 
                <th>Stok</th> 
                <th>Aksi</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php if (mysqli_num_rows($hasil) == 0): ?> 
                <tr><td colspan="8">Belum ada data obat.</td></tr> 
            <?php else: ?> 
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?> 
                    <tr> 
                        <td><?= $no++ ?></td> 
                        <td><?= htmlspecialchars($row['kode_obat']) ?></td> 
                        <td><?= htmlspecialchars($row['nama_obat']) ?></td> 
                        <td><?= htmlspecialchars($row['kategori'] ?? '-') ?></td> 
                        <td><?= htmlspecialchars($row['satuan']) ?></td> 
                        <td class="kolom-angka">Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td> 
                        <td class="kolom-angka <?= $row['stok'] <= 10 ? 'stok-menipis' : '' ?>"><?= $row['stok'] ?></td> 
                        <td class="aksi"> 
                            <a href="edit_obat.php?id_obat=<?= $row['id_obat'] ?>" class="btn btn-ubah btn-kecil">Ubah</a> 
                            <form method="POST" action="hapus_obat.php" class="form-inline"
                                data-nama="<?= htmlspecialchars($row['nama_obat'], ENT_QUOTES) ?>" 
                                onsubmit="return konfirmasiHapus(this)">
                                <input type="hidden" name="id_obat" value="<?= $row['id_obat'] ?>"> 
                                <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button> 
                            </form> 
                        </td>
                    </tr> 
                <?php endwhile; ?> 
            <?php endif; ?> 
        </tbody> 
    </table> 
    
    <script src="assets/js/obat.js"></script> 
    <?php include 'includes/footer.php'; ?>
</body>
</html>