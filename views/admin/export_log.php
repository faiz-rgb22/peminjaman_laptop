<?php
session_start();
include '../../config/koneksi.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Audit_Log_".date('Y-m-d').".xls");

$sql = mysqli_query($conn, "SELECT * FROM log_aktivitas ORDER BY id_log DESC");
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Waktu</th>
        <th>Admin</th>
        <th>Aksi</th>
        <th>Keterangan</th>
        <th>IP Address</th>
    </tr>
    <?php while($d = mysqli_fetch_array($sql)): ?>
    <tr>
        <td><?= $d['id_log'] ?></td>
        <td><?= $d['waktu'] ?></td>
        <td><?= $d['username'] ?></td>
        <td><?= $d['aksi'] ?></td>
        <td><?= $d['keterangan'] ?></td>
        <td><?= $d['ip_address'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>