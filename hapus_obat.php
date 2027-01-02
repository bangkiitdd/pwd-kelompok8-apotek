<?php 
include 'cek_login.php'; 
include 'config/koneksi.php'; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 

if ($_SERVER['REQUEST_METHOD'] != 'POST') { 
    header("Location: obat.php"); 
    exit;
}

$id_obat = (int)($_POST['id_obat'] ?? 0); 

// Ambil nama obat untuk pesan sekaligus memastikan data obat ada di database
$stmt = mysqli_prepare($koneksi, "SELECT nama_obat FROM obat WHERE id_obat = ?"); 
mysqli_stmt_bind_param($stmt, "i", $id_obat); 
mysqli_stmt_execute($stmt); 
$obat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); 

if (!$obat) { 
    $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => 'Data obat tidak ditemukan.']; 
    header("Location: obat.php"); 
    exit; 
}

$nama = $obat['nama_obat']; 
$pesan_dipakai = 'Obat "' . $nama . '" tidak dapat dihapus karena sudah pernah dipakai dalam transaksi.'; 

try { 
    $stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS jumlah FROM detail_transaksi WHERE id_obat = ?"); 
    mysqli_stmt_bind_param($stmt, "i", $id_obat); 
    mysqli_stmt_execute($stmt); 
    $dipakai = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['jumlah']; 

    if ($dipakai > 0) { 
        $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => $pesan_dipakai]; 
    } else { 
        $stmt = mysqli_prepare($koneksi, "DELETE FROM obat WHERE id_obat = ?"); 
        mysqli_stmt_bind_param($stmt, "i", $id_obat); 
        mysqli_stmt_execute($stmt); 
        $_SESSION['flash'] = ['tipe' => 'sukses', 'teks' => 'Obat "' . $nama . '" berhasil dihapus.']; 
    }

} catch (mysqli_sql_exception $e) { 
    if ($e->getCode() == 1451) { 
        $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => $pesan_dipakai]; 
    } else { 
        $_SESSION['flash'] = ['tipe' => 'gagal', 'teks' => 'Gagal menghapus data obat. Silakan coba lagi.']; 
    } 
} 

header("Location: obat.php"); 
exit;