<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'petugas'){
    header("location:../../index.php");
    exit();
}

$id_peminjaman = $_GET['id_peminjaman'];
$id_laptop     = $_GET['id_laptop'];
$tgl_sekarang  = date('Y-m-d');

// 1. Update status peminjaman jadi 'dikembalikan'
$update_pinjam = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'dikembalikan' WHERE id_peminjaman = '$id_peminjaman'");

if($update_pinjam){
    // 2. Update status laptop jadi 'tersedia' lagi
    mysqli_query($conn, "UPDATE laptop SET status = 'tersedia' WHERE id_laptop = '$id_laptop'");
    
    header("location:data_peminjaman.php?pesan=berhasil_kembali");
} else {
    header("location:data_peminjaman.php?pesan=gagal");
}
?>