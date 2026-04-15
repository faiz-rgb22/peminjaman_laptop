<?php
include '../../config/koneksi.php';

$id_akun = $_GET['id_akun'];

// Cek apakah ada peminjaman yang statusnya belum 'Selesai'
$query = mysqli_query($conn, "SELECT peminjaman.*, laptop.merk, laptop.seri 
                              FROM peminjaman 
                              JOIN laptop ON peminjaman.id_laptop = laptop.id_laptop 
                              JOIN peminjam ON peminjaman.id_peminjam = peminjam.id_peminjam
                              WHERE peminjam.id_akun = '$id_akun' AND peminjaman.status_peminjaman != 'Selesai'
                              LIMIT 1");

$data = mysqli_fetch_assoc($query);

if($data) {
    echo json_encode([
        'sedang_pinjam' => true,
        'laptop' => $data['merk'] . " " . $data['seri'],
        'tgl' => date('d M Y', strtotime($data['tgl_pinjam']))
    ]);
} else {
    echo json_encode(['sedang_pinjam' => false]);
}
?>