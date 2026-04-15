<?php
session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

if(isset($_GET['id'])){
    $id_laptop = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Hapus file foto
    $query_foto = mysqli_query($conn, "SELECT foto_laptop FROM laptop WHERE id_laptop='$id_laptop'");
    $data = mysqli_fetch_array($query_foto);
    $foto = $data['foto_laptop'];
    $folder = "../../assets/img/laptop/";
    
    if(!empty($foto) && $foto != 'default.jpg' && file_exists($folder . $foto)){
        unlink($folder . $foto);
    }
    
    // Hapus data
    $query = "DELETE FROM laptop WHERE id_laptop='$id_laptop'";
    
    if(mysqli_query($conn, $query)){
        catat_log($conn, "Hapus", "Menghapus data laptop ID: $id_laptop");
        header("location:laptop_index.php?pesan=hapus_sukses");
    } else {
        header("location:laptop_index.php?pesan=hapus_gagal");
    }
} else {
    header("location:laptop_index.php");
}
exit();
?>