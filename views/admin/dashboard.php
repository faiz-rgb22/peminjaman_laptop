<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// Statistik Dasar
$t_siswa  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjam"))['total'];
$t_laptop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop"))['total'];
$t_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Dipinjam'"))['total'];
$t_ready  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE status='tersedia'"))['total'];
$t_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='menunggu'"))['total'];

// Data untuk Grafik (7 Hari Terakhir)
$label_grafik = [];
$data_grafik  = [];
for($i=6; $i>=0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i day"));
    $label_grafik[] = date('d M', strtotime($tgl));
    
    $sql_g = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE tgl_pinjam = '$tgl'");
    $res_g = mysqli_fetch_assoc($sql_g);
    $data_grafik[] = $res_g['total'];
}

// Data untuk Grafik Status Peminjaman
$status_data = [
    'Dipinjam' => $t_pinjam,
    'Menunggu' => $t_pending,
    'Selesai' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Selesai'"))['total']
];

// Data untuk Aktivitas Terbaru
$recent_activities = mysqli_query($conn, "SELECT p.*, s.nama_siswa, l.merk, l.seri 
                                          FROM peminjaman p 
                                          JOIN peminjam s ON p.id_peminjam = s.id_peminjam 
                                          JOIN laptop l ON p.id_laptop = l.id_laptop 
                                          ORDER BY p.tgl_pinjam DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LAPTOPRENT</title>
    <link rel="stylesheet" href="../../assets/css/style-admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* ============================================
           MODERN ADMIN DASHBOARD STYLES
           ============================================ */
        
        :root {
            --primary: #1e3a8a;
            --primary-dark: #0f2b6d;
            --primary-light: #3b82f6;
            --secondary: #60a5fa;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --bg: #f8fafc;
            --dark: #0f172a;
            --slate: #64748b;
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

        /* Wrapper Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 32px 40px;
            transition: var(--transition);
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            padding: 16px 24px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
        }

        .topbar-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-info i {
            font-size: 20px;
            color: var(--primary);
        }

        .topbar-info span {
            color: var(--slate);
            font-size: 0.875rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--bg);
            padding: 8px 16px;
            border-radius: 40px;
        }

        .user-info i {
            font-size: 18px;
            color: var(--primary);
        }

        .user-info strong {
            color: var(--dark);
            font-weight: 600;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .page-header p {
            color: var(--slate);
            font-size: 0.875rem;
        }

        /* Stats Cards Grid */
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

        .stat-icon.blue {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: white;
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .stat-sub {
            font-size: 0.75rem;
            color: var(--slate);
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        /* Chart Cards */
        .chart-card {
            background: var(--card-bg);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .chart-card:hover {
            box-shadow: var(--shadow-md);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-header h3 i {
            color: var(--primary);
            font-size: 1.125rem;
        }

        .chart-period {
            font-size: 0.75rem;
            color: var(--slate);
            background: var(--bg);
            padding: 4px 12px;
            border-radius: 20px;
        }

        canvas {
            max-height: 280px;
            width: 100%;
        }

        /* Recent Activity Table */
        .activity-card {
            background: var(--card-bg);
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: var(--transition);
        }

        .activity-card:hover {
            box-shadow: var(--shadow-md);
        }

        .activity-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .activity-header h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .activity-header h3 i {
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
            padding: 16px 20px;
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

        .status-badge.borrowed {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.completed {
            background: #e0f2fe;
            color: #075985;
        }

        /* Quick Actions */
        .quick-actions {
            background: var(--card-bg);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid var(--border);
        }

        .quick-actions h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: var(--bg);
            border-radius: 16px;
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            border-color: var(--primary);
        }

        .action-btn i {
            font-size: 18px;
            width: 24px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding: 24px;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 16px;
            }
            
            .topbar {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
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

        .stat-card, .chart-card, .activity-card, .quick-actions {
            animation: fadeInUp 0.5s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.15s; }
        .stat-card:nth-child(4) { animation-delay: 0.2s; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-info">
                <i class="fas fa-chart-line"></i>
                <span>Panel Administrator</span>
            </div>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                <span style="color: var(--slate);">• Administrator</span>
            </div>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h2>Dashboard Ringkasan</h2>
            <p>Selamat datang kembali, Administrator! Berikut adalah statistik aktivitas peminjaman terkini.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <small>Total Siswa Terdaftar</small>
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($t_siswa) ?></div>
                <div class="stat-sub">Siswa aktif dalam sistem</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <small>Unit Laptop</small>
                    <div class="stat-icon green">
                        <i class="fas fa-laptop"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $t_ready ?> / <?= $t_laptop ?></div>
                <div class="stat-sub">Tersedia dari total unit</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <small>Sedang Dipinjam</small>
                    <div class="stat-icon orange">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($t_pinjam) ?></div>
                <div class="stat-sub">Laptop sedang digunakan</div>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Chart 1: Tren Peminjaman -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-line"></i> Tren Peminjaman</h3>
                    <span class="chart-period">7 Hari Terakhir</span>
                </div>
                <canvas id="loanTrendChart"></canvas>
            </div>

            <!-- Chart 2: Status Peminjaman -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-pie"></i> Status Peminjaman</h3>
                    <span class="chart-period">Distribusi</span>
                </div>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-card">
            <div class="activity-header">
                <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
                <a href="../peminjaman/peminjaman_index.php" class="view-all">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Laptop</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($activity = mysqli_fetch_assoc($recent_activities)): 
                            $status = $activity['status_peminjaman'];
                            $badge_class = '';
                            if($status == 'Dipinjam') $badge_class = 'borrowed';
                            elseif($status == 'menunggu') $badge_class = 'pending';
                            else $badge_class = 'completed';
                            
                            $status_text = $status == 'menunggu' ? 'Menunggu' : $status;
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($activity['nama_siswa']) ?></strong></td>
                            <td><?= htmlspecialchars($activity['merk']) ?> <?= htmlspecialchars($activity['seri']) ?></td>
                            <td><?= date('d M Y', strtotime($activity['tgl_pinjam'])) ?></td>
                            <td>
                                <span class="status-badge <?= $badge_class ?>">
                                    <i class="fas <?= $status == 'Dipinjam' ? 'fa-book' : ($status == 'menunggu' ? 'fa-clock' : 'fa-check') ?>"></i>
                                    <?= $status_text ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions" style="margin-top: 24px;">
            <h3><i class="fas fa-bolt"></i> Akses Cepat</h3>
            <div class="actions-grid">
                <a href="../admin/laptop_index.php" class="action-btn">
                    <i class="fas fa-laptop"></i>
                    <span>Kelola Laptop</span>
                </a>
                <a href="../admin/user_index.php" class="action-btn">
                    <i class="fas fa-users"></i>
                    <span>Kelola Siswa</span>
                </a>
                <a href="../admin/pengembalian.php" class="action-btn">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Data Pengembalian</span>
                </a>
                <a href="../admin/log_index.php" class="action-btn">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Chart 1: Tren Peminjaman (Line Chart)
    const trendCtx = document.getElementById('loanTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_grafik) ?>,
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: <?= json_encode($data_grafik) ?>,
                borderColor: '#1e3a8a',
                backgroundColor: 'rgba(30, 58, 138, 0.05)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#1e3a8a',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#3b82f6',
                pointHoverBorderColor: 'white'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { 
                legend: { 
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { size: 11, weight: '500' }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    padding: 12,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 11 },
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        stepSize: 1,
                        font: { size: 11 },
                        precision: 0
                    },
                    grid: {
                        color: '#e2e8f0',
                        drawBorder: false
                    }
                },
                x: { 
                    grid: { display: false },
                    ticks: {
                        font: { size: 11 }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Chart 2: Status Peminjaman (Doughnut Chart)
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Dipinjam', 'Menunggu', 'Selesai'],
            datasets: [{
                data: [<?= $status_data['Dipinjam'] ?>, <?= $status_data['Menunggu'] ?>, <?= $status_data['Selesai'] ?>],
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        font: { size: 11, weight: '500' },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => ({
                                text: `${label}: ${data.datasets[0].data[i]}`,
                                fillStyle: data.datasets[0].backgroundColor[i],
                                hidden: false,
                                index: i
                            }));
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    padding: 10,
                    titleFont: { size: 12 },
                    bodyFont: { size: 11 },
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return `${context.label}: ${context.raw} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Add animation delay for stat cards
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        card.style.animationDelay = `${0.05 * (index + 1)}s`;
    });
</script>

</body>
</html>