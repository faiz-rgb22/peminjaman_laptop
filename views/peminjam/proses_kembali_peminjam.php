<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'peminjam'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$id_peminjaman = $_GET['id'];
$id_akun = $_SESSION['id_akun'];

// Cek apakah peminjaman milik user ini dan statusnya Dipinjam
$query = mysqli_query($conn, "SELECT p.*, s.id_akun 
                              FROM peminjaman p 
                              JOIN peminjam s ON p.id_peminjam = s.id_peminjam 
                              WHERE p.id_peminjaman = '$id_peminjaman' 
                              AND s.id_akun = '$id_akun' 
                              AND p.status_peminjaman = 'Dipinjam'");

if(mysqli_num_rows($query) == 0){
    header("location:pinjaman_saya.php?msg=invalid&type=error");
    exit();
}

// Update status menjadi 'Pengembalian' (menunggu verifikasi petugas)
$update = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Pengembalian' WHERE id_peminjaman = '$id_peminjaman'");

if($update){
    header("location:pinjaman_saya.php?msg=success&type=success");
} else {
    header("location:pinjaman_saya.php?msg=error&type=error");
}
?>