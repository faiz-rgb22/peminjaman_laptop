<?php
/**
 * Halaman: Data Peminjaman Alat
 * Deskripsi: Menampilkan dan mengelola data peminjaman dengan fitur filter tanggal range
 * Author: Sistem Peminjaman Laptop
 */

session_start();
include '../../config/koneksi.php';

// ============================================
// 1. VALIDASI AKSES (Admin & Petugas)
// ============================================
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// ============================================
// 2. FILTER TANGGAL RANGE
// ============================================
$tanggal_mulai = isset($_GET['tanggal_mulai']) ? mysqli_real_escape_string($conn, $_GET['tanggal_mulai']) : '';
$tanggal_selesai = isset($_GET['tanggal_selesai']) ? mysqli_real_escape_string($conn, $_GET['tanggal_selesai']) : '';

// Set default tanggal jika kosong (7 hari terakhir)
if(empty($tanggal_mulai) && empty($tanggal_selesai)) {
    $tanggal_mulai = date('Y-m-d', strtotime('-7 days'));
    $tanggal_selesai = date('Y-m-d');
}

// ============================================
// 3. QUERY UTAMA DENGAN FILTER TANGGAL RANGE
// ============================================
$query_str = "SELECT p.*, s.nama_siswa, s.nis, l.kode_laptop, l.seri, k.nama_kategori 
              FROM peminjaman p
              LEFT JOIN peminjam s ON p.id_peminjam = s.id_peminjam
              LEFT JOIN laptop l ON p.id_laptop = l.id_laptop
              LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
              WHERE 1=1";

// Tambahkan filter berdasarkan range tanggal
if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $query_str .= " AND DATE(p.tgl_pinjam) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
} elseif (!empty($tanggal_mulai)) {
    $query_str .= " AND DATE(p.tgl_pinjam) >= '$tanggal_mulai'";
} elseif (!empty($tanggal_selesai)) {
    $query_str .= " AND DATE(p.tgl_pinjam) <= '$tanggal_selesai'";
}

$query_str .= " ORDER BY p.tgl_pinjam DESC, p.jam_pinjam DESC";
$sql = mysqli_query($conn, $query_str);

// ============================================
// 4. STATISTIK BERDASARKAN FILTER
// ============================================
// Total transaksi berdasarkan filter
$stats_query = "SELECT COUNT(*) as total FROM peminjaman WHERE 1=1";
if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $stats_query .= " AND DATE(tgl_pinjam) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
}
$total_trx = mysqli_fetch_assoc(mysqli_query($conn, $stats_query))['total'];

// Sedang dipinjam berdasarkan filter
$stats_query_aktif = "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Dipinjam'";
if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $stats_query_aktif .= " AND DATE(tgl_pinjam) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
}
$total_pinjam_aktif = mysqli_fetch_assoc(mysqli_query($conn, $stats_query_aktif))['total'];

// Selesai berdasarkan filter
$stats_query_selesai = "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman='Selesai'";
if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $stats_query_selesai .= " AND DATE(tgl_pinjam) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
}
$total_selesai = mysqli_fetch_assoc(mysqli_query($conn, $stats_query_selesai))['total'];

