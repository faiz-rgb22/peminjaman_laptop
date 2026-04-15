<?php
session_start();
include '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../includes/navbar.php';

// Pastikan ada ID Laptop
if (!isset($_GET['id'])) {
    header("location:dashboard.php");
    exit();
}

$id_laptop = $_GET['id'];

// Ambil ID dan Username dari session
$id_akun_session = $_SESSION['id_akun'] ?? 0;
$user_session   = $_SESSION['username'] ?? '';

// CEK APAKAH USER SUDAH MEMINJAM AKTIF (BELUM DIKEMBALIKAN)
$cek_peminjaman_aktif = mysqli_query($conn, "SELECT p.*, l.kode_laptop, k.nama_kategori 
                                              FROM peminjaman p 
                                              JOIN laptop l ON p.id_laptop = l.id_laptop 
                                              LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
                                              JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam 
                                              WHERE pm.id_akun = '$id_akun_session' 
                                              AND p.status_peminjaman = 'dipinjam'");
$sudah_pinjam = mysqli_num_rows($cek_peminjaman_aktif);

if($sudah_pinjam > 0){
    $pinjaman_aktif = mysqli_fetch_assoc($cek_peminjaman_aktif);
    ?>
    <div class="container" style="max-width: 700px; margin: 40px auto; padding: 0 20px;">
        <div style="background: white; border-radius: 24px; padding: 30px; text-align: center; border: 1px solid #fef3c7; background: #fffbeb;">
            <div style="background: #f59e0b; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <span style="font-size: 30px;">⚠️</span>
            </div>
            <h2 style="color: #92400e;">Anda Sedang Meminjam</h2>
            <p style="color: #78350f;">Anda masih memiliki peminjaman aktif:</p>
            <div style="background: #fef3c7; padding: 15px; border-radius: 12px; margin: 20px 0;">
                <p><strong>Unit:</strong> <?= htmlspecialchars($pinjaman_aktif['nama_kategori'] ?? $pinjaman_aktif['kode_laptop']) ?></p>
                <p><strong>Tanggal Pinjam:</strong> <?= date('d/m/Y', strtotime($pinjaman_aktif['tgl_pinjam'])) ?></p>
                <p><strong>Status:</strong> <span style="color: #f59e0b;">Dipinjam</span></p>
            </div>
            <p style="margin-bottom: 20px;">Silakan kembalikan unit yang sedang dipinjam sebelum meminjam unit baru.</p>
            <a href="peminjaman_saya.php" style="display: inline-block; background: #f59e0b; text-decoration: none; padding: 12px 24px; border-radius: 12px; color: white; font-weight: 600;">Lihat Peminjaman Saya</a>
        </div>
    </div>
    <?php
    include '../../layouts/footer.php';
    exit();
}

// 1. AMBIL DATA LAPTOP dengan JOIN kategori
$query_laptop = mysqli_query($conn, "SELECT l.*, k.nama_kategori 
                                     FROM laptop l 
                                     LEFT JOIN kategori k ON l.id_kategori = k.id_kategori 
                                     WHERE l.id_laptop = '$id_laptop'");
$l = mysqli_fetch_assoc($query_laptop);

// CEK STOK LAPTOP
if(!$l || $l['stok'] <= 0){
    ?>
    <div class="container" style="max-width: 700px; margin: 40px auto; padding: 0 20px;">
        <div style="background: white; border-radius: 24px; padding: 30px; text-align: center; border: 1px solid #fee2e2; background: #fef2f2;">
            <div style="background: #ef4444; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <span style="font-size: 30px;">📦</span>
            </div>
            <h2 style="color: #dc2626;">Stok Habis!</h2>
            <p style="color: #991b1b;">Maaf, unit yang Anda pilih sedang tidak tersedia.</p>
            <a href="laptop_user.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: #3b82f6; color: white; text-decoration: none; border-radius: 12px;">Kembali ke Katalog</a>
        </div>
    </div>
    <?php
    include '../../layouts/footer.php';
    exit();
}

// 2. AMBIL DATA PEMINJAM berdasarkan ID Akun
$query_user = mysqli_query($conn, "SELECT peminjam.*, kelas.nama_kelas 
                                   FROM peminjam 
                                   LEFT JOIN kelas ON peminjam.id_kelas = kelas.id_kelas 
                                   WHERE peminjam.id_akun = '$id_akun_session'");
$u = mysqli_fetch_assoc($query_user);

// 3. JIKA DATA TIDAK ADA, BERI PERINGATAN
$data_ketemu = true;
if (!$u) {
    $data_ketemu = false;
    $u = [
        'nama_siswa' => '⚠️ DATA TIDAK DITEMUKAN',
        'nis'        => 'Hubungi Admin',
        'email'      => 'Username: ' . $user_session,
        'nama_kelas' => 'Kosong'
    ];
}

// PERBAIKAN FOTO LAPTOP
$foto_laptop = !empty($l['foto_laptop']) ? $l['foto_laptop'] : 'default.jpg';
$path_foto = "../../assets/img/laptop/" . $foto_laptop;

if (!file_exists($path_foto)) {
    $path_foto = "../../assets/img/laptop/default.jpg";
}

date_default_timezone_set('Asia/Jakarta');
$jam_sekarang = date('H:i');
?>

<style>
    .btn-submit {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        opacity: 0.9;
    }
    .stok-info {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .stok-habis {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .stok-sedikit {
        background: #fffbeb;
        border-color: #fde68a;
    }
</style>

<div class="container" style="max-width: 700px; margin: 40px auto; padding: 0 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; border: 1px solid #f1f5f9;">
        
        <div style="background: linear-gradient(135deg, <?php echo $data_ketemu ? '#1e40af' : '#ef4444'; ?>, #3b82f6); padding: 30px; color: white; text-align: center;">
            <div style="background: rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto;">
                <span><?php echo $data_ketemu ? '📝' : '🚫'; ?></span>
            </div>
            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700;">Konfirmasi Peminjaman</h2>
            <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 0.85rem;">
                <?php echo $data_ketemu ? 'Harap periksa kembali data diri dan unit laptop.' : 'Sistem tidak bisa menemukan data siswa kamu!'; ?>
            </p>
        </div>

        <div style="padding: 30px;">
            <form action="pinjam_aksi.php" method="POST">
                <input type="hidden" name="id_laptop" value="<?php echo $id_laptop; ?>">
                <input type="hidden" name="stok_sekarang" value="<?php echo $l['stok']; ?>">
                <input type="hidden" name="jumlah" value="1">

                <div style="margin-bottom: 25px;">
                    <h4 style="color: #1e3a8a; border-left: 4px solid #3b82f6; padding-left: 10px; margin-bottom: 15px; font-size: 1rem;">👤 Data Peminjam</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: <?php echo $data_ketemu ? '#f8fafc' : '#fef2f2'; ?>; padding: 15px; border-radius: 12px; border: 1px solid <?php echo $data_ketemu ? '#e2e8f0' : '#fee2e2'; ?>;">
                        <div>
                            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #64748b; margin-bottom: 4px;">NAMA LENGKAP</label>
                            <div style="font-size: 0.9rem; color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($u['nama_siswa']); ?></div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #64748b; margin-bottom: 4px;">NIS</label>
                            <div style="font-size: 0.9rem; color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($u['nis']); ?></div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #64748b; margin-bottom: 4px;">EMAIL / USERNAME</label>
                            <div style="font-size: 0.8rem; color: #64748b;"><?php echo htmlspecialchars($u['email'] ?? $user_session); ?></div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #64748b; margin-bottom: 4px;">KELAS</label>
                            <div style="font-size: 0.9rem; color: #1e293b;"><?php echo htmlspecialchars($u['nama_kelas'] ?? '-'); ?></div>
                        </div>
                    </div>
                </div>

                <?php if($data_ketemu): ?>
                    <div style="margin-bottom: 25px;">
                        <h4 style="color: #1e3a8a; border-left: 4px solid #3b82f6; padding-left: 10px; margin-bottom: 15px; font-size: 1rem;">💻 Unit Laptop</h4>
                        <div style="display: flex; align-items: center; gap: 15px; background: #eff6ff; padding: 15px; border-radius: 12px; border: 1px solid #dbeafe;">
                            <img src="<?php echo $path_foto; ?>" style="width: 70px; height: 70px; object-fit: cover; background: white; border-radius: 12px; padding: 5px; border: 1px solid #e2e8f0;">
                            <div>
                                <div style="font-weight: 700; color: #1e40af; font-size: 1.1rem;"><?php echo htmlspecialchars($l['nama_kategori'] ?? $l['merk']); ?></div>
                                <div style="font-size: 0.8rem; color: #64748b;"><?php echo htmlspecialchars($l['seri']); ?></div>
                                <div style="font-family: monospace; font-size: 0.7rem; color: #60a5fa; margin-top: 4px;">Kode: <?php echo htmlspecialchars($l['kode_laptop']); ?></div>
                            </div>
                        </div>
                        
                        <div class="stok-info <?php echo ($l['stok'] <= 0) ? 'stok-habis' : (($l['stok'] <= 2) ? 'stok-sedikit' : ''); ?>">
                            <span style="font-weight: 600;">📦 Ketersediaan Stok</span>
                            <span style="font-weight: 800; color: <?php echo ($l['stok'] > 0) ? '#10b981' : '#ef4444'; ?>;">
                                <?php echo $l['stok']; ?> Unit Tersedia
                            </span>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <h4 style="color: #1e3a8a; border-left: 4px solid #3b82f6; padding-left: 10px; margin-bottom: 15px; font-size: 1rem;">⏰ Waktu & Tujuan</h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Jam Pinjam</label>
                                <input type="time" name="jam_pinjam" value="<?php echo $jam_sekarang; ?>" readonly 
                                       style="width: 100%; padding: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Rencana Kembali</label>
                                <input type="time" name="jam_kembali" required 
                                       style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Tujuan Penggunaan</label>
                            <select name="tujuan" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                <option value="">-- Pilih Tujuan --</option>
                                <option value="Belajar di Kelas">📚 Belajar di Kelas</option>
                                <option value="Presentasi">🖥️ Presentasi</option>
                                <option value="Ujian/Tugas">📝 Ujian / Tugas</option>
                            </select>
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Lokasi / Ruangan</label>
                            <input type="text" name="lokasi" placeholder="Contoh: Lab 1" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        </div>
                        
                        <div style="margin-top: 15px; background: #f0fdf4; padding: 10px; border-radius: 8px;">
                            <small style="color: #15803d;">✅ Sistem hanya mengizinkan 1 unit per peminjaman. Stok akan otomatis berkurang.</small>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <a href="laptop_user.php" style="flex: 1; text-align: center; padding: 12px; background: #f1f5f9; color: #64748b; text-decoration: none; border-radius: 10px; font-weight: 600;">Batal</a>
                        <button type="submit" name="proses_pinjam" style="flex: 2; padding: 12px; background: #1e40af; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer;">Konfirmasi Pinjam ✨</button>
                    </div>
                <?php else: ?>
                    <div style="background: #fff1f2; border: 1px solid #fda4af; padding: 15px; border-radius: 12px; color: #9f1239; font-size: 0.85rem; line-height: 1.5;">
                        <strong>⚠️ Data Peminjam Tidak Ditemukan!</strong><br><br>
                        Sistem tidak dapat menemukan data Anda. Silakan hubungi admin untuk memperbaiki data.<br><br>
                        <strong>Info Debug:</strong><br>
                        ID Akun: <?php echo $id_akun_session; ?><br>
                        Username: <?php echo htmlspecialchars($user_session); ?>
                    </div>
                    <a href="dashboard.php" style="display: block; margin-top: 15px; text-align: center; padding: 12px; background: #f1f5f9; color: #64748b; text-decoration: none; border-radius: 10px; font-weight: 600;">Kembali ke Dashboard</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>