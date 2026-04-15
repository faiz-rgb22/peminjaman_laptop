<?php
session_start();
include '../config/koneksi.php';
include '../config/fungsi_log.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // cek user berdasarkan username dan role
    $query = mysqli_query($conn, "SELECT * FROM akun WHERE username='$username' AND role='$role'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {

        // cek password (support password lama & hash)
        if (password_verify($password, $data['password']) || $data['password'] == $password) {

            // LOGIN BERHASIL
            $_SESSION['id_akun']  = $data['id_akun'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role'];

            // catat log
            catat_log($conn, "Login", "User {$data['username']} berhasil masuk sebagai {$data['role']}");

            // redirect sesuai role (fitur lama tetap ada)
            header("location:../views/" . $data['role'] . "/dashboard.php");
            exit();

        } else {

            // PASSWORD SALAH
            catat_log($conn, "Login Gagal", "Username [$username] password salah");

            header("location:login.php?pesan=password_salah&role=$role");
            exit();
        }

    } else {

        // USERNAME / ROLE SALAH
        catat_log($conn, "Login Gagal", "Username [$username] tidak ditemukan dengan role [$role]");

        header("location:login.php?pesan=username_salah&role=$role");
        exit();
    }
}
?>