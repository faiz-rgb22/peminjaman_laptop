<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah ada ID yang dikirim melalui URL
if(isset($_GET['id'])){
    $id_peminjaman = mysqli_real_escape_string($conn, $_GET['id']);
    
    // PENTING: Gunakan 'menunggu' sesuai isi database kamu, bukan 'pending'
    // Kita tambahkan filter id_peminjam agar user tidak bisa iseng hapus punya orang lain lewat URL
    $id_akun = $_SESSION['id_akun'];
    $cari_siswa = mysqli_query($conn, "SELECT id_peminjam FROM peminjam WHERE id_akun = '$id_akun'");
    $siswa = mysqli_fetch_assoc($cari_siswa);
    $id_peminjam = $siswa['id_peminjam'];

    // Eksekusi hapus hanya jika status masih 'menunggu'
    $query = "DELETE FROM peminjaman WHERE id_peminjaman = '$id_peminjaman' 
              AND id_peminjam = '$id_peminjam' 
              AND status_peminjaman = 'menunggu'";
    
    if(mysqli_query($conn, $query)){
        // Jika berhasil, balik ke riwayat dengan pesan sukses
        header("location:riwayat.php?pesan=batal_berhasil");
    } else {
        // Jika gagal karena masalah database
        header("location:riwayat.php?pesan=batal_gagal");
    }
} else {
    // Jika mencoba akses file langsung tanpa ID
    header("location:riwayat.php");
}
?>