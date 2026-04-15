<?php
// Nyalakan pelaporan error supaya tidak layar putih lagi
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../../config/koneksi.php';

if (isset($_POST['update'])) {
    // Pastikan session id_akun ada
    if (!isset($_SESSION['id_akun'])) {
        die("Error: Sesi login tidak ditemukan. Silakan login kembali.");
    }

    $id_akun    = $_SESSION['id_akun'];
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telp    = mysqli_real_escape_string($conn, $_POST['no_telp']);

    // Logika Upload Foto
    $foto_name = $_FILES['foto']['name'];
    $foto_temp = $_FILES['foto']['tmp_name'];
    $folder    = "../../assets/img/profile/";

    // Pastikan folder tujuan ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!empty($foto_name)) {
        // Beri nama unik
        $ekstensi = pathinfo($foto_name, PATHINFO_EXTENSION);
        $foto_baru = "user_" . $id_akun . "_" . time() . "." . $ekstensi;

        // Hapus foto lama jika ada
        $cek_foto = mysqli_query($conn, "SELECT foto_profil FROM peminjam WHERE id_akun='$id_akun'");
        $f = mysqli_fetch_assoc($cek_foto);
        if (!empty($f['foto_profil']) && file_exists($folder . $f['foto_profil'])) {
            unlink($folder . $f['foto_profil']);
        }

        // Upload file
        if (move_uploaded_file($foto_temp, $folder . $foto_baru)) {
            $query = "UPDATE peminjam SET 
                      nama_siswa='$nama', 
                      email='$email', 
                      no_telp='$no_telp', 
                      foto_profil='$foto_baru' 
                      WHERE id_akun='$id_akun'";
        } else {
            die("Gagal mengunggah foto ke folder. Pastikan folder assets/img/profile memiliki izin tulis (write permission).");
        }
    } else {
        // Update tanpa ganti foto
        $query = "UPDATE peminjam SET 
                  nama_siswa='$nama', 
                  email='$email', 
                  no_telp='$no_telp' 
                  WHERE id_akun='$id_akun'";
    }

    // Eksekusi Query
    if (mysqli_query($conn, $query)) {
        header("location:profile.php?pesan=update_sukses");
        exit();
    } else {
        die("Error Database: " . mysqli_error($conn));
    }
} else {
    // Jika diakses langsung tanpa klik tombol update
    header("location:profile.php");
    exit();
}