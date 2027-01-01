<?php
session_start();
session_unset();    // hapus semua isi $_SESSION
session_destroy();  // hancurkan sesi
header("Location: login.php");
exit;