<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN
 * Memastikan akses hanya untuk role peminjam
 */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'peminjam'){
    header("location:../../index.php?pesan=denied");
    exit();
}

include '../../config/koneksi.php';
include '../../layouts/header.php'; 
include '../../includes/navbar.php';
include '../../includes/cek_deadline.php';

// Set zona waktu agar pengecekan tanggal akurat
date_default_timezone_set('Asia/Jakarta');

/**
 * 2. AMBIL DATA PROFIL & NOTIFIKASI
 */
$id_akun = $_SESSION['id_akun'];
$query_user = mysqli_query($conn, "SELECT id_peminjam FROM peminjam WHERE id_akun = '$id_akun'");
$data_user = mysqli_fetch_assoc($query_user);

// Ambil ID Peminjam
$id_peminjam_log = ($data_user) ? $data_user['id_peminjam'] : 0;

// 3. AMBIL SEMUA PEMINJAMAN AKTIF USER (Dipinjam dan Menunggu)
$laptop_dipinjam = []; // array untuk laptop yang sedang dipinjam
$laptop_menunggu = []; // array untuk laptop yang menunggu persetujuan
$sedang_pinjam_aktif = false;
$sedang_menunggu_aktif = false;

if($id_peminjam_log > 0){
    $query_pinjam_user = mysqli_query($conn, "SELECT id_laptop, status_peminjaman 
                                              FROM peminjaman 
                                              WHERE id_peminjam = '$id_peminjam_log' 
                                              AND status_peminjaman IN ('Dipinjam', 'Menunggu')");
    
    while($row = mysqli_fetch_array($query_pinjam_user)){
        if($row['status_peminjaman'] == 'Dipinjam'){
            $laptop_dipinjam[] = $row['id_laptop'];
            $sedang_pinjam_aktif = true;
        } else if($row['status_peminjaman'] == 'Menunggu'){
            $laptop_menunggu[] = $row['id_laptop'];
            $sedang_menunggu_aktif = true;
        }
    }
}
?>

<style>
    /* ========== STYLE MODERN & CLEAN ========== */
    :root {
        --primary: #1e40af;
        --accent: #3b82f6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --bg-light: #f8fafc;
    }

    * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    body { background-color: var(--bg-light); }

    .hero-section {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        border-radius: 28px;
        padding: 45px 35px;
        margin-bottom: 40px;
        color: white;
        box-shadow: 0 20px 25px -5px rgba(30, 58, 138, 0.2);
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: 0.3s ease;
    }

    .stat-card:hover { 
        background: rgba(255, 255, 255, 0.2); 
        transform: translateY(-5px); 
    }

    .laptop-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .laptop-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: var(--accent);
    }

    .btn-action {
        background: linear-gradient(105deg, var(--primary), var(--accent));
        color: white;
        padding: 14px;
        border-radius: 16px;
        text-decoration: none;
        display: block;
        text-align: center;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-action:hover {
        transform: scale(0.98);
        opacity: 0.9;
    }

    .btn-disabled {
        background: #e2e8f0;
        color: #94a3b8;
        padding: 14px;
        border-radius: 16px;
        border: none;
        width: 100%;
        font-weight: 700;
        cursor: not-allowed;
    }

    .btn-dipinjam {
        background: #fef3c7;
        color: #92400e;
        padding: 14px;
        border-radius: 16px;
        border: none;
        width: 100%;
        font-weight: 700;
        cursor: not-allowed;
    }

    .btn-menunggu {
        background: #dbeafe;
        color: #1e40af;
        padding: 14px;
        border-radius: 16px;
        border: none;
        width: 100%;
        font-weight: 700;
        cursor: not-allowed;
    }

    .btn-lock {
        background: #f1f5f9;
        color: #64748b;
        padding: 14px;
        border-radius: 16px;
        border: none;
        width: 100%;
        font-weight: 700;
        cursor: not-allowed;
    }

    .link-pinjaman {
        display: block;
        text-align: center;
        margin-top: 10px;
        font-size: 12px;
        color: #3b82f6;
        text-decoration: none;
    }

    .link-pinjaman:hover {
        text-decoration: underline;
    }

    .alert-notif {
        background: #fee2e2; 
        border-left: 5px solid #ef4444; 
        padding: 18px; 
        border-radius: 16px; 
        margin-bottom: 25px; 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        animation: shake 0.5s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .alert-lock {
        background: #fef3c7;
        border-left: 5px solid #f59e0b;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .alert-waiting {
        background: #dbeafe;
        border-left: 5px solid #3b82f6;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(5px); }
        75% { transform: translateX(-5px); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .laptop-card { animation: slideIn 0.5s ease backwards; }

    .stok-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-top: 8px;
    }

    .stok-banyak {
        background: #dcfce7;
        color: #15803d;
    }

    .stok-sedang {
        background: #fef3c7;
        color: #92400e;
    }

    .stok-sedikit {
        background: #fee2e2;
        color: #dc2626;
    }

    .stok-habis {
        background: #f1f5f9;
        color: #64748b;
    }

    .stok-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 12px;
    }

    .stok-label {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
    }

    .stok-value {
        font-size: 1rem;
        font-weight: 800;
    }
</style>

<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px 20px 80px;">
    
    <div class="hero-section">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;">
            <div>
                <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">👋 Selamat Datang</span>
                <h1 style="font-size: 2.5rem; font-weight: 850; margin: 10px 0 5px;"><?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                <p style="opacity: 0.8;">Cek katalog terbaru yang tersedia di Lab hari ini.</p>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 1.1rem; font-weight: 600;"><?php echo date('l, d F Y'); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-top: 40px;">
            <?php
            $s_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as res FROM laptop"))['res'];
            $s_ready = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as res FROM laptop WHERE status = 'tersedia' AND stok > 0"))['res'];
            $s_out   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as res FROM laptop WHERE status = 'dipinjam'"))['res'];
            $total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM laptop"))['total'];
            ?>
            <div class="stat-card">
                <div style="font-size: 0.8rem; opacity: 0.8; margin-bottom: 5px;">TOTAL UNIT</div>
                <div style="font-size: 2rem; font-weight: 800;"><?= $s_total ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; opacity: 0.8; margin-bottom: 5px;">SIAP PAKAI</div>
                <div style="font-size: 2rem; font-weight: 800; color: #bbf7d0;"><?= $s_ready ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; opacity: 0.8; margin-bottom: 5px;">DIPINJAM</div>
                <div style="font-size: 2rem; font-weight: 800; color: #fed7aa;"><?= $s_out ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; opacity: 0.8; margin-bottom: 5px;">TOTAL STOK</div>
                <div style="font-size: 2rem; font-weight: 800; color: #bbf7d0;"><?= $total_stok ?></div>
            </div>
        </div>
    </div>

    <!-- ALERT LOCK: Jika sedang meminjam -->
    <?php if($sedang_pinjam_aktif): ?>
        <div class="alert-lock">
            <span style="font-size: 1.8rem;">🔒</span>
            <div style="flex: 1;">
                <strong style="color: #92400e;">Anda sedang meminjam laptop!</strong>
                <p style="color: #78350f; margin: 0; font-size: 0.85rem;">Anda hanya bisa meminjam 1 laptop dalam satu waktu. Silakan kembalikan laptop yang sedang dipinjam sebelum meminjam yang baru.</p>
            </div>
            <a href="pinjaman_saya.php" style="background: #f59e0b; color: white; padding: 8px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.85rem;">Lihat Pinjaman Saya →</a>
        </div>
    <?php elseif($sedang_menunggu_aktif): ?>
        <div class="alert-waiting">
            <span style="font-size: 1.8rem;">⏳</span>
            <div style="flex: 1;">
                <strong style="color: #1e40af;">Pengajuan peminjaman sedang diproses!</strong>
                <p style="color: #1e3a8a; margin: 0; font-size: 0.85rem;">Silakan tunggu konfirmasi dari petugas lab.</p>
            </div>
            <a href="pinjaman_saya.php" style="background: #3b82f6; color: white; padding: 8px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.85rem;">Cek Status →</a>
        </div>
    <?php endif; ?>

    <?php
    if ($id_peminjam_log > 0) {
        $q_notif = mysqli_query($conn, "SELECT * FROM notifikasi 
                                        WHERE id_peminjam = '$id_peminjam_log' 
                                        AND status = 'belum_dibaca' 
                                        ORDER BY tgl_notif DESC");

        if ($q_notif && mysqli_num_rows($q_notif) > 0) {
            while ($notif = mysqli_fetch_assoc($q_notif)):
    ?>
            <div class="alert-notif">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <span style="font-size: 1.8rem;">🚨</span>
                    <div>
                        <p style="color: #991b1b; font-size: 0.95rem; margin: 0; font-weight: 700;">
                            Peringatan Keterlambatan
                        </p>
                        <p style="color: #b91c1c; font-size: 0.85rem; margin: 0; opacity: 0.9;">
                            <?= htmlspecialchars($notif['pesan']) ?>
                        </p>
                    </div>
                </div>
                <a href="tandai_dibaca.php?id=<?= $notif['id_notif'] ?>" 
                   style="text-decoration: none; background: #ef4444; color: white; padding: 8px 15px; border-radius: 10px; font-weight: 700; font-size: 0.75rem; transition: 0.3s;">
                   Tutup
                </a>
            </div>
    <?php 
            endwhile; 
        }
    }
    ?>

    <div style="background: white; padding: 25px; border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 40px; border: 1px solid #e2e8f0;">
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="position: relative;">
                <input type="text" id="inputCari" onkeyup="filterData()" placeholder="Cari Laptop (Merk, Seri, Kode)..." 
                       style="width: 100%; padding: 16px 20px 16px 50px; border-radius: 16px; border: 2px solid #f1f5f9; background: #f8fafc; font-size: 1rem; outline: none; transition: 0.3s;">
                <span style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.2rem;">🔍</span>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button class="filter-btn active" onclick="setStatusFilter('all', this)" style="padding: 10px 22px; border-radius: 12px; border: none; cursor: pointer; font-weight: 700; transition: 0.3s; background: var(--primary); color: white;">Semua</button>
                <button class="filter-btn" onclick="setStatusFilter('tersedia', this)" style="padding: 10px 22px; border-radius: 12px; border: none; cursor: pointer; font-weight: 700; transition: 0.3s; background: #f1f5f9; color: #64748b;">✓ Tersedia</button>
                <button class="filter-btn" onclick="setStatusFilter('dipinjam', this)" style="padding: 10px 22px; border-radius: 12px; border: none; cursor: pointer; font-weight: 700; transition: 0.3s; background: #f1f5f9; color: #64748b;">⏳ Dipinjam</button>
            </div>
        </div>
    </div>

    <div id="laptopGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
        <?php
        $sql = mysqli_query($conn, "SELECT l.*, k.nama_kategori 
                                    FROM laptop l 
                                    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori 
                                    ORDER BY l.id_laptop DESC");
        while($d = mysqli_fetch_array($sql)):
            $status = strtolower($d['status']);
            $stok = intval($d['stok']);
            $id_laptop = $d['id_laptop'];
            
            $sedang_dipinjam = in_array($id_laptop, $laptop_dipinjam);
            $sedang_menunggu = in_array($id_laptop, $laptop_menunggu);
            
            // Jika user sedang pinjam/menunggu laptop APAPUN, semua laptop lain jadi LOCK
            $global_lock = ($sedang_pinjam_aktif || $sedang_menunggu_aktif);
            
            // Status ready hanya jika tidak ada global lock, stok > 0, dan status laptop 'tersedia'
            $is_ready = ($status == 'tersedia' && $stok > 0 && !$global_lock);
            
            $foto = !empty($d['foto_laptop']) ? "../../assets/img/laptop/".$d['foto_laptop'] : "../../assets/img/laptop/default.jpg";
            
            if($stok > 10) {
                $stok_class = 'stok-banyak';
                $stok_text = 'Stok Melimpah';
            } elseif($stok > 0 && $stok <= 10) {
                $stok_class = 'stok-sedang';
                $stok_text = 'Stok Terbatas';
            } elseif($stok > 0) {
                $stok_class = 'stok-sedikit';
                $stok_text = 'Stok Hampir Habis';
            } else {
                $stok_class = 'stok-habis';
                $stok_text = 'Stok Habis';
            }
        ?>
        <div class="laptop-card" data-status="<?= $status ?>" data-stok="<?= $stok ?>" data-search="<?= strtolower($d['nama_kategori'].' '.$d['seri'].' '.$d['kode_laptop']) ?>">
            <div style="height: 220px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: 15px; left: 15px; z-index: 10; background: <?= ($sedang_dipinjam) ? 'rgba(245,158,11,0.9)' : (($sedang_menunggu) ? 'rgba(59,130,246,0.9)' : ($is_ready ? 'rgba(16,185,129,0.9)' : 'rgba(239,68,68,0.9)')) ?>; color: white; padding: 6px 15px; border-radius: 10px; font-size: 0.75rem; font-weight: 800; backdrop-filter: blur(5px);">
                    <?php 
                        if($sedang_dipinjam) echo "SEDANG ANDA PINJAM";
                        elseif($sedang_menunggu) echo "MENUNGGU PERSETUJUAN";
                        elseif($status == 'tersedia') echo "TERSEDIA";
                        else echo strtoupper($status);
                    ?>
                </div>
                <img src="<?= $foto ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x220?text=Laptop'">
            </div>
            
            <div style="padding: 25px;">
                <small style="color: var(--accent); font-weight: 800; font-size: 0.7rem; letter-spacing: 1px;"><?= $d['kode_laptop'] ?></small>
                <h3 style="margin: 5px 0; font-size: 1.3rem; font-weight: 800;"><?= $d['nama_kategori'] ?></h3>
                <p style="color: #64748b; font-size: 0.85rem; line-height: 1.5; margin-bottom: 15px;"><?= $d['seri'] ?></p>
                
                <div class="stok-info">
                    <span class="stok-label">📦 Ketersediaan Stok</span>
                    <span class="stok-value">
                        <span class="stok-badge <?= $stok_class ?>">
                            <?= $stok ?> Unit
                        </span>
                    </span>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <small style="color: <?= ($stok > 0) ? 'var(--success)' : 'var(--danger)' ?>; font-weight: 600;">
                        <?php if($stok > 0): ?>
                            ✅ <?= $stok_text ?> (<?= $stok ?> unit siap pakai)
                        <?php else: ?>
                            ❌ Maaf, stok sedang kosong
                        <?php endif; ?>
                    </small>
                </div>
                
                <div style="padding-top: 20px; border-top: 1px solid #f1f5f9;">
                    <?php if($sedang_dipinjam): ?>
                        <button class="btn-dipinjam" disabled>
                            🔄 Sedang Anda Pinjam
                        </button>
                        <a href="pinjaman_saya.php" class="link-pinjaman">Lihat peminjaman saya →</a>
                        
                    <?php elseif($sedang_menunggu): ?>
                        <button class="btn-menunggu" disabled>
                            ⏳ Menunggu Persetujuan
                        </button>
                        <a href="pinjaman_saya.php" class="link-pinjaman">Cek status →</a>
                        
                    <?php elseif($global_lock && !$sedang_dipinjam && !$sedang_menunggu): ?>
                        <button class="btn-lock" disabled>
                            🔒 Sedang Meminjam Laptop Lain
                        </button>
                        <a href="pinjaman_saya.php" class="link-pinjaman">Lihat peminjaman saya →</a>
                        
                    <?php elseif($is_ready): ?>
                        <a href="form_pinjam.php?id=<?= $d['id_laptop'] ?>" class="btn-action">
                            📝 Pinjam Sekarang (Stok: <?= $stok ?>)
                        </a>
                        
                    <?php else: ?>
                        <button class="btn-disabled" disabled>
                            <?= ($stok == 0) ? '⛔ Stok Habis' : '🔒 Tidak Tersedia' ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
    let filterStatus = 'all';

    function setStatusFilter(status, btn) {
        filterStatus = status;
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.style.background = '#f1f5f9';
            b.style.color = '#64748b';
        });
        btn.style.background = '#1e40af';
        btn.style.color = 'white';
        filterData();
    }

    function filterData() {
        const searchText = document.getElementById('inputCari').value.toLowerCase();
        const cards = document.querySelectorAll('.laptop-card');
        
        cards.forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            const cardData = card.getAttribute('data-search');
            const matchSearch = cardData.includes(searchText);
            const matchStatus = (filterStatus === 'all' || cardStatus === filterStatus);
            
            card.style.display = (matchSearch && matchStatus) ? 'block' : 'none';
        });
    }
</script>

<?php include '../../layouts/footer.php'; ?>