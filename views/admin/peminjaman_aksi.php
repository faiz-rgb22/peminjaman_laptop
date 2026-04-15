<?php
session_start();
include '../../config/koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if($aksi == 'setujui'){
    // Ambil ID Laptop dari transaksi ini
    $data = mysqli_fetch_array(mysqli_query($conn, "SELECT id_laptop FROM peminjaman WHERE id_peminjaman='$id'"));
    $id_laptop = $data['id_laptop'];

    // 1. Ubah status transaksi jadi dipinjam
    mysqli_query($conn, "UPDATE peminjaman SET status='dipinjam' WHERE id_peminjaman='$id'");
    
    // 2. Pastikan status laptop di tabel laptop jadi dipinjam
    mysqli_query($conn, "UPDATE laptop SET status='dipinjam' WHERE id_laptop='$id_laptop'");
    
    header("location:peminjaman_index.php?pesan=disetujui");
}
?>