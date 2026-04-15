<?php
/**
 * File: user_update_proses.php
 * Deskripsi: Proses update data user
 * Author: Sistem Peminjaman Laptop
 */

session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

// ============================================
// 1. VALIDASI AKSES
// ============================================
if ($_SESSION['role'] != 'admin') {
    header("location:../../index.php?pesan=denied");
    exit();
}

// ============================================
// 2. VALIDASI FORM SUBMISSION
// ============================================
if (!isset($_POST['update'])) {
    header("location:user_index.php");
    exit();
}

// ============================================
// 3. AMBIL DATA DARI FORM
// ============================================
$id_akun    = mysqli_real_escape_string($conn, $_POST['id_akun']);
$username   = mysqli_real_escape_string($conn, trim($_POST['username']));
$role       = mysqli_real_escape_string($conn, $_POST['role']);
$password   = $_POST['password'];
$nama_siswa = mysqli_real_escape_string($conn, trim($_POST['nama_siswa']));
$nis        = mysqli_real_escape_string($conn, trim($_POST['nis']));
$no_telp    = mysqli_real_escape_string($conn, trim($_POST['no_telp']));
$email      = mysqli_real_escape_string($conn, trim($_POST['email']));
$id_kelas   = mysqli_real_escape_string($conn, $_POST['id_kelas']);

// ============================================
// 4. VALIDASI DATA
// ============================================
$errors = [];

if (empty($username)) {
    $errors[] = "Username tidak boleh kosong";
}
if (empty($nama_siswa) && $role == 'peminjam') {
    $errors[] = "Nama siswa tidak boleh kosong untuk role peminjam";
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid";
}
if (!empty($no_telp) && !preg_match('/^[0-9]{10,13}$/', $no_telp)) {
    $errors[] = "Nomor telepon harus terdiri dari 10-13 digit angka";
}
if (!empty($password) && strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
}

if (count($errors) > 0) {
    $error_message = urlencode(implode(", ", $errors));
    header("location:user_index.php?error=" . $error_message);
    exit();
}

// ============================================
// 5. CEK DUPLIKAT USERNAME (kecuali untuk user yang sama)
// ============================================
$cek_user = mysqli_query($conn, "SELECT * FROM akun WHERE username = '$username' AND id_akun != '$id_akun'");
if (mysqli_num_rows($cek_user) > 0) {
    header("location:user_index.php?error=Username '$username' sudah digunakan oleh user lain");
    exit();
}

// ============================================
// 6. UPDATE TABEL AKUN
// ============================================
if (!empty($password)) {
    // Update dengan password baru
    $password_hashed = md5($password);
    $query_akun = "UPDATE akun SET username = '$username', password = '$password_hashed', role = '$role' WHERE id_akun = '$id_akun'";
} else {
    // Update tanpa password
    $query_akun = "UPDATE akun SET username = '$username', role = '$role' WHERE id_akun = '$id_akun'";
}

if (!mysqli_query($conn, $query_akun)) {
    header("location:user_index.php?error=Gagal mengupdate data akun: " . urlencode(mysqli_error($conn)));
    exit();
}

// ============================================
// 7. UPDATE TABEL PEMINJAM (jika role adalah peminjam)
// ============================================
if ($role == 'peminjam') {
    // Ambil nama kelas
    $query_k = mysqli_query($conn, "SELECT nama_kelas FROM kelas WHERE id_kelas = '$id_kelas'");
    $nama_kelas_lengkap = $query_k ? mysqli_fetch_assoc($query_k)['nama_kelas'] : '';
    
    $query_peminjam = "UPDATE peminjam SET 
                       nama_siswa = '$nama_siswa',
                       nis = '$nis',
                       no_telp = '$no_telp',
                       email = '$email',
                       id_kelas = '$id_kelas',
                       nama_kelas = '$nama_kelas_lengkap'
                       WHERE id_akun = '$id_akun'";
    
    if (!mysqli_query($conn, $query_peminjam)) {
        header("location:user_index.php?error=Gagal mengupdate data profil: " . urlencode(mysqli_error($conn)));
        exit();
    }
}

// ============================================
// 8. CATAT LOG AKTIVITAS
// ============================================
catat_log($conn, "Edit", "Mengupdate data user ID: $id_akun (Username: $username)");

// ============================================
// 9. REDIRECT DENGAN NOTIFIKASI SUKSES
// ============================================
header("location:user_index.php?success=edit&nama=" . urlencode($username));
exit();