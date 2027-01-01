<?php
// Koneksi PHP ke database MySQL (XAMPP default: user root, password kosong)
$host = "localhost";
$username = "root";
$password = "";
$database = "apotek_medika";

$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Zona waktu WIB (bawaan XAMPP adalah Europe/Berlin, sehingga perlu diubah ke Asia/Jakarta)
date_default_timezone_set('Asia/Jakarta');
mysqli_query($koneksi, "SET time_zone = '+07:00'");

// Mengatur karakter agar huruf dan simbol tersimpan dengan benar
mysqli_set_charset($koneksi, "utf8mb4");