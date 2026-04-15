<?php
include '../../config/koneksi.php';

// Memberitahu browser bahwa ini adalah file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Peminjaman_Laptop.xls");
?>

<h2>LAPORAN PEMINJAMAN ALAT SEKOLAH</h2>
<h2>SMK NEGERI 1 CISARUA</h2>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>NIS</th>
            <th>Kategori</th>
            <th>Seri Alat</th>
            <th>Kode Alat</th>
            <th>Tgl Pinjam</th>
            <th>Jam Pinjam</th>
            <th>Tujuan</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Denda</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $sql = mysqli_query($conn, "SELECT p.*, s.nama_siswa, s.nis, l.kode_laptop, l.seri, k.nama_kategori 
                                    FROM peminjaman p
                                    LEFT JOIN peminjam s ON p.id_peminjam = s.id_peminjam
                                    LEFT JOIN laptop l ON p.id_laptop = l.id_laptop
                                    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
                                    ORDER BY p.id_peminjaman DESC");
        while($d = mysqli_fetch_array($sql)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_siswa']; ?></td>
            <td><?= $d['nis']; ?></td>
            <td><?= $d['nama_kategori']; ?></td>
            <td><?= $d['seri']; ?></td>
            <td><?= $d['kode_laptop']; ?></td>
            <td><?= $d['tgl_pinjam']; ?></td>
            <td><?= $d['jam_pinjam']; ?></td>
            <td><?= $d['tujuan']; ?></td>
            <td><?= $d['lokasi']; ?></td>
            <td><?= $d['status_peminjaman']; ?></td>
            <td><?= $d['denda']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>