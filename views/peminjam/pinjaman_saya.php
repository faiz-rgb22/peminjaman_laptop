<?php
session_start();
include '../../config/koneksi.php';

/**
 * 1. PROTEKSI AKSES & KEAMANAN
 * Memastikan hanya user dengan role 'peminjam' yang bisa melihat halaman ini.
 */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'peminjam'){
    header("location:../../index.php?pesan=denied");
    exit();
}

/**
 * 2. PENGAMBILAN DATA USER
 * Mengambil ID Peminjam berdasarkan session id_akun untuk relasi database yang tepat.
 */
$id_akun = $_SESSION['id_akun'];
$query_user = mysqli_query($conn, "SELECT id_peminjam FROM peminjam WHERE id_akun = '$id_akun'");
$data_user = mysqli_fetch_assoc($query_user);

if(!$data_user){
    die("Kesalahan Sistem: Profil peminjam tidak ditemukan. Silakan hubungi admin.");
}

$id_peminjam = $data_user['id_peminjam'];

/**
 * 3. QUERY DATA PEMINJAMAN
 * Menampilkan semua peminjaman yang:
 * - Masih dalam status 'Dipinjam' (aktif)
 * - ATAU status 'Menunggu' (belum disetujui) agar user tahu sedang menunggu
 */
$query_str = "SELECT p.*, l.merk, l.seri, l.kode_laptop, l.foto_laptop 
              FROM peminjaman p 
              JOIN laptop l ON p.id_laptop = l.id_laptop 
              WHERE p.id_peminjam = '$id_peminjam' 
              AND p.status_peminjaman IN ('Dipinjam', 'Menunggu')
              ORDER BY 
                CASE 
                    WHEN p.status_peminjaman = 'Menunggu' THEN 1
                    WHEN p.status_peminjaman = 'Dipinjam' THEN 2
                END,
                p.tgl_pinjam DESC";

$sql = mysqli_query($conn, $query_str);

