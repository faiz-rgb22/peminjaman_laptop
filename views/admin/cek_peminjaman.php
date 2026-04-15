<?php
session_start();
include '../../config/koneksi.php';

echo "<h2>Data Peminjaman di Database</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>ID Peminjam</th><th>ID Laptop</th><th>Status</th><th>Tgl Pinjam</th></tr>";

$query = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC");
while($row = mysqli_fetch_array($query)){
    echo "<tr>";
    echo "<td>" . $row['id_peminjaman'] . "</td>";
    echo "<td>" . $row['id_peminjam'] . "</td>";
    echo "<td>" . $row['id_laptop'] . "</td>";
    echo "<td><b>" . $row['status_peminjaman'] . "</b></td>";
    echo "<td>" . $row['tgl_pinjam'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>