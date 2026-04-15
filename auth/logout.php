<?php
session_start();

include '../config/koneksi.php';
include '../config/fungsi_log.php';

// catat aktivitas logout
catat_log($conn, "Logout", "telah keluar dari sistem");

// Menghapus semua data session
session_unset();

// Menghancurkan session
session_destroy();

// Mengarahkan kembali ke Landing Page
header("location:../index.php?pesan=logout");
exit();
?>