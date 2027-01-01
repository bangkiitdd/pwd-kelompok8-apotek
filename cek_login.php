<?php
// Taruh include ini di bagian paling atas semua halaman selain login.php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}