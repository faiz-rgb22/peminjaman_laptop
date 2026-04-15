<?php
session_start();
include '../../config/koneksi.php';
include '../../config/fungsi_log.php';

// 1. Proteksi Keamanan
if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// 2. Ambil ID dari URL
if(isset($_GET['id'])){
    $id_akun = mysqli_real_escape_string($conn, $_GET['id']);

    // 3. Cegah Admin menghapus dirinya sendiri
    if($id_akun == $_SESSION['id_akun']){
        header("location:user_index.php?pesan=self_delete_denied");
        exit();
    }

    // Catat log sebelum hapus akun
    catat_log($conn, "Hapus", "menghapus akun siswa ID: $id_akun");

    // 4. Proses Hapus (Gunakan Transaksi agar aman)
    mysqli_begin_transaction($conn);

    try {

        // Hapus di tabel peminjam dulu (karena ada relasi ke id_akun)
        mysqli_query($conn, "DELETE FROM peminjam WHERE id_akun = '$id_akun'");
        
        // Baru hapus di tabel akun
        mysqli_query($conn, "DELETE FROM akun WHERE id_akun = '$id_akun'");

        // Jika semua berhasil, simpan perubahan
        mysqli_commit($conn);
        header("location:user_index.php?pesan=hapus_berhasil");

    } catch (mysqli_sql_exception $exception) {

        // Jika ada error, batalkan semua
        mysqli_rollback($conn);
        header("location:user_index.php?pesan=hapus_gagal");

    }

} else {
    header("location:user_index.php");
}
?>