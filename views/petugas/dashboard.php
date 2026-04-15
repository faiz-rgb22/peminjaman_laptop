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

// ============================================
// 2. AMBIL DATA STATISTIK
// ============================================
// Menunggu Konfirmasi
$pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Menunggu'");
$total_pending = mysqli_fetch_assoc($pending)['total'];

// Sedang Dipinjam
$dipinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Dipinjam'");
$total_dipinjam = mysqli_fetch_assoc($dipinjam)['total'];

// Total Aset Laptop
$laptop = mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop");
$total_laptop = mysqli_fetch_assoc($laptop)['total'];

// Laptop Tersedia
$tersedia = mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE status='tersedia'");
$total_tersedia = mysqli_fetch_assoc($tersedia)['total'];

// Peminjaman Hari Ini
$hari_ini = date('Y-m-d');
$peminjaman_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE DATE(tgl_pinjam) = '$hari_ini'");
$total_hari_ini = mysqli_fetch_assoc($peminjaman_hari_ini)['total'];

// Pengembalian Hari Ini
$pengembalian_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE DATE(tgl_kembali) = '$hari_ini' AND status_peminjaman='Selesai'");
$total_kembali_hari_ini = mysqli_fetch_assoc($pengembalian_hari_ini)['total'];

// ============================================
// 3. AMBIL DATA PEMINJAMAN TERBARU
// ============================================
$recent_loans = mysqli_query($conn, "SELECT p.*, s.nama_siswa, l.seri, l.kode_laptop 
                                     FROM peminjaman p
                                     LEFT JOIN peminjam s ON p.id_peminjam = s.id_peminjam
                                     LEFT JOIN laptop l ON p.id_laptop = l.id_laptop
                                     ORDER BY p.tgl_pinjam DESC, p.jam_pinjam DESC 
                                     LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Dashboard Petugas - PINJAMLAPTOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ============================================
           MODERN DASHBOARD STYLES - PETUGAS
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
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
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

        /* Topbar */
        .topbar {
            background: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .welcome-text {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-text i {
            font-size: 1.25rem;
            color: var(--primary);
        }

        .welcome-text strong {
            color: var(--dark);
            font-weight: 700;
        }

        .date-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 0.875rem;
            color: var(--slate);
        }

        .date-badge i {
            color: var(--primary);
        }

        /* Content Body */
        .content-body {
            padding: 32px;
        }

        /* Header Section */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: var(--slate);
            font-size: 0.875rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid var(--border);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            transform: scaleX(0);
            transition: var(--transition);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-header small {
            color: var(--slate);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .stat-icon.success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
        }

        .stat-icon.info {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .stat-sub {
            font-size: 0.75rem;
            color: var(--slate);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 12px 28px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--dark);
            padding: 12px 28px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--bg);
            transform: translateY(-2px);
            border-color: var(--primary-light);
        }

        /* Recent Activity Section */
        .recent-section {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-header h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h3 i {
            color: var(--primary);
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .view-all:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background: var(--bg);
        }

        .data-table th {
            text-align: left;
            padding: 14px 20px;
            color: var(--slate);
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 14px 20px;
            font-size: 0.8125rem;
            color: var(--dark);
            border-bottom: 1px solid var(--border);
        }

        .data-table tbody tr {
            transition: var(--transition);
        }

        .data-table tbody tr:hover {
            background: var(--bg);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-borrowed {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-returned {
            background: #dcfce7;
            color: #166534;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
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
            
            .topbar {
                padding: 12px 20px;
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-outline {
                justify-content: center;
            }
            
            .section-header {
                flex-direction: column;
                text-align: center;
            }
            
            .data-table th, 
            .data-table td {
                padding: 10px 12px;
            }
        }

        /* Animations */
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

        .stat-card {
            animation: fadeInUp 0.5s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.15s; }
        .stat-card:nth-child(4) { animation-delay: 0.2s; }
        
        .recent-section {
            animation: fadeInUp 0.5s ease 0.25s forwards;
            opacity: 0;
            animation-fill-mode: forwards;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar.php'; ?>

    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="welcome-text">
                <i class="fas fa-user-circle"></i>
                <span>Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> 👋</span>
            </div>
            <div class="date-badge">
                <i class="fas fa-calendar-alt"></i>
                <span><?php echo date('l, d F Y'); ?></span>
            </div>
        </div>

        <div class="content-body">
            <!-- Page Header -->
            <div class="page-header">
                <h2>Dashboard Petugas</h2>
                <p>Pantau aktivitas peminjaman laptop dan kelola persetujuan dengan mudah</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card" onclick="window.location.href='persetujuan.php'">
                    <div class="stat-header">
                        <small>Menunggu Konfirmasi</small>
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($total_pending) ?></div>
                    <div class="stat-sub">Pengajuan perlu diproses</div>
                </div>

                <div class="stat-card" onclick="window.location.href='data_peminjaman.php'">
                    <div class="stat-header">
                        <small>Sedang Dipinjam</small>
                        <div class="stat-icon success">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($total_dipinjam) ?></div>
                    <div class="stat-sub">Laptop belum dikembalikan</div>
                </div>

                <div class="stat-card" onclick="window.location.href='../laptop/index.php'">
                    <div class="stat-header">
                        <small>Total Aset Laptop</small>
                        <div class="stat-icon primary">
                            <i class="fas fa-laptop"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($total_laptop) ?></div>
                    <div class="stat-sub">Total unit laptop</div>
                </div>

                <div class="stat-card" onclick="window.location.href='../laptop/index.php?status=tersedia'">
                    <div class="stat-header">
                        <small>Laptop Tersedia</small>
                        <div class="stat-icon info">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($total_tersedia) ?></div>
                    <div class="stat-sub">Siap dipinjam</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="persetujuan.php" class="btn-primary">
                    <i class="fas fa-clipboard-list"></i> Lihat Persetujuan
                    <?php if($total_pending > 0): ?>
                        <span style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 20px; font-size: 0.7rem;"><?= $total_pending ?></span>
                    <?php endif; ?>
                </a>
                <a href="../petugas/kelola_laptop.php" class="btn-outline">
                    <i class="fas fa-laptop"></i> Kelola Laptop
                </a>
                <a href="data_peminjaman.php" class="btn-outline">
                    <i class="fas fa-exchange-alt"></i> Riwayat Peminjaman
                </a>
            </div>

            <!-- Recent Activity Section -->
            <div class="recent-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-history"></i>
                        Aktivitas Terbaru
                    </h3>
                    <a href="data_peminjaman.php" class="view-all">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="table-wrapper">
                    <?php if(mysqli_num_rows($recent_loans) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Laptop</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                </thead>
                            <tbody>
                                <?php while($loan = mysqli_fetch_assoc($recent_loans)): 
                                    $status = $loan['status_peminjaman'];
                                    $status_class = '';
                                    $status_text = '';
                                    
                                    if($status == 'Menunggu') {
                                        $status_class = 'status-pending';
                                        $status_text = 'Menunggu';
                                    } elseif($status == 'Dipinjam') {
                                        $status_class = 'status-borrowed';
                                        $status_text = 'Dipinjam';
                                    } else {
                                        $status_class = 'status-returned';
                                        $status_text = 'Selesai';
                                    }
                                ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($loan['nama_siswa']) ?></strong>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($loan['seri']) ?><br>
                                            <small style="color: var(--slate);"><?= htmlspecialchars($loan['kode_laptop']) ?></small>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($loan['tgl_pinjam'])) ?></td>
                                        <td><?= htmlspecialchars($loan['jam_pinjam']) ?></td>
                                        <td>
                                            <span class="status-badge <?= $status_class ?>">
                                                <i class="fas <?= $status == 'Menunggu' ? 'fa-clock' : ($status == 'Dipinjam' ? 'fa-book-open' : 'fa-check-circle') ?>"></i>
                                                <?= $status_text ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <p>Belum ada aktivitas peminjaman</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Font Awesome if not already included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script>
    // Add animation delay for stat cards
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        card.style.animationDelay = `${0.05 * (index + 1)}s`;
    });
    
    // Add hover effect for stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>

</body>
</html>