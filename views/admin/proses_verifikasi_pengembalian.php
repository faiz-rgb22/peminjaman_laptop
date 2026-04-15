<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

if(!isset($_POST['id_peminjaman']) || !isset($_POST['id_laptop'])){
    header("location:pengembalian.php?pesan=gagal");
    exit();
}

$id_peminjaman = $_POST['id_peminjaman'];
$id_laptop = $_POST['id_laptop'];
$kondisi = $_POST['kondisi'];
$action = $_POST['action'];
$tgl_kembali = date('Y-m-d H:i:s');

if($action == 'terima'){
    // Ambil stok saat ini
    $query_stok = mysqli_query($conn, "SELECT stok FROM laptop WHERE id_laptop = '$id_laptop'");
    $data_stok = mysqli_fetch_assoc($query_stok);
    $stok_baru = $data_stok['stok'] + 1;
    
    // Update peminjaman jadi Selesai
    mysqli_query($conn, "UPDATE peminjaman SET 
        status_peminjaman = 'Selesai', 
        tgl_kembali_asli = '$tgl_kembali',
        kondisi_kembali = '$kondisi'
        WHERE id_peminjaman = '$id_peminjaman'");
    
    // Update stok laptop (+1)
    mysqli_query($conn, "UPDATE laptop SET stok = '$stok_baru' WHERE id_laptop = '$id_laptop'");
    
    header("location:pengembalian.php?pesan=sukses");
} else {
    // Tolak pengembalian - kembalikan ke status Dipinjam
    mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = 'Dipinjam' WHERE id_peminjaman = '$id_peminjaman'");
    header("location:pengembalian.php?pesan=gagal");
}
?>