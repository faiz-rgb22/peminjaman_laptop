<?php
session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'peminjam'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// Ambil data dari form
$id_laptop = mysqli_real_escape_string($conn, $_POST['id_laptop']);
$jam_pinjam = mysqli_real_escape_string($conn, $_POST['jam_pinjam']);
$jam_kembali = mysqli_real_escape_string($conn, $_POST['jam_kembali']);
$tujuan = mysqli_real_escape_string($conn, $_POST['tujuan']);
$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

// Ambil ID Akun dari session
$id_akun_session = $_SESSION['id_akun'];

// Cek apakah user sudah punya peminjaman aktif (yang statusnya Dipinjam)
$cek_peminjaman_aktif = mysqli_query($conn, "SELECT p.* FROM peminjaman p 
                                              JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam 
                                              WHERE pm.id_akun = '$id_akun_session' 
                                              AND p.status_peminjaman = 'Dipinjam'");
if(mysqli_num_rows($cek_peminjaman_aktif) > 0){
    header("location:laptop_user.php?pesan=sedang_pinjam");
    exit();
}

// Cek apakah user punya peminjaman yang masih Menunggu
$cek_menunggu = mysqli_query($conn, "SELECT p.* FROM peminjaman p 
                                      JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam 
                                      WHERE pm.id_akun = '$id_akun_session' 
                                      AND p.status_peminjaman = 'Menunggu'");
if(mysqli_num_rows($cek_menunggu) > 0){
    header("location:laptop_user.php?pesan=menunggu");
    exit();
}

// Cek stok laptop (SAAT PENGAJUAN, stok harus > 0)
$cek_laptop = mysqli_query($conn, "SELECT * FROM laptop WHERE id_laptop = '$id_laptop' AND stok >= 1");
if(mysqli_num_rows($cek_laptop) == 0){
    header("location:laptop_user.php?pesan=stok_habis");
    exit();
}

$data_laptop = mysqli_fetch_array($cek_laptop);

// Ambil id_peminjam dari session
$get_peminjam = mysqli_query($conn, "SELECT id_peminjam FROM peminjam WHERE id_akun = '$id_akun_session'");
$data_peminjam = mysqli_fetch_array($get_peminjam);
$id_peminjam = $data_peminjam['id_peminjam'];

$tgl_pinjam = date('Y-m-d H:i:s');
$tgl_kembali_rencana = date('Y-m-d H:i:s', strtotime('+1 day'));

// Insert data peminjaman dengan status 'Menunggu'
// STOK BELUM BERKURANG, nanti berkurang saat disetujui petugas
$query_pinjam = "INSERT INTO peminjaman (id_peminjam, id_laptop, tgl_pinjam, jam_pinjam, jam_kembali_rencana, tujuan, lokasi, tgl_kembali_rencana, status_peminjaman) 
                 VALUES ('$id_peminjam', '$id_laptop', '$tgl_pinjam', '$jam_pinjam', '$jam_kembali', '$tujuan', '$lokasi', '$tgl_kembali_rencana', 'Menunggu')";

if(mysqli_query($conn, $query_pinjam)){
    // Catat log
    if(function_exists('catat_log')){
        catat_log($conn, "Pengajuan Peminjaman", "Mengajukan pinjam 1 unit laptop: " . $data_laptop['kode_laptop']);
    }
    
    header("location:pinjaman_saya.php?msg=success&type=success");
} else {
    header("location:laptop_user.php?pesan=gagal");
}

exit();
?>