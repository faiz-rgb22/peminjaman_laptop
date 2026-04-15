<?php
include '../../config/koneksi.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE notifikasi SET status = 'dibaca' WHERE id_notif = '$id'");
    header("location:dashboard.php");
}
?>