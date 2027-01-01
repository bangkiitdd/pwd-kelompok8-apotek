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