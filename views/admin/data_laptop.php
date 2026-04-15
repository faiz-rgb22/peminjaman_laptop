<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Data Laptop - LAPTOPRENT</title>
    <link rel="stylesheet" href="../../assets/css/style-admin.css">
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <span>Panel Admin > <b>Data Laptop</b></span>
            <a href="laptop_tambah.php" style="background: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px;">+ Tambah Laptop</a>
        </div>

        <div class="content-body">
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <h3>Daftar Inventaris Laptop</h3>
                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                
                <table border="0" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left;">
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">No</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Kode</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Merk/Seri</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Status</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($conn, "SELECT * FROM laptop ORDER BY id_laptop DESC");
                        while($d = mysqli_fetch_array($sql)){
                            // Warna label status
                            $color = ($d['status'] == 'tersedia') ? '#27ae60' : '#e67e22';
                        ?>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo $no++; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><b><?php echo $d['kode_laptop']; ?></b></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo $d['merk']." ".$d['seri']; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <span style="color: <?php echo $color; ?>; font-weight: bold; text-transform: uppercase; font-size: 12px;">
                                    <?php echo $d['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <a href="laptop_edit.php?id=<?php echo $d['id_laptop']; ?>" style="color: #3498db; text-decoration: none; font-size: 14px; margin-right: 10px;">Edit</a>
                                <a href="laptop_hapus.php?id=<?php echo $d['id_laptop']; ?>" style="color: #e74c3c; text-decoration: none; font-size: 14px;" onclick="return confirm('Hapus laptop ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>