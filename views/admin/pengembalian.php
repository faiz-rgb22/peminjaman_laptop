<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Ambil data peminjaman yang statusnya 'Pengembalian' (menunggu verifikasi)
$query = "SELECT p.*, 
                 s.nama_siswa, s.nis,
                 l.id_laptop, l.kode_laptop, l.seri, l.stok,
                 k.nama_kategori
          FROM peminjaman p
          JOIN peminjam s ON p.id_peminjam = s.id_peminjam
          JOIN laptop l ON p.id_laptop = l.id_laptop
          JOIN kategori k ON l.id_kategori = k.id_kategori
          WHERE p.status_peminjaman = 'Pengembalian'";

if ($search != "") {
    $query .= " AND (s.nama_siswa LIKE '%$search%' OR l.kode_laptop LIKE '%$search%')";
}

$query .= " ORDER BY p.tgl_pinjam DESC";
$sql = mysqli_query($conn, $query);
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Pengembalian</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; margin: 0; }
        .wrapper { display: flex; }
        .main-content { flex: 1; margin-left: 260px; padding: 30px; }
        .table-container { background: white; padding: 20px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
        .badge-waiting { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
        .btn-terima { background: #10b981; color: white; border: none; padding: 6px 15px; border-radius: 8px; cursor: pointer; }
        .btn-terima:hover { background: #059669; }
        .btn-tolak { background: #ef4444; color: white; border: none; padding: 6px 15px; border-radius: 8px; cursor: pointer; }
        .btn-tolak:hover { background: #dc2626; }
        select { padding: 6px 10px; border-radius: 8px; border: 1px solid #ddd; }
        .alert-success { background: #dcfce7; color: #15803d; padding: 12px; border-radius: 12px; margin-bottom: 20px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 12px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <h2>Verifikasi Pengembalian</h2>
        <p>Daftar pengajuan pengembalian dari siswa yang perlu diverifikasi</p>

        <?php if($pesan == 'sukses'): ?>
            <div class="alert-success">✅ Pengembalian berhasil diverifikasi! Stok telah ditambahkan.</div>
        <?php elseif($pesan == 'gagal'): ?>
            <div class="alert-error">❌ Gagal memproses pengembalian!</div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Unit Laptop</th>
                        <th>Kode</th>
                        <th>Stok</th>
                        <th>Tgl Pinjam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($sql) > 0): ?>
                        <?php while($d = mysqli_fetch_array($sql)): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($d['nama_siswa']) ?></strong><br>
                                <small><?= htmlspecialchars($d['nis']) ?></small>
                                <br><span class="badge-waiting">⏳ Menunggu Verifikasi</span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($d['nama_kategori']) ?></strong><br>
                                <small><?= htmlspecialchars($d['seri']) ?></small>
                            </td>
                            <td><b><?= htmlspecialchars($d['kode_laptop']) ?></b></td>
                            <td>
                                <span style="background:#dcfce7; padding:4px 8px; border-radius:8px;"><?= $d['stok'] ?> Unit</span>
                                <div style="font-size: 11px;">↓ Jadi <?= $d['stok'] + 1 ?> Unit</div>
                            </td>
                            <td><?= date('d/m/Y', strtotime($d['tgl_pinjam'])) ?><br><small><?= $d['jam_pinjam'] ?></small></td>
                            <td>
                                <form action="proses_verifikasi_pengembalian.php" method="POST" onsubmit="return confirm('Yakin ingin memverifikasi pengembalian ini?')">
                                    <input type="hidden" name="id_peminjaman" value="<?= $d['id_peminjaman'] ?>">
                                    <input type="hidden" name="id_laptop" value="<?= $d['id_laptop'] ?>">
                                    <select name="kondisi" required style="margin-bottom: 5px; width: 100%;">
                                        <option value="baik">✅ Bagus</option>
                                        <option value="rusak">❌ Rusak</option>
                                    </select>
                                    <div style="display: flex; gap: 5px;">
                                        <button type="submit" name="action" value="terima" class="btn-terima">Terima</button>
                                        <button type="submit" name="action" value="tolak" class="btn-tolak">Tolak</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 50px;">
                                📭 Tidak ada pengajuan pengembalian yang perlu diverifikasi
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>