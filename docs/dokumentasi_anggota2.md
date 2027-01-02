# Dokumentasi Bagian Anggota 2: CRUD Data Master Obat 

## 1. Gambaran Fitur 
Fitur ini mengelola tabel `obat` (data master yang dipakai saat input 
transaksi). Pengguna yang sudah login dapat melihat, menambah, mengubah, dan 
menghapus data obat. 

| Fitur | File | Keterangan | 
|-------|------|------------| 
| Daftar obat (Read) | `obat.php` | Tabel seluruh obat, stok 10 atau kurang 
berwarna merah, tombol Tambah/Ubah/Hapus, pesan status | 
| Tambah (Create) | `tambah_obat.php` | Form dan proses `INSERT` | 
| Ubah (Update) | `edit_obat.php` | Ambil data lama berdasarkan `id_obat`, 
tampilkan di form, proses `UPDATE` | 
| Hapus (Delete) | `hapus_obat.php` | Proses `DELETE` setelah konfirmasi | 
| Validasi sisi klien | `assets/js/obat.js` | Validasi form dan `confirm()` 
saat hapus | 
| Validasi sisi server | `includes/fungsi_obat.php` | Fungsi 
`validasi_obat()` untuk tambah dan ubah | 
| Styling | `assets/css/obat.css` | Tabel master, tombol aksi, form input | 

## 2. Alur Kerja 
1. Lihat data: `obat.php` menjalankan `SELECT ... FROM obat ORDER BY 
nama_obat`. 
2. Tambah: validasi JavaScript, validasi PHP, `INSERT INTO obat`, kembali ke 
`obat.php` dengan pesan berhasil atau gagal. 
3. Ubah: `edit_obat.php?id_obat=N` mengambil data lama (`SELECT ... WHERE id_obat = N`), lalu `UPDATE obat SET ... WHERE id_obat = N`.
4. Hapus: `confirm()` lalu form POST ke `hapus_obat.php` yang menjalankan 
`DELETE FROM obat WHERE id_obat = N`. 

## 3. Validasi 
| Aturan | JavaScript | PHP | 
|--------|:---------:|:---:| 
| Semua kolom wajib diisi | ya | ya | 
| Harga bilangan bulat, tidak negatif | ya | ya | 
| Stok bilangan bulat, tidak negatif | ya | ya | 
| Panjang teks sesuai kolom database | `maxlength` | ya | 
| Kode obat unik | - | ya (constraint UNIQUE, error 1062 ditangkap) | 

## 4. Penanganan Foreign Key saat Menghapus 
`detail_transaksi.id_obat` merujuk ke `obat.id_obat` dengan `ON DELETE 
RESTRICT`: obat yang sudah pernah masuk transaksi tidak boleh dihapus. 
Aplikasi memakai dua lapis: (1) cek `COUNT(*)` pada `detail_transaksi` 
sebelum menghapus, (2) tangkap error MySQL 1451 dengan `try-catch`. Pengguna 
melihat pesan *tidak dapat dihapus karena sudah pernah dipakai dalam 
transaksi*. 

## 5. Keamanan 
- Prepared statement pada semua query yang memakai input pengguna. 
- `htmlspecialchars()` pada semua data yang ditampilkan. 
- Penghapusan lewat POST, bukan link. 
- Halaman terproteksi `cek_login.php`. 

## 6. Tangkapan Layar 
(Tempel screenshot dari folder `docs/img/`: daftar obat, form tambah, pesan 
validasi, pesan berhasil, form ubah, konfirmasi hapus, penolakan hapus obat 
yang sudah dipakai transaksi, isi tabel `obat` di phpMyAdmin.)