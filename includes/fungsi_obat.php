<?php 
// Fungsi bantu fitur Master Obat (dipakai tambah_obat.php dan edit_obat.php) 

// Memeriksa data obat dari form. 
// Mengembalikan pesan error, atau "" jika semua data benar. 
function validasi_obat($d) { 
    $label = [ 
        'kode_obat'  => 'Kode obat', 
        'nama_obat'  => 'Nama obat', 
        'satuan'     => 'Satuan', 
        'kategori'   => 'Kategori', 
        'harga_jual' => 'Harga', 
        'stok'       => 'Stok', 
    ];

    // 1. Semua kolom wajib diisi 
    foreach ($label as $kolom => $nama) { 
    if (!isset($d[$kolom]) || trim($d[$kolom]) === '') { 
        return $nama . " wajib diisi."; 
    } 
}

    // 2. Panjang teks (sesuai ukuran kolom di database) 
    if (mb_strlen($d['kode_obat']) > 20)  return "Kode obat maksimal 20 karakter."; 
    if (mb_strlen($d['nama_obat']) > 100) return "Nama obat maksimal 100 karakter."; 
    if (mb_strlen($d['satuan']) > 30)     return "Satuan maksimal 30 karakter."; 
    if (mb_strlen($d['kategori']) > 50)   return "Kategori maksimal 50 karakter."; 

    // 3. Harga: bilangan bulat rupiah, tidak negatif 
    if (!preg_match('/^\d+$/', $d['harga_jual'])) { 
        return "Harga harus berupa angka bulat dan tidak boleh negatif."; 
    } 
    if ((float)$d['harga_jual'] > 9999999999) return "Harga terlalu besar."; 

    // 4. Stok: bilangan bulat, tidak negatif 
    if (!preg_match('/^\d+$/', $d['stok'])) { 
        return "Stok harus berupa bilangan bulat dan tidak boleh negatif."; 
    } 
    if ((float)$d['stok'] > 4294967295) return "Stok terlalu besar."; 
    
    return ""; 
}