// Format tanggal untuk ditampilkan
$tanggal_mulai_display = !empty($tanggal_mulai) ? date('d/m/Y', strtotime($tanggal_mulai)) : '-';
$tanggal_selesai_display = !empty($tanggal_selesai) ? date('d/m/Y', strtotime($tanggal_selesai)) : '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - PINJAMLAPTOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* ============================================
           MODERN STYLING - DATA PEMINJAMAN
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
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 32px 40px;
            transition: var(--transition);
        }

        /* Header Section */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .header-section h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .filter-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 180px;
        }

        .filter-group label {
            display: block;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--slate);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .filter-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 0.875rem;
            transition: var(--transition);
            font-family: inherit;
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-filter {
            background: var(--primary);
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-filter:hover {
            background: var(--primary-dark);
        }

        .btn-reset {
            background: var(--slate);
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-reset:hover {
            background: #475569;
        }

        .filter-info {
            margin-top: 12px;
            padding: 8px 12px;
            background: #eff6ff;
            border-radius: 10px;
            font-size: 0.75rem;
            color: var(--primary);
            display: inline-block;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 20px 24px;
            border-radius: 20px;
            border: 1px solid var(--border);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
        }

        .stat-label {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--slate);
            letter-spacing: 0.5px;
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
            margin-top: 6px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .btn-export {
            padding: 10px 20px;
            border-radius: 12px;
            color: white;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-export:hover {
            transform: translateY(-2px);
            filter: brightness(110%);
        }

        .btn-excel {
            background: #1d6f42;
        }

        .btn-pdf {
            background: #dc2626;
        }

        .btn-print {
            background: #475569;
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        table th {
            text-align: left;
            padding: 16px 20px;
            color: var(--slate);
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 0.875rem;
            color: var(--dark);
        }

        table tbody tr:hover {
            background: #fafcff;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .badge-laptop {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-infocus {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-dipinjam {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #166534;
        }

        /* Action Links */
        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
            margin-right: 6px;
        }

        .action-return {
            background: #dcfce7;
            color: #166534;
        }

        .action-return:hover {
            background: #166534;
            color: white;
        }

        .action-print {
            background: #f1f5f9;
            color: var(--slate);
        }

        .action-print:hover {
            background: var(--slate);
            color: white;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            border-radius: 28px;
            width: 90%;
            max-width: 550px;
            max-height: 85vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            padding: 24px 28px;
            color: white;
            text-align: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .modal-body {
            padding: 28px;
        }

        .modal-footer {
            padding: 20px 28px 28px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 12px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding: 24px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .filter-row {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .filter-actions {
                width: 100%;
            }
            
            .btn-filter, .btn-reset {
                flex: 1;
                justify-content: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-export {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <!-- Header -->
        <div class="header-section">
            <h2><i class="fas fa-book-open" style="color: var(--primary); margin-right: 12px;"></i> Data Peminjaman</h2>
            <button onclick="$('#modalAdd').fadeIn()" class="btn-primary">
                <i class="fas fa-plus"></i> Pinjaman Baru
            </button>
        </div>

        <!-- Filter Section dengan Range Tanggal -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i> Filter Data Peminjaman
            </div>
            <form action="" method="GET" id="filterForm">
                <div class="filter-row">
                    <div class="filter-group">
                        <label><i class="fas fa-calendar-alt"></i> Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="filter-input" value="<?= $tanggal_mulai ?>">
                    </div>
                    <div class="filter-group">
                        <label><i class="fas fa-calendar-alt"></i> Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="filter-input" value="<?= $tanggal_selesai ?>">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-search"></i> Terapkan Filter
                        </button>
                        <a href="peminjaman_index.php" class="btn-reset">
                            <i class="fas fa-undo-alt"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
            <?php if(!empty($tanggal_mulai) && !empty($tanggal_selesai)): ?>
            <div class="filter-info">
                <i class="fas fa-info-circle"></i> Menampilkan data dari <strong><?= $tanggal_mulai_display ?></strong> s.d <strong><?= $tanggal_selesai_display ?></strong>
            </div>
            <?php endif; ?>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value"><?= number_format($total_trx) ?></div>
                <div class="stat-sub">Periode terpilih</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value" style="color: var(--warning);"><?= number_format($total_pinjam_aktif) ?></div>
                <div class="stat-sub">Laptop belum dikembalikan</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Selesai</div>
                <div class="stat-value" style="color: var(--success);"><?= number_format($total_selesai) ?></div>
                <div class="stat-sub">Telah dikembalikan</div>
            </div>
        </div>

        <!-- Export Buttons -->
        <div class="action-buttons">
            <a href="export_excel.php?<?= http_build_query(['tanggal_mulai' => $tanggal_mulai, 'tanggal_selesai' => $tanggal_selesai]) ?>" class="btn-export btn-excel">
                <i class="fas fa-file-excel"></i> Export Excel (<?= $tanggal_mulai_display ?> - <?= $tanggal_selesai_display ?>)
            </a>
            <a href="export_pdf.php?<?= http_build_query(['tanggal_mulai' => $tanggal_mulai, 'tanggal_selesai' => $tanggal_selesai]) ?>" target="_blank" class="btn-export btn-pdf">
                <i class="fas fa-file-pdf"></i> Export PDF (<?= $tanggal_mulai_display ?> - <?= $tanggal_selesai_display ?>)
            </a>
            <button onclick="window.print()" class="btn-export btn-print">
                <i class="fas fa-print"></i> Cetak Halaman
            </button>
        </div>

        <!-- Table Data -->
        <div class="table-container">
            <div class="table-wrapper">
                 <table>
                    <thead>
                         <tr>
                            <th>Peminjam</th>
                            <th>Alat (Kategori)</th>
                            <th>Waktu Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($sql) > 0): ?>
                            <?php while($p = mysqli_fetch_array($sql)): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($p['nama_siswa']) ?></strong><br>
                                        <small style="color: var(--slate);">NIS: <?= htmlspecialchars($p['nis']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge <?= strpos(strtolower($p['nama_kategori']), 'laptop') !== false ? 'badge-laptop' : 'badge-infocus' ?>">
                                            <i class="fas <?= strpos(strtolower($p['nama_kategori']), 'laptop') !== false ? 'fa-laptop' : 'fa-video' ?>"></i>
                                            <?= htmlspecialchars($p['nama_kategori']) ?>
                                        </span><br>
                                        <strong><?= htmlspecialchars($p['seri']) ?></strong><br>
                                        <small style="color: var(--slate);">Kode: <?= htmlspecialchars($p['kode_laptop']) ?></small>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?><br>
                                        <i class="fas fa-clock"></i> <?= htmlspecialchars($p['jam_pinjam']) ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $p['status_peminjaman'] == 'Dipinjam' ? 'badge-dipinjam' : 'badge-selesai' ?>">
                                            <i class="fas <?= $p['status_peminjaman'] == 'Dipinjam' ? 'fa-book-open' : 'fa-check-circle' ?>"></i>
                                            <?= $p['status_peminjaman'] == 'Dipinjam' ? 'Dipinjam' : 'Selesai' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($p['status_peminjaman'] == 'Dipinjam'): ?>
                                            <a href="peminjaman_kembali.php?id=<?= $p['id_peminjaman'] ?>" class="action-link action-return" onclick="return confirm('Apakah yakin ingin mengembalikan alat ini?')">
                                                <i class="fas fa-undo-alt"></i> Kembali
                                            </a>
                                        <?php endif; ?>
                                        <a href="cetak_nota.php?id=<?= $p['id_peminjaman'] ?>" target="_blank" class="action-link action-print">
                                            <i class="fas fa-print"></i> Nota
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 60px;">
                                    <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
                                    <h4 style="color: #475569;">Tidak ada data peminjaman</h4>
                                    <p style="color: #94a3b8;">Tidak ditemukan data untuk periode <?= $tanggal_mulai_display ?> - <?= $tanggal_selesai_display ?></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Peminjaman -->
<div id="modalAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Input Peminjaman Baru</h3>
        </div>
        <form action="peminjaman_simpan.php" method="POST" class="modal-body">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.75rem; color: var(--slate);">Pilih Peminjam</label>
                <select name="id_peminjam" class="js-select2" style="width: 100%;" required>
                    <option value="">-- Cari nama siswa --</option>
                    <?php 
                    $s_sql = mysqli_query($conn, "SELECT id_peminjam, nama_siswa, nis FROM peminjam ORDER BY nama_siswa");
                    while($s = mysqli_fetch_array($s_sql)) {
                        echo "<option value='{$s['id_peminjam']}'>{$s['nama_siswa']} ({$s['nis']})</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.75rem; color: var(--slate);">Pilih Alat</label>
                <select name="id_laptop" class="js-select2" style="width: 100%;" required>
                    <option value="">-- Pilih laptop/infocus --</option>
                    <?php 
                    $l_sql = mysqli_query($conn, "SELECT l.*, k.nama_kategori FROM laptop l JOIN kategori k ON l.id_kategori = k.id_kategori WHERE l.status='tersedia' ORDER BY k.nama_kategori, l.seri");
                    while($l = mysqli_fetch_array($l_sql)) {
                        $icon = (strpos(strtolower($l['nama_kategori']), 'laptop') !== false) ? "💻" : "📽️";
                        echo "<option value='{$l['id_laptop']}'>$icon {$l['nama_kategori']} - {$l['seri']} ({$l['kode_laptop']})</option>";
                    }
                    ?>
                </select>
            </div>

            <div style="display: flex; gap: 12px; margin-bottom: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.75rem; color: var(--slate);">Tujuan</label>
                    <input type="text" name="tujuan" placeholder="Contoh: Belajar, Presentasi" class="filter-input" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.75rem; color: var(--slate);">Lokasi</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Lab Komputer, Ruang Kelas" class="filter-input" required>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-save"></i> Simpan Transaksi
            </button>
        </form>
        <div class="modal-footer">
            <button type="button" onclick="$('#modalAdd').fadeOut()" style="width: 100%; background: none; border: none; padding: 12px; cursor: pointer; color: var(--slate); font-weight: 600;">
                <i class="fas fa-times"></i> Batal
            </button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // ============================================
    // FUNGSI FILTER TANGGAL RANGE
    // ============================================
    
    // Inisialisasi Select2
    $(document).ready(function() {
        $('.js-select2').select2({
            dropdownParent: $('#modalAdd'),
            placeholder: 'Pilih opsi...',
            allowClear: true
        });
    });
    
    // Validasi tanggal sebelum submit
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        const tanggalMulai = document.getElementById('tanggal_mulai').value;
        const tanggalSelesai = document.getElementById('tanggal_selesai').value;
        
        if (tanggalMulai && tanggalSelesai && tanggalMulai > tanggalSelesai) {
            e.preventDefault();
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai!');
        }
    });
    
    // ============================================
    // MODAL FUNCTIONS
    // ============================================
    
    // Tutup modal dengan ESCAPE
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            $('#modalAdd').fadeOut();
        }
    });
    
    // Tutup modal saat klik di luar
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            $(event.target).fadeOut();
        }
    }
    
    // ============================================
    // SHORTCUT: ENTER untuk filter
    // ============================================
    document.getElementById('tanggal_mulai').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('filterForm').submit();
        }
    });
    
    document.getElementById('tanggal_selesai').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('filterForm').submit();
        }
    });
</script>

</body>
</html>