# Apotek Medika

Aplikasi web pengelolaan apotek (Master Obat, Transaksi Multi-Item, Riwayat Transaksi)
untuk tugas mata kuliah **Pemrograman Web Dasar**. Dibuat dengan PHP native, MySQL, HTML, CSS, dan JavaScript.

## Anggota Kelompok
| No | Nama | NIM | Peran |
|----|------|-----|-------|
| 1 | (Bangkit Adi Permana) | (250302071) | Ketua / Project Manager |
| 2 | (Fika Alifah Riswanto) | (250302076) | Anggota 2 |
| 3 | (Zaky Atha Aryansyah) | (250302096) | Anggota 3 |

## Pembagian Tugas
| Anggota | Fitur | File utama |
|---------|-------|-----------|
| Anggota 1 (Ketua) | Setup proyek, koneksi, CSS, login, session, dashboard | `config/koneksi.php`, `login.php`, `cek_login.php`, `index.php`, `includes/` |
| Anggota 2 | CRUD Data Master Obat | `obat.php`, `tambah_obat.php`, `edit_obat.php`, `hapus_obat.php` |
| Anggota 3 | Database, transaksi multi-item, riwayat, detail | `database/database.sql`, `transaksi.php`, `riwayat.php`, `detail_transaksi.php` |

## Daftar Fitur
- Login dan logout berbasis session, validasi JavaScript, password ter-hash
- Proteksi halaman, dashboard ringkasan
- Master Obat: tampil, tambah, ubah, hapus dengan konfirmasi
- Transaksi multi-item dengan subtotal dan total otomatis, stok berkurang otomatis
- Riwayat transaksi dan detail transaksi (JOIN)

## Cara Instalasi
1. Install XAMPP, jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ke `C:\xampp\htdocs\apotek_medika`.
3. Buka `http://localhost/phpmyadmin`, tab **Import**, pilih `database/database.sql`, klik **Go**.
4. Cek `config/koneksi.php` (default: user `root`, password kosong).
5. Buka `http://localhost/apotek_medika/login.php`.

## Akun Uji Coba
| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | admin |
| siti | petugas123 | petugas |

## Aturan Kerja Tim (Git)
- Branch: `main` (hasil gabungan), `fitur-auth-dashboard` (Anggota 1), `fitur-crud-obat` (Anggota 2), `fitur-transaksi-riwayat` (Anggota 3).
- Penggabungan ke `main` lewat Pull Request yang direview Ketua.

# Dokumentasi Bagian Anggota 2: CRUD Data Master Obat

## 1. Gambaran Fitur
Fitur ini mengelola tabel `obat` (data master yang dipakai saat input transaksi). Pengguna yang sudah login dapat melihat, menambah, mengubah, dan menghapus data obat.

| Fitur | File | Keterangan |
|-------|------|------------|
| Daftar obat (Read) | `obat.php` | Tabel seluruh obat, stok 10 atau kurang berwarna merah, tombol Tambah/Ubah/Hapus, pesan status |
| Tambah (Create) | `tambah_obat.php` | Form dan proses `INSERT` |
| Ubah (Update) | `edit_obat.php` | Ambil data lama berdasarkan `id_obat`, tampilkan di form, proses `UPDATE` |
| Hapus (Delete) | `hapus_obat.php` | Proses `DELETE` setelah konfirmasi |
| Validasi sisi klien | `assets/js/obat.js` | Validasi form dan `confirm()` saat hapus |
| Validasi sisi server | `includes/fungsi_obat.php` | Fungsi `validasi_obat()` untuk tambah dan ubah |
| Styling | `assets/css/obat.css` | Tabel master, tombol aksi, form input |

## 2. Alur Kerja
1. Lihat data: `obat.php` menjalankan `SELECT ... FROM obat ORDER BY nama_obat`.
2. Tambah: validasi JavaScript, validasi PHP, `INSERT INTO obat`, kembali ke `obat.php` dengan pesan berhasil atau gagal.
3. Ubah: `edit_obat.php?id_obat=N` mengambil data lama (`SELECT ... WHERE id_obat = N`), lalu `UPDATE obat SET ... WHERE id_obat = N`.
4. Hapus: `confirm()` lalu form POST ke `hapus_obat.php` yang menjalankan `DELETE FROM obat WHERE id_obat = N`.

## 3. Validasi
| Aturan | JavaScript | PHP |
|--------|:---------:|:---:|
| Semua kolom wajib diisi | ya | ya |
| Harga bilangan bulat, tidak negatif | ya | ya |
| Stok bilangan bulat, tidak negatif | ya | ya |
| Panjang teks sesuai kolom database | `maxlength` | ya |
| Kode obat unik | - | ya (constraint UNIQUE, error 1062 ditangkap) |

