<?php
session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

// Petugas dan admin bisa edit
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// Cek apakah ada ID yang dikirim
if(!isset($_POST['id_laptop'])){
    header("location:data_laptop.php?pesan=error");
    exit();
}

$id_laptop = mysqli_real_escape_string($conn, $_POST['id_laptop']);
$kode_laptop = mysqli_real_escape_string($conn, $_POST['kode_laptop']);
$jenis_alat = mysqli_real_escape_string($conn, $_POST['jenis_alat']);
$id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
$seri = mysqli_real_escape_string($conn, $_POST['seri']);
$status = mysqli_real_escape_string($conn, $_POST['status']);
$stok = mysqli_real_escape_string($conn, $_POST['stok']);

// Ambil nama merk dari kategori
$get_kat = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori = '$id_kategori'");
$data_kat = mysqli_fetch_array($get_kat);
$nama_merk = $data_kat['nama_kategori'];

$foto_baru = null;
$folder = "../../assets/img/laptop/";

// Proses upload foto jika ada
if (isset($_FILES['foto_laptop']) && $_FILES['foto_laptop']['error'] == 0 && $_FILES['foto_laptop']['size'] > 0) {
    $foto_name = $_FILES['foto_laptop']['name'];
    $foto_temp = $_FILES['foto_laptop']['tmp_name'];
    $foto_size = $_FILES['foto_laptop']['size'];
    $ekstensi = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];

    if (in_array($ekstensi, $ekstensi_valid) && $foto_size <= 2 * 1024 * 1024) {
        $foto_baru = "laptop_" . time() . "_" . rand(100, 999) . "." . $ekstensi;
        
        // Hapus foto lama
        $cek_foto = mysqli_query($conn, "SELECT foto_laptop FROM laptop WHERE id_laptop='$id_laptop'");
        $f = mysqli_fetch_assoc($cek_foto);
        if (!empty($f['foto_laptop']) && $f['foto_laptop'] != 'default.jpg' && file_exists($folder . $f['foto_laptop'])) {
            unlink($folder . $f['foto_laptop']);
        }
        
        move_uploaded_file($foto_temp, $folder . $foto_baru);
    }
}

// Update query
if ($foto_baru) {
    $query = "UPDATE laptop SET 
              kode_laptop = '$kode_laptop',
              jenis_alat = '$jenis_alat',
              id_kategori = '$id_kategori',
              merk = '$nama_merk',
              seri = '$seri',
              status = '$status',
              stok = '$stok',
              foto_laptop = '$foto_baru'
              WHERE id_laptop = '$id_laptop'";
} else {
    $query = "UPDATE laptop SET 
              kode_laptop = '$kode_laptop',
              jenis_alat = '$jenis_alat',
              id_kategori = '$id_kategori',
              merk = '$nama_merk',
              seri = '$seri',
              status = '$status',
              stok = '$stok'
              WHERE id_laptop = '$id_laptop'";
}

if (mysqli_query($conn, $query)) {
    catat_log($conn, "Edit", "Mengupdate data laptop: $nama_merk ($kode_laptop)");
    header("location:data_laptop.php?pesan=update_success");
} else {
    header("location:data_laptop.php?pesan=update_gagal");
}
exit();
?>