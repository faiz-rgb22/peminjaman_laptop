<?php
/**
 * File: user_simpan.php
 * Deskripsi: Proses penambahan user baru (siswa)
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
if (!isset($_POST['tambah_user'])) {
    header("location:user_index.php");
    exit();
}

// ============================================
// 3. SANITASI INPUT
// ============================================
$username   = mysqli_real_escape_string($conn, trim($_POST['username']));
$password   = $_POST['password'];
$nis        = mysqli_real_escape_string($conn, trim($_POST['nis']));
$nama_siswa = mysqli_real_escape_string($conn, trim($_POST['nama_siswa']));
$no_telp    = mysqli_real_escape_string($conn, trim($_POST['no_telp']));
$email      = mysqli_real_escape_string($conn, trim($_POST['email']));
$id_kelas   = mysqli_real_escape_string($conn, $_POST['id_kelas']);
$role       = 'peminjam';

// ============================================
// 4. VALIDASI INPUT (TIDAK BOLEH KOSONG)
// ============================================
$errors = [];

if (empty($username)) {
    $errors[] = "Username tidak boleh kosong";
}
if (empty($password)) {
    $errors[] = "Password tidak boleh kosong";
}
if (empty($nis)) {
    $errors[] = "NIS tidak boleh kosong";
}
if (empty($nama_siswa)) {
    $errors[] = "Nama lengkap tidak boleh kosong";
}
if (empty($no_telp)) {
    $errors[] = "No. Telepon tidak boleh kosong";
}
if (empty($email)) {
    $errors[] = "Email tidak boleh kosong";
}
if (empty($id_kelas)) {
    $errors[] = "Kelas harus dipilih";
}

// Validasi format email
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid";
}

// Validasi format nomor telepon (minimal 10 digit, maksimal 13 digit)
if (!empty($no_telp) && !preg_match('/^[0-9]{10,13}$/', $no_telp)) {
    $errors[] = "Nomor telepon harus terdiri dari 10-13 digit angka";
}

// Validasi panjang password (minimal 6 karakter)
if (!empty($password) && strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
}

if (count($errors) > 0) {
    $error_message = urlencode(implode(", ", $errors));
    header("location:user_index.php?error=" . $error_message);
    exit();
}

// ============================================
// 5. CEK DUPLIKAT USERNAME
// ============================================
$cek_user = mysqli_query($conn, "SELECT * FROM akun WHERE username = '$username'");
if (mysqli_num_rows($cek_user) > 0) {
    header("location:user_index.php?error=Username '$username' sudah digunakan, silakan pilih username lain");
    exit();
}

// ============================================
// 6. CEK DUPLIKAT NIS
// ============================================
$cek_nis = mysqli_query($conn, "SELECT * FROM peminjam WHERE nis = '$nis'");
if (mysqli_num_rows($cek_nis) > 0) {
    header("location:user_index.php?error=NIS '$nis' sudah terdaftar, silakan gunakan NIS yang valid");
    exit();
}

// ============================================
// 7. CEK DUPLIKAT EMAIL
// ============================================
$cek_email = mysqli_query($conn, "SELECT * FROM peminjam WHERE email = '$email'");
if (mysqli_num_rows($cek_email) > 0) {
    header("location:user_index.php?error=Email '$email' sudah terdaftar, silakan gunakan email lain");
    exit();
}

// ============================================
// 8. AMBIL NAMA KELAS
// ============================================
$query_k = mysqli_query($conn, "SELECT nama_kelas FROM kelas WHERE id_kelas = '$id_kelas'");
if (!$query_k || mysqli_num_rows($query_k) == 0) {
    header("location:user_index.php?error=Kelas yang dipilih tidak valid");
    exit();
}
$data_k = mysqli_fetch_assoc($query_k);
$nama_kelas_lengkap = $data_k['nama_kelas'];

// ============================================
// 9. ENKRIPSI PASSWORD (MD5 untuk kompatibilitas dengan sistem login)
// ============================================
$password_hashed = md5($password);

// ============================================
// 10. SIMPAN KE TABEL AKUN
// ============================================
$query_akun = "INSERT INTO akun (username, password, role) VALUES ('$username', '$password_hashed', '$role')";

if (!mysqli_query($conn, $query_akun)) {
    header("location:user_index.php?error=Gagal menyimpan data akun: " . urlencode(mysqli_error($conn)));
    exit();
}

$id_akun_baru = mysqli_insert_id($conn);

// ============================================
// 11. SIMPAN KE TABEL PEMINJAM
// ============================================
$query_peminjam = "INSERT INTO peminjam (id_akun, nis, nama_siswa, no_telp, email, id_kelas, nama_kelas, foto_profil) 
                   VALUES ('$id_akun_baru', '$nis', '$nama_siswa', '$no_telp', '$email', '$id_kelas', '$nama_kelas_lengkap', 'default-avatar.png')";

if (!mysqli_query($conn, $query_peminjam)) {
    // Rollback: hapus akun yang sudah tersimpan jika gagal insert peminjam
    mysqli_query($conn, "DELETE FROM akun WHERE id_akun = '$id_akun_baru'");
    header("location:user_index.php?error=Gagal menyimpan data profil: " . urlencode(mysqli_error($conn)));
    exit();
}

// ============================================
// 12. CATAT LOG AKTIVITAS
// ============================================
catat_log($conn, "Tambah", "Menambahkan user baru: $nama_siswa (NIS: $nis, Username: $username)");

// ============================================
// 13. REDIRECT DENGAN NOTIFIKASI SUKSES
// ============================================
header("location:user_index.php?success=tambah&nama=" . urlencode($nama_siswa));
exit();