## 4. Penanganan Foreign Key saat Menghapus
`detail_transaksi.id_obat` merujuk ke `obat.id_obat` dengan `ON DELETE RESTRICT`: obat yang sudah pernah masuk transaksi tidak boleh dihapus. Aplikasi memakai dua lapis: (1) cek `COUNT(*)` pada `detail_transaksi` sebelum menghapus, (2) tangkap error MySQL 1451 dengan `try-catch`. Pengguna melihat pesan *tidak dapat dihapus karena sudah pernah dipakai dalam transaksi*.

## 5. Keamanan
- Prepared statement pada semua query yang memakai input pengguna.
- `htmlspecialchars()` pada semua data yang ditampilkan.
- Penghapusan lewat POST, bukan link.
- Halaman terproteksi `cek_login.php`.

## 6. Tangkapan Layar
(Tempel screenshot dari folder `docs/img/`: daftar obat, form tambah, pesan validasi, pesan berhasil, form ubah, konfirmasi hapus, penolakan hapus obat yang sudah dipakai transaksi, isi tabel `obat` di phpMyAdmin.)

# Dokumentasi Bagian Anggota 3: Database, Transaksi Multi-Item, Riwayat & Detail

## 1. Struktur Database
Database `apotek_medika` terdiri dari 4 tabel. Data master/akun, header transaksi, dan rincian item dipisah agar tidak ada duplikasi data dan satu transaksi bisa memuat banyak item.

| Tabel | Fungsi | Kolom utama |
|-------|--------|-------------|
| `users` | Akun petugas yang login | `id_user` (PK), `nama`, `username` (unik), `password` (hash), `role` |
| `obat` | Master data obat | `id_obat` (PK), `kode_obat` (unik), `nama_obat`, `satuan`, `kategori`, `harga_jual`, `stok` |
| `transaksi` | Header transaksi | `id_transaksi` (PK), `tanggal_transaksi`, `id_user` (FK), `total` |
| `detail_transaksi` | Rincian item per transaksi | `id_detail` (PK), `id_transaksi` (FK), `id_obat` (FK), `jumlah`, `subtotal` |

### Relasi (Foreign Key)
| Relasi | Keterangan | Aturan hapus |
|--------|-----------|--------------|
| `users` 1 ke N `transaksi` | Satu petugas mencatat banyak transaksi | `RESTRICT` |
| `transaksi` 1 ke N `detail_transaksi` | Satu transaksi punya satu atau lebih item | `CASCADE` |
| `obat` 1 ke N `detail_transaksi` | Satu obat bisa muncul di banyak rincian | `RESTRICT` |

```mermaid
erDiagram
    users ||--o{ transaksi : "mencatat"
    transaksi ||--|{ detail_transaksi : "memiliki"
    obat ||--o{ detail_transaksi : "terjual dalam"
```

## 2. Alur Transaksi Multi-Item
1. Petugas membuka `transaksi.php`. Daftar obat diambil dari tabel `obat`, nama petugas dari `$_SESSION`.
2. Tombol **+ Tambah Item** dan **Hapus** mengatur baris item (JavaScript).
3. Setiap obat dipilih atau jumlah diubah, JavaScript menghitung subtotal (harga x jumlah) dan total.
4. Saat Simpan, JavaScript memvalidasi: minimal 1 item, obat dipilih, jumlah tidak kosong/0, tidak melebihi stok.
5. PHP menyimpan dalam satu database transaction: INSERT `transaksi`, ambil `id_transaksi` dengan `mysqli_insert_id()`, INSERT tiap item ke `detail_transaksi`, UPDATE stok obat, UPDATE total, COMMIT. Jika gagal: ROLLBACK.
6. Pengguna diarahkan ke `detail_transaksi.php`.

Harga dan stok selalu dibaca ulang dari database saat menyimpan, bukan dari kiriman browser. Semua query memakai prepared statement.

## 3. Query JOIN
**Riwayat** (`riwayat.php`): `transaksi` JOIN `users` (nama petugas).

```sql
SELECT t.id_transaksi, t.tanggal_transaksi, t.total, u.nama AS petugas, COUNT(d.id_detail) AS jumlah_item
FROM transaksi t
JOIN users u ON u.id_user = t.id_user
LEFT JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
GROUP BY t.id_transaksi, t.tanggal_transaksi, t.total, u.nama
ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC;
```

**Detail** (`detail_transaksi.php`): menggabungkan 4 tabel.

```sql
SELECT t.id_transaksi, t.tanggal_transaksi, t.total, u.nama AS petugas,
       o.kode_obat, o.nama_obat, o.satuan, o.harga_jual, d.jumlah, d.subtotal
FROM detail_transaksi d
JOIN transaksi t ON t.id_transaksi = d.id_transaksi
JOIN obat o      ON o.id_obat      = d.id_obat
JOIN users u     ON u.id_user      = t.id_user
WHERE d.id_transaksi = ?
ORDER BY d.id_detail;
```

## 4. Tangkapan Layar
(Tempel dari `docs/img/`: daftar tabel dan Designer phpMyAdmin, form transaksi dengan beberapa item, pesan validasi, pesan stok tidak cukup, detail setelah simpan berhasil, riwayat, isi tabel `transaksi` dan `detail_transaksi`.)