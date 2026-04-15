<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// 1. Tangkap data dari URL
$id     = $_GET['id'];
$status = $_GET['status'];

// 2. Ambil data peminjaman lengkap
$query_peminjaman = mysqli_query($conn, "SELECT p.*, l.stok as stok_laptop, l.kode_laptop 
                                         FROM peminjaman p 
                                         JOIN laptop l ON p.id_laptop = l.id_laptop 
                                         WHERE p.id_peminjaman = '$id'");
$data = mysqli_fetch_assoc($query_peminjaman);

if (!$data) {
    header("location:persetujuan.php?pesan=data_tidak_ditemukan");
    exit();
}

$id_laptop = $data['id_laptop'];
$stok_sekarang = $data['stok_laptop'];

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    if ($status == 'Setuju') {
        // Cek stok masih ada
        if($stok_sekarang <= 0){
            throw new Exception("Stok laptop sudah habis!");
        }
        
        $stok_baru = $stok_sekarang - 1;
        
        // Update status peminjaman menjadi 'Dipinjam'
        mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Dipinjam' WHERE id_peminjaman = '$id'");
        
        // KURANGI STOK LAPTOP (INI YANG PENTING!)
        mysqli_query($conn, "UPDATE laptop SET stok = '$stok_baru' WHERE id_laptop = '$id_laptop'");
        
        // Jika stok habis, update status laptop
        if($stok_baru == 0){
            mysqli_query($conn, "UPDATE laptop SET status = 'dipinjam' WHERE id_laptop = '$id_laptop'");
        }
        
    } else {
        // Jika ditolak
        mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Ditolak' WHERE id_peminjaman = '$id'");
        // Stok TIDAK berubah karena belum dipinjam
    }
    
    mysqli_commit($conn);
    header("location:persetujuan.php?pesan=berhasil_update");
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    header("location:persetujuan.php?pesan=gagal&error=" . $e->getMessage());
}
?>