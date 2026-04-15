<?php
include '../../config/koneksi.php';
$jenis = $_GET['jenis'];
$prefix = ($jenis == 'Laptop') ? 'LAP' : 'INF';

$query = mysqli_query($conn, "SELECT kode_laptop FROM laptop WHERE jenis_alat = '$jenis' ORDER BY id_laptop DESC LIMIT 1");
$data = mysqli_fetch_array($query);

if ($data) {
    // Ambil angka dari kode terakhir, misal LAP-003 jadi 3
    $last_number = (int) substr($data['kode_laptop'], 4);
    $new_number = $last_number + 1;
} else {
    $new_number = 1;
}

// Format jadi 3 digit, misal 1 jadi 001
echo $prefix . "-" . str_pad($new_number, 3, "0", STR_PAD_LEFT);
?>