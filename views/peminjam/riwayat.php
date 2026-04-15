<?php
session_start();
include '../../config/koneksi.php';

// Proteksi halaman
if($_SESSION['role'] != 'peminjam'){
    header("location:../../index.php");
    exit();
}

$id_akun = $_SESSION['id_akun'];

// Fix: Remove 'nama_lengkap' column - use available columns
$cari_siswa = mysqli_query($conn, "SELECT id_peminjam FROM peminjam WHERE id_akun = '$id_akun'");
$siswa = mysqli_fetch_assoc($cari_siswa);
$id_peminjam = $siswa['id_peminjam'];

// Get user info from akun table instead
$user_info = mysqli_query($conn, "SELECT username FROM akun WHERE id_akun = '$id_akun'");
$user_data = mysqli_fetch_assoc($user_info);
$nama_siswa = $user_data['username']; // Using username as display name

include '../../layouts/header.php';
include '../../includes/navbar.php';
?>

<style>
    /* ============================================
       PROFESSIONAL STYLING - MATCHING DASHBOARD BLUE THEME
       ============================================ */
    * {
        font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    .status-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 24px 48px;
    }
    
    /* Header Section with Blue Accent */
    .page-header {
        margin-bottom: 32px;
        position: relative;
    }
    
    .page-header:before {
        content: '';
        position: absolute;
        left: 0;
        bottom: -12px;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #1e3a8a, #3b82f6);
        border-radius: 4px;
    }
    
    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    
    .page-subtitle {
        color: #5b6e8c;
        font-size: 0.9375rem;
        margin-top: 4px;
    }
    
    /* User Greeting Card - Blue Theme */
    .user-greeting {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        border-radius: 24px;
        padding: 20px 28px;
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        box-shadow: 0 8px 20px -8px rgba(30, 58, 138, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .user-greeting:before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .user-greeting:after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -5%;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .greeting-text {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }
    
    .greeting-icon {
        width: 56px;
        height: 56px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .greeting-info h3 {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 4px;
    }
    
    .greeting-info p {
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
        margin: 0;
    }
    
    .date-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        padding: 8px 20px;
        border-radius: 40px;
        font-size: 0.875rem;
        color: white;
        font-weight: 500;
        position: relative;
        z-index: 1;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    /* Section Cards - Blue Accent */
    .section-card {
        background: white;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 32px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .section-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .section-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eef2f6;
        display: flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }
    
    .section-header .icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        color: white;
        box-shadow: 0 4px 8px rgba(30, 58, 138, 0.2);
    }
    
    .section-header .icon.riwayat {
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    }
    
    .section-header h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .section-header p {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 2px;
    }
    
    /* Table Styles */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead tr {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .data-table th {
        padding: 14px 20px;
        text-align: left;
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
    }
    
    .data-table td {
        padding: 16px 20px;
        font-size: 0.875rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .data-table tr:last-child td {
        border-bottom: none;
    }
    
    .data-table tbody tr:hover {
        background: #fafcff;
        transition: background 0.2s ease;
    }
    
    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 0.6875rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    
    .status-waiting {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    
    .status-approved {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    
    .status-rejected {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    
    .status-returned {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }
    
    /* Button Styles - Blue Theme */
    .btn-cancel {
        background: transparent;
        border: 1px solid #fee2e2;
        color: #ef4444;
        padding: 6px 20px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .btn-cancel:hover {
        background: #fef2f2;
        border-color: #fecaca;
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.1);
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 56px 24px;
    }
    
    .empty-icon {
        font-size: 3.5rem;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    
    .empty-state h4 {
        color: #334155;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .empty-state p {
        color: #94a3b8;
        font-size: 0.875rem;
    }
    
    /* Back Link - Blue Theme */
    .back-link {
        text-align: center;
        margin-top: 24px;
        padding-top: 28px;
        border-top: 1px solid #e2e8f0;
    }
    
    .back-link a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #1e3a8a;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
        padding: 8px 20px;
        border-radius: 40px;
        background: #eff6ff;
    }
    
    .back-link a:hover {
        background: #1e3a8a;
        color: white;
        transform: translateX(-4px);
    }
    
    /* Laptop Info */
    .laptop-info {
        display: flex;
        flex-direction: column;
    }
    
    .laptop-name {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
        font-size: 0.9375rem;
    }
    
    .laptop-seri {
        font-size: 0.6875rem;
        color: #94a3b8;
    }
    
    /* Toast Notification */
    .toast-success {
        position: fixed;
        top: 24px;
        right: 24px;
        background: white;
        padding: 14px 24px;
        border-radius: 16px;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1000;
        border-left: 4px solid #10b981;
        animation: slideInRight 0.3s ease;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .status-container {
            padding: 20px 16px;
        }
        
        .data-table th,
        .data-table td {
            padding: 12px 12px;
        }
        
        .data-table td:first-child,
        .data-table th:first-child {
            padding-left: 16px;
        }
        
        .data-table td:last-child,
        .data-table th:last-child {
            padding-right: 16px;
        }
        
        .section-header {
            padding: 16px 20px;
        }
        
        .btn-cancel {
            padding: 4px 14px;
            font-size: 0.6875rem;
        }
        
        .user-greeting {
            padding: 16px 20px;
        }
        
        .greeting-icon {
            width: 44px;
            height: 44px;
            font-size: 1.125rem;
        }
        
        .greeting-info p {
            font-size: 1rem;
        }
        
        .date-badge {
            font-size: 0.75rem;
            padding: 6px 14px;
        }
    }
    
    @media (max-width: 640px) {
        .data-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .laptop-name {
            font-size: 0.8125rem;
        }
        
        .status-badge {
            padding: 3px 10px;
            font-size: 0.625rem;
        }
    }
</style>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="status-container">
    <!-- Header dengan Greeting - BLUE THEME -->
    <div class="page-header">
        <h1 class="page-title">Status Peminjaman</h1>
        <p class="page-subtitle">Kelola dan pantau pengajuan peminjaman laptop Anda</p>
    </div>
    
    <!-- User Greeting Card - BLUE GRADIENT -->
    <div class="user-greeting">
        <div class="greeting-text">
            <div class="greeting-icon">
                <?php echo strtoupper(substr($nama_siswa, 0, 1)); ?>
            </div>
            <div class="greeting-info">
                <h3>Selamat datang kembali</h3>
                <p><?php echo htmlspecialchars($nama_siswa); ?></p>
            </div>
        </div>
        <div class="date-badge">
            📅 <?php echo date('d F Y'); ?>
        </div>
    </div>
    
    <!-- Notifikasi Sukses -->
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'batal_berhasil'): ?>
    <div id="successToast" class="toast-success">
        <span style="font-size: 1.2rem;">✓</span>
        <span style="color: #065f46; font-weight: 500;">Pengajuan peminjaman berhasil dibatalkan</span>
    </div>
    <script>
        setTimeout(function() {
            var toast = document.getElementById('successToast');
            if(toast) {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s';
                setTimeout(function() { if(toast) toast.remove(); }, 300);
            }
        }, 3000);
    </script>
    <?php endif; ?>
    
    <!-- SECTION: MENUNGGU PERSETUJUAN -->
    <div class="section-card">
        <div class="section-header">
            <div class="icon">⏳</div>
            <div>
                <h3>Menunggu Persetujuan</h3>
                <p>Pengajuan yang sedang diproses oleh petugas</p>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Laptop</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $pending = mysqli_query($conn, "SELECT peminjaman.*, laptop.merk, laptop.seri 
                                                    FROM peminjaman 
                                                    JOIN laptop ON peminjaman.id_laptop = laptop.id_laptop 
                                                    WHERE peminjaman.id_peminjam = '$id_peminjam' 
                                                    AND peminjaman.status_peminjaman = 'menunggu'
                                                    ORDER BY peminjaman.tgl_pinjam DESC");
                    
                    if(mysqli_num_rows($pending) == 0) {
                        echo '<tr><td colspan="5" class="empty-state" style="padding: 48px 24px;">';
                        echo '<div class="empty-icon">📭</div>';
                        echo '<h4>Tidak ada pengajuan aktif</h4>';
                        echo '<p>Silakan pilih laptop dari katalog untuk memulai peminjaman</p>';
                        echo '</td></tr>';
                    }

                    while($p = mysqli_fetch_assoc($pending)){
                        $tgl_format = date('d M Y H:i', strtotime($p['tgl_pinjam']));
                    ?>
                    <tr>
                        <td>
                            <div class="laptop-info">
                                <span class="laptop-name"><?php echo htmlspecialchars($p['merk']); ?></span>
                                <span class="laptop-seri"><?php echo htmlspecialchars($p['seri']); ?></span>
                            </div>
                        </td>
                        <td style="color: #334155;"><?php echo $tgl_format; ?></td>
                        <td style="color: #475569; max-width: 220px;">
                            <?php echo htmlspecialchars(substr($p['keperluan'], 0, 50)) . (strlen($p['keperluan']) > 50 ? '...' : ''); ?>
                        </td>
                        <td>
                            <span class="status-badge status-waiting">
                                <span>●</span> MENUNGGU
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <button onclick="confirmCancel('<?php echo $p['id_peminjaman']; ?>', '<?php echo htmlspecialchars($p['merk'] . ' ' . $p['seri']); ?>')" 
                                    class="btn-cancel">
                                Batalkan
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- SECTION: RIWAYAT PEMINJAMAN -->
    <div class="section-card">
        <div class="section-header">
            <div class="icon riwayat">📋</div>
            <div>
                <h3>Riwayat Peminjaman</h3>
                <p>Semua aktivitas peminjaman yang telah selesai</p>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Laptop</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $history = mysqli_query($conn, "SELECT peminjaman.*, laptop.merk, laptop.seri 
                                                   FROM peminjaman 
                                                   JOIN laptop ON peminjaman.id_laptop = laptop.id_laptop 
                                                   WHERE peminjaman.id_peminjam = '$id_peminjam' 
                                                   AND peminjaman.status_peminjaman != 'menunggu'
                                                   ORDER BY peminjaman.id_peminjaman DESC");
                    
                    if(mysqli_num_rows($history) == 0) {
                        echo '<tr><td colspan="5" class="empty-state" style="padding: 48px 24px;">';
                        echo '<div class="empty-icon">📭</div>';
                        echo '<h4>Belum ada riwayat peminjaman</h4>';
                        echo '<p>Setelah pengajuan diproses, riwayat akan muncul di sini</p>';
                        echo '</td></tr>';
                    }

                    while($h = mysqli_fetch_assoc($history)){
                        $status = $h['status_peminjaman'];
                        $status_class = '';
                        $status_text = '';
                        
                        if($status == 'disetujui') {
                            $status_class = 'status-approved';
                            $status_text = 'DISETUJUI';
                        } elseif($status == 'ditolak') {
                            $status_class = 'status-rejected';
                            $status_text = 'DITOLAK';
                        } elseif($status == 'dikembalikan') {
                            $status_class = 'status-returned';
                            $status_text = 'DIKEMBALIKAN';
                        } else {
                            $status_class = 'status-waiting';
                            $status_text = strtoupper($status);
                        }
                        
                        // Hitung durasi
                        $tgl_pinjam = new DateTime($h['tgl_pinjam']);
                        $tgl_kembali = new DateTime($h['tgl_kembali']);
                        $interval = $tgl_pinjam->diff($tgl_kembali);
                        $durasi = $interval->days . ' hari';
                        
                        $tgl_pinjam_fmt = date('d M Y', strtotime($h['tgl_pinjam']));
                        $tgl_kembali_fmt = date('d M Y', strtotime($h['tgl_kembali']));
                    ?>
                    <tr>
                        <td>
                            <div class="laptop-info">
                                <span class="laptop-name"><?php echo htmlspecialchars($h['merk']); ?></span>
                                <span class="laptop-seri"><?php echo htmlspecialchars($h['seri']); ?></span>
                            </div>
                        </td>
                        <td style="color: #334155;"><?php echo $tgl_pinjam_fmt; ?></td>
                        <td style="color: #334155;"><?php echo $tgl_kembali_fmt; ?></td>
                        <td style="color: #5b6e8c; font-size: 0.75rem;"><?php echo $durasi; ?></td>
                        <td>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php if($status == 'disetujui'): ?>✓ <?php endif; ?>
                                <?php echo $status_text; ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Back Link - Blue Theme -->
    <div class="back-link">
        <a href="dashboard.php">
            ← Kembali ke Katalog Laptop
        </a>
    </div>
</div>

<script>
// Fungsi konfirmasi pembatalan dengan SweetAlert2
function confirmCancel(id, laptopName) {
    Swal.fire({
        title: 'Batalkan Pengajuan?',
        html: `Apakah Anda yakin ingin membatalkan pengajuan untuk <strong>${laptopName}</strong>?<br><span style="font-size: 0.8rem; color: #64748b;">Pengajuan akan dihapus dari antrean.</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Kembali',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'px-5 py-2 text-sm font-medium',
            cancelButton: 'px-5 py-2 text-sm font-medium'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang membatalkan pengajuan',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            window.location.href = "batal_pinjam.php?id=" + id;
        }
    });
}

// Hover effects for table rows
document.addEventListener('DOMContentLoaded', function() {
    const tableRows = document.querySelectorAll('.data-table tbody tr');
    tableRows.forEach(row => {
        if(row.querySelector('td')) {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#fafcff';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        }
    });
});
</script>

<?php include '../../layouts/footer.php'; ?>