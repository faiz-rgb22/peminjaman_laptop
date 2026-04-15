<?php
session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// Ambil data dari form
$kode_laptop = mysqli_real_escape_string($conn, $_POST['kode_laptop']);
$jenis_alat = mysqli_real_escape_string($conn, $_POST['jenis_alat']);
$id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
$seri = mysqli_real_escape_string($conn, $_POST['seri']);
$stok = mysqli_real_escape_string($conn, $_POST['stok']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

// Ambil nama merk dari kategori
$get_kat = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori = '$id_kategori'");
$data_kat = mysqli_fetch_array($get_kat);
$nama_merk = $data_kat['nama_kategori'];

// Proses Upload Foto
$folder = "../../assets/img/laptop/";

// Buat folder jika belum ada
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

$foto_name = $_FILES['foto_laptop']['name'];
$foto_temp = $_FILES['foto_laptop']['tmp_name'];
$foto_size = $_FILES['foto_laptop']['size'];
$ekstensi = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
$ekstensi_valid = ['jpg', 'jpeg', 'png'];

// Validasi file
if (!in_array($ekstensi, $ekstensi_valid)) {
    header("location:laptop_index.php?pesan=error_ekstensi");
    exit();
}

if ($foto_size > 2 * 1024 * 1024) {
    header("location:laptop_index.php?pesan=error_ukuran");
    exit();
}

// Buat nama file baru
$new_foto = "laptop_" . time() . "_" . rand(100, 999) . "." . $ekstensi;

if(move_uploaded_file($foto_temp, $folder . $new_foto)) {
    // Query INSERT tanpa kondisi_laptop, dengan stok
    $query = "INSERT INTO laptop (kode_laptop, jenis_alat, id_kategori, merk, seri, stok, status, foto_laptop) 
              VALUES ('$kode_laptop', '$jenis_alat', '$id_kategori', '$nama_merk', '$seri', '$stok', '$status', '$new_foto')";
    
    if(mysqli_query($conn, $query)) {
        catat_log($conn, "Tambah", "Menambah laptop baru: $nama_merk ($kode_laptop) - Stok: $stok");
        header("location:laptop_index.php?pesan=success");
    } else {
        // Hapus file yang sudah terupload jika query gagal
        if(file_exists($folder . $new_foto)) {
            unlink($folder . $new_foto);
        }
        header("location:laptop_index.php?pesan=error_query");
    }
} else {
    header("location:laptop_index.php?pesan=error_upload");
}
exit();
?>