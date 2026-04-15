<?php
session_start();
include '../../config/koneksi.php';
include '../../layouts/header.php';

// ============================================
// 1. VALIDASI AKSES
// ============================================
if($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// ============================================
// 2. AMBIL DATA PEMINJAMAN MENUNGGU
// ============================================
$sql = "SELECT peminjaman.*, peminjam.nama_siswa, peminjam.nis, peminjam.no_telp, peminjam.email,
               laptop.merk, laptop.seri, laptop.kode_laptop, 
               kelas.nama_kelas 
        FROM peminjaman 
        LEFT JOIN peminjam ON peminjaman.id_peminjam = peminjam.id_peminjam
        LEFT JOIN laptop ON peminjaman.id_laptop = laptop.id_laptop
        LEFT JOIN kelas ON peminjam.id_kelas = kelas.id_kelas
        WHERE peminjaman.status_peminjaman = 'Menunggu'
        ORDER BY peminjaman.tgl_pinjam DESC, peminjaman.jam_pinjam DESC";
$query = mysqli_query($conn, $sql);

$cek_data = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman = 'Menunggu'");
$r_cek = mysqli_fetch_assoc($cek_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Persetujuan Peminjaman - PINJAMLAPTOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ============================================
           MODERN STYLING - PERSETUJUAN PEMINJAMAN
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

        .pending-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fef3c7;
            color: #d97706;
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 12px;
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
        }

        .laptop-badge i {
            font-size: 0.75rem;
        }

        /* Time Styles */
        .time-start {
            font-weight: 700;
            color: var(--success);
        }

        .time-end {
            font-weight: 700;
            color: var(--danger);
        }

        /* Purpose & Location */
        .purpose-text {
            font-size: 0.8125rem;
            color: var(--dark);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .location-text {
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-approve {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--success);
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-approve:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .btn-reject {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--danger);
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-reject:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        /* Alert Message */
        .alert-message {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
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
            
            .data-table th,
            .data-table td {
                padding: 12px 16px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 6px;
            }
            
            .btn-approve, .btn-reject {
                justify-content: center;
                width: 100%;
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
            <!-- Display Messages -->
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert-message alert-<?php echo $_GET['type'] ?? 'success'; ?>">
                    <i class="fas <?php echo ($_GET['type'] == 'success') ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                    <?php 
                        if($_GET['msg'] == 'approved') echo "Peminjaman berhasil disetujui!";
                        if($_GET['msg'] == 'rejected') echo "Peminjaman berhasil ditolak!";
                        if($_GET['msg'] == 'error') echo "Terjadi kesalahan, silakan coba lagi!";
                        if($_GET['msg'] == 'invalid') echo "Data peminjaman tidak ditemukan!";
                        if($_GET['msg'] == 'already_processed') echo "Peminjaman sudah diproses sebelumnya!";
                    ?>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <h2>
                    <i class="fas fa-clipboard-list"></i>
                    Persetujuan Peminjaman
                </h2>
                <p>Validasi dan kelola permintaan peminjaman laptop dari siswa</p>
                <div class="pending-badge">
                    <i class="fas fa-clock"></i>
                    <span>Ditemukan <strong><?php echo $r_cek['total']; ?></strong> permintaan yang perlu divalidasi</span>
                </div>
            </div>

            <?php if ($r_cek['total'] == 0): ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Semua Beres!</h3>
                    <p>Tidak ada antrean pengajuan peminjaman saat ini.</p>
                    <p style="margin-top: 8px; font-size: 0.8rem;">Semua permintaan telah diproses ✓</p>
                </div>
            <?php else: ?>
                <!-- Data Table -->
                <div class="table-container">
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                 <tr>
                                    <th>Peminjam</th>
                                    <th>Laptop</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Tujuan & Lokasi</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td>
                                        <div class="student-name">
                                            <i class="fas fa-user-graduate" style="color: var(--primary); font-size: 0.75rem;"></i>
                                            <?php echo htmlspecialchars($row['nama_siswa']); ?>
                                        </div>
                                        <div class="student-detail">
                                            NIS: <?php echo htmlspecialchars($row['nis']); ?> | 
                                            <?php echo htmlspecialchars($row['nama_kelas']); ?>
                                        </div>
                                        <?php if(!empty($row['no_telp'])): ?>
                                        <div class="student-detail">
                                            <i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($row['no_telp']); ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="laptop-badge">
                                            <i class="fas fa-laptop"></i>
                                            <?php echo htmlspecialchars($row['merk']); ?> <?php echo htmlspecialchars($row['seri']); ?>
                                        </span>
                                        <div class="student-detail" style="margin-top: 4px;">
                                            Kode: <?php echo htmlspecialchars($row['kode_laptop']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-alt" style="color: var(--slate);"></i>
                                        <?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?>
                                    </td>
                                    <td>
                                        <div class="time-start">
                                            <i class="fas fa-play-circle"></i> <?php echo htmlspecialchars($row['jam_pinjam']); ?>
                                        </div>
                                        <div class="time-end">
                                            <i class="fas fa-stop-circle"></i> <?php echo htmlspecialchars($row['jam_kembali_rencana']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="purpose-text">
                                            <i class="fas fa-bullseye"></i>
                                            <?php echo htmlspecialchars($row['tujuan']); ?>
                                        </div>
                                        <div class="location-text">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($row['lokasi']); ?>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="action-buttons">
                                            <a href="javascript:void(0)" 
                                               onclick="confirmApproval('<?php echo $row['id_peminjaman']; ?>', '<?php echo addslashes($row['nama_siswa']); ?>', '<?php echo addslashes($row['merk'] . ' ' . $row['seri']); ?>', 'approve')" 
                                               class="btn-approve">
                                                <i class="fas fa-check-circle"></i> Setuju
                                            </a>
                                            <a href="javascript:void(0)" 
                                               onclick="confirmApproval('<?php echo $row['id_peminjaman']; ?>', '<?php echo addslashes($row['nama_siswa']); ?>', '<?php echo addslashes($row['merk'] . ' ' . $row['seri']); ?>', 'reject')" 
                                               class="btn-reject">
                                                <i class="fas fa-times-circle"></i> Tolak
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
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
    
    function confirmApproval(id, namaSiswa, laptop, action) {
        const isApprove = action === 'approve';
        const title = isApprove ? 'Setujui Peminjaman?' : 'Tolak Peminjaman?';
        const icon = isApprove ? 'question' : 'warning';
        const confirmText = isApprove ? 'Ya, Setujui!' : 'Ya, Tolak!';
        const confirmColor = isApprove ? '#10b981' : '#ef4444';
        
        let message = '';
        if(isApprove) {
            message = `Apakah Anda yakin ingin menyetujui peminjaman dari <strong>${namaSiswa}</strong> untuk laptop <strong>${laptop}</strong>?`;
        } else {
            message = `Apakah Anda yakin ingin menolak peminjaman dari <strong>${namaSiswa}</strong> untuk laptop <strong>${laptop}</strong>?<br><span style="font-size: 0.8rem;">Tindakan ini tidak dapat dibatalkan.</span>`;
        }
        
        Swal.fire({
            title: title,
            html: message,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#64748b',
            confirmButtonText: confirmText,
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Memproses...',
                    text: isApprove ? 'Menyetujui peminjaman' : 'Menolak peminjaman',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirect to approval action with correct path
                window.location.href = 'approval_aksi.php?id=' + id + '&status=' + (isApprove ? 'Setuju' : 'Tolak');
            }
        });
        
        return false;
    }
</script>

<?php include '../../layouts/footer.php'; ?>