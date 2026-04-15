<?php
session_start();
include '../../config/koneksi.php';

// ============================================
// 1. VALIDASI AKSES
// ============================================
if($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

include '../../layouts/header.php';

// ============================================
// 2. AMBIL DATA PEMINJAMAN AKTIF
// ============================================
// Menggunakan status 'Dipinjam' (bukan 'disetujui') sesuai dengan sistem
$sql = mysqli_query($conn, "SELECT peminjaman.*, peminjam.nama_siswa, peminjam.nis, peminjam.no_telp,
                                   laptop.merk, laptop.seri, laptop.kode_laptop,
                                   kelas.nama_kelas
                            FROM peminjaman 
                            JOIN peminjam ON peminjaman.id_peminjam = peminjam.id_peminjam 
                            JOIN laptop ON peminjaman.id_laptop = laptop.id_laptop
                            LEFT JOIN kelas ON peminjam.id_kelas = kelas.id_kelas
                            WHERE peminjaman.status_peminjaman = 'Dipinjam'
                            ORDER BY peminjaman.tgl_pinjam DESC, peminjaman.jam_pinjam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Data Peminjaman Aktif - PINJAMLAPTOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ============================================
           MODERN STYLING - DATA PEMINJAMAN AKTIF
           ============================================ */
        
        :root {
            --primary: #1e3a8a;
            --primary-dark: #0f2b6d;
            --primary-light: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #0f172a;
            --slate: #64748b;
            --bg: #f8fafc;
            --border: #e2e8f0;
            --card-bg: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            transition: var(--transition);
        }

        .content-body {
            padding: 32px;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h2 i {
            color: var(--primary);
        }

        .page-header p {
            color: var(--slate);
            font-size: 0.875rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--slate);
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-sub {
            font-size: 0.75rem;
            color: var(--slate);
            margin-top: 4px;
        }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .data-table th {
            text-align: left;
            padding: 16px 20px;
            color: var(--slate);
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .data-table td {
            padding: 16px 20px;
            font-size: 0.875rem;
            color: var(--dark);
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .data-table tbody tr {
            transition: var(--transition);
        }

        .data-table tbody tr:hover {
            background: #fafcff;
        }

        /* Student Info */
        .student-name {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .student-detail {
            font-size: 0.75rem;
            color: var(--slate);
        }

        /* Laptop Badge */
        .laptop-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: var(--primary);
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .laptop-code {
            font-size: 0.7rem;
            color: var(--slate);
            font-family: monospace;
        }

        /* Date & Time Styles */
        .date-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .date-main {
            font-weight: 600;
            color: var(--dark);
        }

        .time-info {
            font-size: 0.75rem;
            color: var(--slate);
        }

        .deadline-badge {
            display: inline-block;
            background: #fef3c7;
            color: #d97706;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 4px;
        }

        /* Action Button */
        .btn-return {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-return:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            filter: brightness(110%);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 32px;
            background: white;
            border-radius: 24px;
            border: 2px dashed var(--border);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--slate);
            font-size: 0.875rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .content-body {
                padding: 20px;
            }
            
            .page-header h2 {
                font-size: 1.5rem;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            
            .data-table th,
            .data-table td {
                padding: 12px 16px;
            }
            
            .btn-return {
                padding: 8px 16px;
                font-size: 0.7rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-container {
            animation: fadeInUp 0.5s ease forwards;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="content-body">
            <!-- Page Header -->
            <div class="page-header">
                <h2>
                    <i class="fas fa-book-open"></i>
                    Data Peminjaman Aktif
                </h2>
                <p>Daftar laptop yang sedang dipinjam dan digunakan oleh siswa</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-laptop"></i> Total Dipinjam
                    </div>
                    <div class="stat-value"><?= mysqli_num_rows($sql) ?></div>
                    <div class="stat-sub">Unit laptop sedang digunakan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-clock"></i> Hari Ini
                    </div>
                    <div class="stat-value">
                        <?php 
                        $hari_ini = date('Y-m-d');
                        $today_loan = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Dipinjam' AND DATE(tgl_pinjam)='$hari_ini'");
                        $today_count = mysqli_fetch_assoc($today_loan)['total'];
                        echo $today_count;
                        ?>
                    </div>
                    <div class="stat-sub">Peminjaman hari ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-calendar-week"></i> Minggu Ini
                    </div>
                    <div class="stat-value">
                        <?php 
                        $minggu_ini = date('Y-m-d', strtotime('monday this week'));
                        $week_loan = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Dipinjam' AND DATE(tgl_pinjam) >= '$minggu_ini'");
                        $week_count = mysqli_fetch_assoc($week_loan)['total'];
                        echo $week_count;
                        ?>
                    </div>
                    <div class="stat-sub">Sejak Senin ini</div>
                </div>
            </div>

            <!-- Table Data -->
            <?php if(mysqli_num_rows($sql) > 0): ?>
                <div class="table-container">
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Peminjam</th>
                                    <th>Laptop</th>
                                    <th>Waktu Pinjam</th>
                                    <th>Batas Pengembalian</th>
                                    <th>Aksi</th>
                                </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($d = mysqli_fetch_array($sql)): 
                                    // Hitung status deadline
                                    $tgl_kembali = new DateTime($d['tgl_kembali']);
                                    $tgl_sekarang = new DateTime();
                                    $selisih = $tgl_sekarang->diff($tgl_kembali);
                                    $is_deadline_close = ($selisih->days <= 1 && $selisih->invert == 0);
                                ?>
                                <tr>
                                    <td style="font-weight: 600;"><?= $no++ ?></td>
                                    <td>
                                        <div class="student-name">
                                            <i class="fas fa-user-graduate" style="color: var(--primary);"></i>
                                            <?= htmlspecialchars($d['nama_siswa']) ?>
                                        </div>
                                        <div class="student-detail">
                                            NIS: <?= htmlspecialchars($d['nis']) ?>
                                        </div>
                                        <?php if(!empty($d['no_telp'])): ?>
                                        <div class="student-detail">
                                            <i class="fas fa-phone-alt"></i> <?= htmlspecialchars($d['no_telp']) ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="laptop-badge">
                                            <i class="fas fa-laptop"></i>
                                            <?= htmlspecialchars($d['merk']) ?> <?= htmlspecialchars($d['seri']) ?>
                                        </div>
                                        <div class="laptop-code">
                                            Kode: <?= htmlspecialchars($d['kode_laptop']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-info">
                                            <div class="date-main">
                                                <i class="fas fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($d['tgl_pinjam'])) ?>
                                            </div>
                                            <div class="time-info">
                                                <i class="fas fa-clock"></i> <?= htmlspecialchars($d['jam_pinjam']) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-info">
                                            <div class="date-main">
                                                <i class="fas fa-calendar-check"></i> <?= date('d/m/Y', strtotime($d['tgl_kembali'])) ?>
                                            </div>
                                            <div class="time-info">
                                                <i class="fas fa-hourglass-end"></i> <?= htmlspecialchars($d['jam_kembali_rencana'] ?? '17:00') ?>
                                            </div>
                                            <?php if($is_deadline_close): ?>
                                                <div class="deadline-badge">
                                                    <i class="fas fa-exclamation-triangle"></i> Mendekati deadline
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="proses_kembali.php?id_peminjaman=<?= $d['id_peminjaman'] ?>&id_laptop=<?= $d['id_laptop'] ?>" 
                                           class="btn-return"
                                           onclick="return confirmReturn('<?= htmlspecialchars($d['nama_siswa']) ?>', '<?= htmlspecialchars($d['merk'] . ' ' . $d['seri']) ?>')">
                                            <i class="fas fa-undo-alt"></i> Proses Kembali
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Tidak Ada Laptop yang Sedang Dipinjam</h3>
                    <p>Saat ini tidak ada peminjaman aktif. Semua laptop tersedia.</p>
                    <p style="margin-top: 8px; font-size: 0.8rem;">Semua barang telah dikembalikan ✓</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ============================================
    // CONFIRMATION MODAL WITH SWEETALERT2
    // ============================================
    
    function confirmReturn(namaSiswa, laptop) {
        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            html: `Apakah Anda yakin ingin memproses pengembalian laptop <strong>${laptop}</strong> dari <strong>${namaSiswa}</strong>?<br><br>
                   <span style="font-size: 0.8rem;">Pastikan laptop dalam kondisi baik dan semua perlengkapan lengkap.</span>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Kembalikan!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'px-5 py-2 text-sm font-medium',
                cancelButton: 'px-5 py-2 text-sm font-medium'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang memproses pengembalian',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirect to return process
                window.location.href = event.currentTarget.href;
            }
        });
        
        return false;
    }
    
    // ============================================
    // ADD ANIMATION FOR STAT CARDS
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

<?php include '../../layouts/footer.php'; ?>