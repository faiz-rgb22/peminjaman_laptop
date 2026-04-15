<?php
session_start();
include '../../config/koneksi.php';

if($_POST){
    $id_peminjam = $_POST['id_peminjam'];
    $id_laptop   = $_POST['id_laptop'];
    $tujuan      = mysqli_real_escape_string($conn, $_POST['tujuan']);
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    
    // Logika Jam Operasional Sekolah
    $jam_sekarang = date('H'); // Ambil jam format 24 jam (00-23)
    
    if($jam_sekarang < 7 || $jam_sekarang >= 17) {
        header("location:peminjaman_index.php?pesan=luar_jam_operasional");
        exit();
    }

    $tgl_pinjam  = date('Y-m-d H:i:s');
    $jam_pinjam  = date('H:i:s');
    // Set rencana kembali otomatis ke jam 16:00 hari yang sama
    $jam_kembali_rencana = "16:00:00"; 
    
    $query = mysqli_query($conn, "INSERT INTO peminjaman (id_peminjam, id_laptop, tgl_pinjam, jam_pinjam, jam_kembali_rencana, tujuan, lokasi, status_peminjaman) 
             VALUES ('$id_peminjam', '$id_laptop', '$tgl_pinjam', '$jam_pinjam', '$jam_kembali_rencana', '$tujuan', '$lokasi', 'Dipinjam')");
    
    if($query){
        mysqli_query($conn, "UPDATE laptop SET status='dipinjam' WHERE id_laptop='$id_laptop'");
        header("location:peminjaman_index.php?pesan=berhasil");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>