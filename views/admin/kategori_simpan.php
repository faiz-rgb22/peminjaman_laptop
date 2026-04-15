<?php
session_start();
include '../../config/koneksi.php';

if($_POST){
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $jenis = $_POST['jenis_kategori']; // Ambil jenisnya (Laptop/Infocus)
    
    $query = mysqli_query($conn, "INSERT INTO kategori (nama_kategori, jenis_kategori) VALUES ('$nama', '$jenis')");
    
    if($query){
        header("location:kategori_index.php?pesan=berhasil");
    } else {
        header("location:kategori_index.php?pesan=gagal");
    }
}
?>