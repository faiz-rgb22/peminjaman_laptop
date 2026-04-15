<?php
session_start();
include '../../config/koneksi.php';

// Atur timezone agar sesuai dengan waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

$id = $_GET['id'];
$tgl_sekarang = date('Y-m-d H:i:s');
$jam_sekarang = (int)date('H'); // Ambil jam (00-23)
$jam_limit = 17; // Batas jam 5 sore

// 1. Ambil ID Laptop untuk mengembalikan statusnya nanti
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT id_laptop FROM peminjaman WHERE id_peminjaman='$id'"));
$id_laptop = $data['id_laptop'];

// 2. LOGIKA DENDA (Cek apakah sekarang sudah jam 17:00 atau lebih)
$denda = 0;
if($jam_sekarang >= $jam_limit) {
    $denda = 5000; // Jika dikembalikan jam 17:00 keatas, denda 5rb
}

// 3. Update data peminjaman
$update = mysqli_query($conn, "UPDATE peminjaman SET 
          status_peminjaman = 'Kembali', 
          tgl_kembali_realisasi = '$tgl_sekarang',
          jam_kembali_asli = '$tgl_sekarang', 
          denda = '$denda' 
          WHERE id_peminjaman = '$id'");

if($update) {
    // 4. Update status laptop jadi tersedia kembali
    mysqli_query($conn, "UPDATE laptop SET status='tersedia' WHERE id_laptop='$id_laptop'");
    header("location:peminjaman_index.php?pesan=kembali_sukses");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>