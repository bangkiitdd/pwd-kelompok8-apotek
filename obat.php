<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 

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
</head>
<body>
    <h2>Data Master Obat</h2> 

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
            </tr> 
        </thead> 
        <tbody> 
            <?php if (mysqli_num_rows($hasil) == 0): ?> 
                <tr><td colspan="7">Belum ada data obat.</td></tr> 
            <?php else: ?> 
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?> 
                    <tr> 
                        <td><?= $no++ ?></td> 
                        <td><?= htmlspecialchars($row['kode_obat']) ?></td> 
                        <td><?= htmlspecialchars($row['nama_obat']) ?></td> 
                        <td><?= htmlspecialchars($row['kategori'] ?? '-') ?></td> 
                        <td><?= htmlspecialchars($row['satuan']) ?></td> 
                        <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td> 
                        <td><?= $row['stok'] ?></td> 
                    </tr> 
                <?php endwhile; ?> 
            <?php endif; ?> 
        </tbody> 
    </table> 

    <?php include 'includes/footer.php'; ?>
</body>
</html>