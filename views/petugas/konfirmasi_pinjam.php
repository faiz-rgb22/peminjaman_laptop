<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$id_peminjaman = $_GET['id'];
$status_baru   = $_GET['status'];

// Ambil data peminjaman
$query = mysqli_query($conn, "SELECT p.*, l.stok as stok_laptop 
                              FROM peminjaman p 
                              JOIN laptop l ON p.id_laptop = l.id_laptop 
                              WHERE p.id_peminjaman = '$id_peminjaman'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    header("location:persetujuan.php?pesan=error");
    exit();
}

$id_laptop = $data['id_laptop'];
$stok_sekarang = $data['stok_laptop'];

mysqli_begin_transaction($conn);

try {
    if($status_baru == 'disetujui'){
        // Cek stok
        if($stok_sekarang <= 0){
            throw new Exception("Stok habis!");
        }
        
        $stok_baru = $stok_sekarang - 1;
        
        // Update status peminjaman
        mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Dipinjam' WHERE id_peminjaman = '$id_peminjaman'");
        
        // KURANGI STOK LAPTOP
        mysqli_query($conn, "UPDATE laptop SET stok = '$stok_baru' WHERE id_laptop = '$id_laptop'");
        
        // Update status laptop jika stok habis
        if($stok_baru == 0){
            mysqli_query($conn, "UPDATE laptop SET status = 'dipinjam' WHERE id_laptop = '$id_laptop'");
        }
        
    } else {
        // Ditolak
        mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Ditolak' WHERE id_peminjaman = '$id_peminjaman'");
    }
    
    mysqli_commit($conn);
    header("location:persetujuan.php?pesan=berhasil_update");
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    header("location:persetujuan.php?pesan=gagal");
}
?>