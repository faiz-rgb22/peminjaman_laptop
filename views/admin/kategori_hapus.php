<?php
session_start();
include '../../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Cek apakah ada laptop yang masih pakai merek ini
    $cek = mysqli_query($conn, "SELECT id_laptop FROM laptop WHERE id_kategori = '$id'");
    if(mysqli_num_rows($cek) > 0){
        // Jika masih ada laptop, jangan hapus dulu
        echo "<script>alert('Gagal! Masih ada laptop yang menggunakan merek ini.'); window.location='kategori_index.php';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = '$id'");
        header("location:kategori_index.php?pesan=hapus_berhasil");
    }
}
?>