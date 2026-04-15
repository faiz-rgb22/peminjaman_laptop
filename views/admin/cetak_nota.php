<?php
include '../../config/koneksi.php';
$id = $_GET['id'];
$p = mysqli_fetch_array(mysqli_query($conn, "SELECT p.*, s.nama_siswa, s.nis, l.seri, k.nama_kategori 
    FROM peminjaman p 
    JOIN peminjam s ON p.id_peminjam = s.id_peminjam 
    JOIN laptop l ON p.id_laptop = l.id_laptop 
    JOIN kategori k ON l.id_kategori = k.id_kategori 
    WHERE p.id_peminjaman = '$id'"));
?>
<body onload="window.print()">
    <div style="width: 300px; font-family: courier; font-size: 12px;">
        <h3 style="text-align:center;">BUKTI PINJAM ALAT</h3>
        <hr>
        Nama  : <?= $p['nama_siswa'] ?><br>
        Alat  : <?= $p['nama_kategori'] ?> <?= $p['seri'] ?><br>
        Tgl   : <?= $p['tgl_pinjam'] ?><br>
        Status: <?= $p['status_peminjaman'] ?><br>
        Denda : <?= number_format($p['denda']) ?><br>
        <hr>
        <p style="text-align:center;">Harap dikembalikan sebelum jam 17:00</p>
    </div>
</body>