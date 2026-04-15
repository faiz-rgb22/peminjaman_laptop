<?php
// Script ini mengecek siapa saja yang telat dan memasukkan ke tabel notifikasi
$tgl_sekarang = date('Y-m-d');

// Cari peminjaman yang statusnya masih 'Dipinjam' tapi sudah lewat tanggal kembali
$sql_cek = mysqli_query($conn, "SELECT p.*, l.merk FROM peminjaman p 
                                JOIN laptop l ON p.id_laptop = l.id_laptop 
                                WHERE p.status_peminjaman = 'Dipinjam' 
                                AND p.tgl_kembali < '$tgl_sekarang'");

while($row = mysqli_fetch_assoc($sql_cek)) {
    $id_p = $row['id_peminjam'];
    $merk = $row['merk'];
    $pesan = "Waktu pinjam laptop $merk sudah habis. Segera kembalikan ke Lab!";
    
    // Cek dulu, jangan sampai kirim pesan yang sama berulang kali di hari yang sama
    $cek_double = mysqli_query($conn, "SELECT id_notif FROM notifikasi 
                                       WHERE id_peminjam = '$id_p' 
                                       AND pesan = '$pesan' 
                                       AND status = 'belum_dibaca'");
                                       
    if(mysqli_num_rows($cek_double) == 0) {
        mysqli_query($conn, "INSERT INTO notifikasi (id_peminjam, pesan, status) 
                             VALUES ('$id_p', '$pesan', 'belum_dibaca')");
    }
}
?>