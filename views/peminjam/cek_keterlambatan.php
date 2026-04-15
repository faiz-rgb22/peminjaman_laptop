<?php
// Pastikan koneksi sudah di-include
include '../../config/koneksi.php';

$tgl_sekarang = date('Y-m-d');

// 1. Cari peminjaman yang melewati batas (Overdue)
$cek_overdue = mysqli_query($conn, "SELECT p.*, l.merk FROM peminjaman p 
                                    JOIN laptop l ON p.id_laptop = l.id_laptop
                                    WHERE p.tgl_kembali < '$tgl_sekarang' 
                                    AND p.status_peminjaman = 'Dipinjam'");

while ($row = mysqli_fetch_assoc($cek_overdue)) {
    $id_peminjam = $row['id_peminjam'];
    $merk = $row['merk'];
    $tgl_deadline = date('d M Y', strtotime($row['tgl_kembali']));
    
    $pesan = "⚠️ PERINGATAN: Batas waktu peminjaman laptop ($merk) telah berakhir pada $tgl_deadline. Mohon segera kembalikan ke Lab.";

    // 2. Cek apakah notifikasi serupa sudah pernah dikirim hari ini (agar tidak spam)
    $cek_notif = mysqli_query($conn, "SELECT * FROM notifikasi 
                                      WHERE id_peminjam = '$id_peminjam' 
                                      AND pesan LIKE '%$merk%' 
                                      AND DATE(tgl_notif) = '$tgl_sekarang'");

    if (mysqli_num_rows($cek_notif) == 0) {
        // 3. Masukkan ke tabel notifikasi
        mysqli_query($conn, "INSERT INTO notifikasi (id_peminjam, pesan) VALUES ('$id_peminjam', '$pesan')");
    }
}
?>