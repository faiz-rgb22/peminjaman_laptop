<?php
session_start();
include '../../config/koneksi.php';

if($_POST){
    $id = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $jenis = $_POST['jenis_kategori'];
    
    $query = mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama', jenis_kategori='$jenis' WHERE id_kategori='$id'");
    
    if($query){
        header("location:kategori_index.php?pesan=update_berhasil");
    } else {
        header("location:kategori_index.php?pesan=gagal");
    }
}
?>