// Hitung jumlah peminjaman yang menunggu
$count_menunggu = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_peminjam = '$id_peminjam' AND status_peminjaman = 'Menunggu'");
$total_menunggu = mysqli_fetch_assoc($count_menunggu)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman Saya | Laptop Lab</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-500: #64748b;
            --slate-800: #1e293b;
            --glass: rgba(255, 255, 255, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: var(--slate-800);
            line-height: 1.6;
        }

        .main-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* HEADER SECTION */
        .page-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 1.75rem;
            letter-spacing: -0.5px;
            color: var(--slate-800);
        }

        .page-header p {
            color: var(--slate-500);
            font-size: 0.95rem;
        }

        /* Pending Alert */
        .pending-alert {
            background: #fef3c7;
            border-left: 4px solid var(--warning);
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pending-alert i {
            font-size: 1.2rem;
            color: var(--warning);
        }

        .pending-alert span {
            font-size: 0.875rem;
            color: #92400e;
        }

        .pending-alert strong {
            font-weight: 800;
        }

        /* Alert Message */
        .alert-message {
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* CARD CONTAINER */
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            padding: 10px;
        }

        /* TABLE STYLING */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background-color: var(--slate-50);
            padding: 18px 20px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--slate-500);
            border-bottom: 1px solid var(--slate-100);
        }

        td {
            padding: 20px;
            background-color: white;
            border-bottom: 1px solid var(--slate-100);
            transition: 0.2s;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: var(--slate-50);
        }

        /* Status Row - Menunggu */
        tr.status-menunggu td {
            background-color: #fffbeb;
            border-left: 3px solid var(--warning);
        }

        tr.status-menunggu:hover td {
            background-color: #fef9e6;
        }

        /* LAPTOP INFO ITEM */
        .item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-icon {
            width: 48px;
            height: 48px;
            background: var(--slate-100);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .item-name {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--slate-800);
        }

        .item-sub {
            font-size: 0.8rem;
            color: var(--slate-500);
        }

        /* BADGE */
        .badge-code {
            display: inline-block;
            padding: 4px 10px;
            background: #eef2ff;
            color: var(--primary);
            border-radius: 8px;
            font-family: monospace;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .badge-location {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            color: var(--slate-500);
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-dipinjam {
            background: #dcfce7;
            color: #15803d;
        }

        .status-menunggu {
            background: #fef3c7;
            color: #b45309;
        }

        /* BUTTON */
        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--warning), #fbbf24);
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-kembali:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
            filter: brightness(1.1);
        }

        .btn-disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .btn-disabled:hover {
            transform: none;
            filter: none;
        }

        /* ALERT EMPTY STATE */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
        }

        .empty-state h3 {
            font-weight: 700;
            color: var(--slate-800);
        }

        .empty-state p {
            color: var(--slate-500);
            margin-bottom: 25px;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        tr { animation: fadeIn 0.4s ease forwards; }

        /* Responsive */
        @media (max-width: 768px) {
            .main-wrapper {
                margin: 20px auto;
            }
            
            .page-header h2 {
                font-size: 1.35rem;
            }
            
            th, td {
                padding: 12px;
            }
            
            .btn-kembali {
                padding: 8px 12px;
                font-size: 0.75rem;
            }
            
            .item-info {
                gap: 10px;
            }
            
            .item-icon {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<?php include '../../includes/navbar.php'; ?>

<div class="main-wrapper">
    <div class="page-header">
        <div>
            <h2>Pinjaman Saya</h2>
            <p>Kelola perangkat yang sedang Anda gunakan atau menunggu persetujuan.</p>
        </div>
    </div>

    <!-- Display Messages -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert-message alert-<?php echo $_GET['type'] ?? 'success'; ?>">
            <i class="fas <?php 
                echo ($_GET['type'] == 'success') ? 'fa-check-circle' : 
                     (($_GET['type'] == 'error') ? 'fa-exclamation-triangle' : 'fa-info-circle'); 
            ?>"></i>
            <?php 
                if($_GET['msg'] == 'success') echo "✅ Permintaan pengembalian berhasil dikirim! Petugas akan segera memproses.";
                if($_GET['msg'] == 'error') echo "❌ Terjadi kesalahan, silakan coba lagi!";
                if($_GET['msg'] == 'invalid') echo "⚠️ Data peminjaman tidak valid!";
                if($_GET['msg'] == 'already_returned') echo "⚠️ Peminjaman ini sudah dikembalikan atau sudah diproses!";
                if($_GET['msg'] == 'not_approved') echo "⚠️ Peminjaman belum disetujui, tidak dapat dikembalikan!";
            ?>
        </div>
    <?php endif; ?>

    <!-- Alert untuk peminjaman yang menunggu -->
    <?php if($total_menunggu > 0): ?>
    <div class="pending-alert">
        <i class="fas fa-clock"></i>
        <span>⏳ Anda memiliki <strong><?php echo $total_menunggu; ?></strong> permintaan peminjaman yang sedang menunggu persetujuan petugas lab. <br>Silakan tunggu konfirmasi dari petugas. Pengembalian hanya bisa dilakukan setelah peminjaman disetujui.</span>
    </div>
    <?php endif; ?>

    <div class="glass-card">
        <?php if(mysqli_num_rows($sql) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Detail Perangkat</th>
                            <th>Kode Unit</th>
                            <th>Waktu Peminjaman</th>
                            <th>Lokasi Penggunaan</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </thead>
                    <tbody>
                        <?php while($d = mysqli_fetch_array($sql)): 
                            $is_menunggu = ($d['status_peminjaman'] == 'Menunggu');
                            $row_class = $is_menunggu ? 'status-menunggu' : '';
                        ?>
                        <tr class="<?php echo $row_class; ?>">
                            <td>
                                <div class="item-info">
                                    <div class="item-icon">💻</div>
                                    <div>
                                        <div class="item-name"><?php echo htmlspecialchars($d['merk']); ?></div>
                                        <div class="item-sub"><?php echo htmlspecialchars($d['seri']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-code"><?php echo $d['kode_laptop']; ?></span>
                            </td>
                            <td>
                                <div style="font-weight: 600; font-size: 0.9rem;">
                                    <?php echo date('d M Y', strtotime($d['tgl_pinjam'])); ?>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--slate-500);">
                                    Pukul <?php echo date('H:i', strtotime($d['jam_pinjam'])); ?> WIB
                                </div>
                            </td>
                            <td>
                                <div class="badge-location">
                                    📍 <?php echo htmlspecialchars($d['lokasi']); ?>
                                </div>
                            </td>
                            <td>
                                <?php if($is_menunggu): ?>
                                    <span class="status-badge status-menunggu">
                                        ⏳ Menunggu Persetujuan
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-dipinjam">
                                        ✅ Sedang Dipinjam
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($is_menunggu): ?>
                                    <button class="btn-kembali btn-disabled" disabled onclick="return false;">
                                        🔒 Tunggu Persetujuan
                                    </button>
                                    <div style="font-size: 0.7rem; color: var(--slate-500); margin-top: 5px;">
                                        *Belum bisa dikembalikan
                                    </div>
                                <?php else: ?>
                                    <a href="javascript:void(0)" 
                                       onclick="confirmKembali('<?php echo $d['id_peminjaman']; ?>', '<?php echo addslashes($d['merk'] . ' ' . $d['seri']); ?>')" 
                                       class="btn-kembali">
                                       🔄 Kembalikan
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-icon">📂</span>
                <h3>Tidak Ada Pinjaman Aktif</h3>
                <p>Saat ini Anda tidak memiliki peminjaman aktif atau yang sedang menunggu persetujuan.</p>
                <a href="dashboard.php" style="color: var(--primary); text-decoration: none; font-weight: 700; font-size: 0.9rem;">
                    ← Kembali ke Katalog Laptop
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmKembali(id, namaLaptop) {
        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            html: `Apakah Anda yakin ingin mengembalikan laptop <strong>${namaLaptop}</strong>?<br><br>
                   <span style="font-size: 0.85rem;">Pengembalian akan direkam dan laptop akan diperiksa oleh petugas lab.</span>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Kembalikan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mengirim permintaan pengembalian',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                // Redirect ke proses_kembali_peminjam.php dengan path yang benar
                window.location.href = 'proses_kembali_peminjam.php?id=' + id;
            }
        });
        return false;
    }
</script>

</body>
</html>