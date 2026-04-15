<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_peminjaman_laptop";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Paksa variabel denda jadi 0 di seluruh aplikasi
$denda = 0; 
$biaya_denda = 0;

?>