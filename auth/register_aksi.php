<?php
include '../config/koneksi.php';

if (isset($_POST['register'])) {
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = $_POST['password']; 
    $role       = 'peminjam';

    $nis         = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_siswa  = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $no_telp     = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $id_kelas    = $_POST['id_kelas'];

    // --- VALIDASI DATA DUPLIKAT ---
    
    // Cek Username
    $cek_user = mysqli_query($conn, "SELECT * FROM akun WHERE username='$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        header("location:register.php?pesan=username_ada");
        exit();
    }

    // Cek NIS
    $cek_nis = mysqli_query($conn, "SELECT * FROM peminjam WHERE nis='$nis'");
    if (mysqli_num_rows($cek_nis) > 0) {
        header("location:register.php?pesan=nis_ada");
        exit();
    }

    // Cek Nomor Telepon
    $cek_telp = mysqli_query($conn, "SELECT * FROM peminjam WHERE no_telp='$no_telp'");
    if (mysqli_num_rows($cek_telp) > 0) {
        header("location:register.php?pesan=telp_ada");
        exit();
    }

    // Cek Email
    $cek_email = mysqli_query($conn, "SELECT * FROM peminjam WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        header("location:register.php?pesan=email_ada");
        exit();
    }

    // --- PROSES SIMPAN ---

    // Ambil nama kelas
    $query_k = mysqli_query($conn, "SELECT nama_kelas FROM kelas WHERE id_kelas = '$id_kelas'");
    $data_k  = mysqli_fetch_assoc($query_k);
    $nama_kelas_lengkap = $data_k['nama_kelas'];

    $query_akun = mysqli_query($conn, "INSERT INTO akun (username, password, role) VALUES ('$username', '$password', '$role')");

    if ($query_akun) {
        $id_akun_baru = mysqli_insert_id($conn);
        $query_peminjam = mysqli_query($conn, "INSERT INTO peminjam (id_akun, nis, nama_siswa, no_telp, email, id_kelas, nama_kelas) 
                        VALUES ('$id_akun_baru', '$nis', '$nama_siswa', '$no_telp', '$email', '$id_kelas', '$nama_kelas_lengkap')");

        if ($query_peminjam) {
            header("location:login.php?pesan=berhasil_daftar");
            exit();
        }
    }
}
?>