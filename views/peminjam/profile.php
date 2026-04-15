<?php
/**
 * Halaman: Profile Peminjam
 * Deskripsi: Menampilkan dan mengedit profil pengguna dengan modal popup
 * Author: Sistem Peminjaman Laptop
 */

// Memulai session untuk mengakses data login pengguna
session_start();

// Include koneksi database
include '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../includes/navbar.php';

// ============================================
// 1. VALIDASI AKSES & AUTENTIKASI
// ============================================
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'peminjam') {
    header("location:../../index.php?pesan=denied");
    exit();
}

$id_akun = $_SESSION['id_akun'];

// ============================================
// 2. AMBIL DATA PROFIL LENGKAP
// ============================================
// JOIN ke tabel akun dan kelas untuk ambil data lengkap
$sql = mysqli_query($conn, "SELECT peminjam.*, akun.username, kelas.nama_kelas 
                            FROM peminjam 
                            JOIN akun ON peminjam.id_akun = akun.id_akun 
                            JOIN kelas ON peminjam.id_kelas = kelas.id_kelas
                            WHERE peminjam.id_akun = '$id_akun'");
$d = mysqli_fetch_assoc($sql);

// Cek apakah data ditemukan
if (!$d) {
    die("Error: Data profil tidak ditemukan. Silakan hubungi administrator.");
}

// Path foto profil
$foto_tampil = (!empty($d['foto_profil']) && file_exists("../../assets/img/profile/" . $d['foto_profil'])) 
                ? "../../assets/img/profile/" . $d['foto_profil'] 
                : "../../assets/img/default-avatar.png";
?>

<style>
    /* ============================================
       PROFESSIONAL STYLING - PROFILE PAGE
       Blue Theme Consistent with Dashboard
       ============================================ */
    
    * {
        font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 24px;
    }
    
    /* Profile Card */
    .profile-card {
        background: white;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .profile-card:hover {
        box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.15);
    }
    
    /* Header Cover */
    .profile-cover {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        padding: 48px 32px 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .profile-cover::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .profile-cover::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -5%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .profile-avatar {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }
    
    .profile-avatar img {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }
    
    .profile-avatar:hover img {
        transform: scale(1.02);
    }
    
    .profile-avatar .edit-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: white;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .profile-avatar .edit-badge:hover {
        transform: scale(1.1);
        background: #f0f9ff;
    }
    
    .profile-name {
        margin-top: 20px;
        font-size: 1.75rem;
        font-weight: 800;
        color: white;
        margin-bottom: 5px;
    }
    
    .profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        padding: 6px 16px;
        border-radius: 40px;
        font-size: 0.8rem;
        color: white;
        margin-top: 8px;
    }
    
    /* Profile Content */
    .profile-content {
        padding: 32px;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid #eef2f6;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    
    .section-title .icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }
    
    .section-title h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    
    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .info-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 16px;
        transition: all 0.2s ease;
        border: 1px solid #eef2f6;
    }
    
    .info-item:hover {
        background: white;
        border-color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }
    
    .info-label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #5b6e8c;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #eef2f6;
    }
    
    .btn-edit {
        flex: 2;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: white;
        padding: 14px 24px;
        border-radius: 60px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.875rem;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -8px rgba(30, 58, 138, 0.4);
    }
    
    .btn-logout {
        flex: 1;
        background: #fef2f2;
        color: #dc2626;
        padding: 14px 24px;
        border-radius: 60px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.875rem;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid #fee2e2;
        cursor: pointer;
    }
    
    .btn-logout:hover {
        background: #fee2e2;
        transform: translateY(-2px);
    }
    
    /* ============================================
       MODAL STYLES - PROFESSIONAL POPUP
       ============================================ */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        z-index: 1000;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .modal-container {
        background: white;
        border-radius: 28px;
        max-width: 550px;
        width: 90%;
        max-height: 85vh;
        overflow-y: auto;
        animation: slideUp 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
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
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        padding: 24px 28px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .modal-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: white;
        font-size: 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }
    
    .modal-body {
        padding: 28px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 0.8125rem;
        color: #334155;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        outline: none;
        font-family: inherit;
    }
    
    .form-group input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .photo-upload {
        text-align: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f6;
    }
    
    .photo-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 12px;
        border: 3px solid #e2e8f0;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .photo-preview:hover {
        border-color: #3b82f6;
        transform: scale(1.02);
    }
    
    .photo-upload input {
        width: 100%;
        padding: 8px;
        font-size: 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
    }
    
    .photo-upload small {
        color: #94a3b8;
        font-size: 0.7rem;
        display: block;
        margin-top: 6px;
    }
    
    .modal-footer {
        padding: 20px 28px 28px;
        display: flex;
        gap: 12px;
        border-top: 1px solid #eef2f6;
        background: white;
        position: sticky;
        bottom: 0;
    }
    
    .btn-submit {
        flex: 2;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: white;
        padding: 12px;
        border: none;
        border-radius: 40px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
    }
    
    .btn-cancel-modal {
        flex: 1;
        background: #f1f5f9;
        color: #475569;
        padding: 12px;
        border: none;
        border-radius: 40px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    
    .btn-cancel-modal:hover {
        background: #e2e8f0;
    }
    
    /* ============================================
       LOGOUT CONFIRMATION MODAL - STYLISH
       ============================================ */
    .logout-modal-container {
        background: white;
        border-radius: 32px;
        max-width: 450px;
        width: 90%;
        text-align: center;
        animation: slideUp 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        overflow: hidden;
    }
    
    .logout-icon {
        width: 80px;
        height: 80px;
        background: #fef2f2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .logout-icon span {
        font-size: 2.5rem;
    }
    
    .logout-modal-container h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 12px;
    }
    
    .logout-modal-container p {
        color: #5b6e8c;
        margin-bottom: 24px;
        font-size: 0.9375rem;
        line-height: 1.5;
    }
    
    .logout-buttons {
        display: flex;
        gap: 12px;
        margin-top: 8px;
    }
    
    .btn-logout-confirm {
        flex: 1;
        background: linear-gradient(135deg, #dc2626, #ef4444);
        color: white;
        padding: 14px;
        border: none;
        border-radius: 60px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    
    .btn-logout-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -8px rgba(220, 38, 38, 0.4);
    }
    
    .btn-logout-cancel {
        flex: 1;
        background: #f1f5f9;
        color: #475569;
        padding: 14px;
        border: none;
        border-radius: 60px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    
    .btn-logout-cancel:hover {
        background: #e2e8f0;
    }
    
    /* Toast Notification */
    .toast-notification {
        position: fixed;
        top: 80px;
        right: 24px;
        background: white;
        padding: 14px 24px;
        border-radius: 60px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1100;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        border-left: 4px solid #10b981;
    }
    
    .toast-notification.show {
        transform: translateX(0);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            padding: 20px 16px;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .profile-content {
            padding: 24px;
        }
        
        .profile-name {
            font-size: 1.25rem;
        }
        
        .profile-avatar img {
            width: 100px;
            height: 100px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-header {
            padding: 18px 20px;
        }
        
        .modal-footer {
            padding: 16px 20px 20px;
        }
        
        .logout-modal-container h3 {
            font-size: 1.25rem;
        }
    }
    
    @media (max-width: 480px) {
        .profile-cover {
            padding: 32px 20px 24px;
        }
        
        .profile-name {
            font-size: 1.1rem;
        }
        
        .profile-badge {
            font-size: 0.7rem;
        }
        
        .section-title h3 {
            font-size: 1rem;
        }
        
        .logout-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="profile-container">
    <div class="profile-card">
        <!-- Header Cover dengan Foto Profil -->
        <div class="profile-cover">
            <div class="profile-avatar" onclick="openEditModal()">
                <img src="<?php echo $foto_tampil; ?>" alt="Foto Profil" id="profileImagePreview">
                <div class="edit-badge">
                    <span style="font-size: 0.9rem;">✏️</span>
                </div>
            </div>
            <h1 class="profile-name"><?php echo htmlspecialchars($d['nama_siswa']); ?></h1>
            <div class="profile-badge">
                <span>🎓</span> <?php echo htmlspecialchars($d['nama_kelas']); ?>
            </div>
        </div>
        
        <!-- Content Profil -->
        <div class="profile-content">
            <div class="section-title">
                <div class="icon">👤</div>
                <h3>Informasi Profil</h3>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <span>📝</span> Username
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($d['username']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <span>👤</span> Nama Lengkap
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($d['nama_siswa']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <span>🆔</span> NIS
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($d['nis']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <span>📧</span> Email
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($d['email']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <span>📞</span> No. Telepon
                    </div>
                    <div class="info-value"><?php echo !empty($d['no_telp']) ? htmlspecialchars($d['no_telp']) : '<span style="color: #94a3b8;">Belum diisi</span>'; ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <span>🏫</span> Kelas
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($d['nama_kelas']); ?></div>
                </div>
            </div>
            
            <div class="action-buttons">
                <button class="btn-edit" onclick="openEditModal()">
                    ✏️ Edit Profil
                </button>
                <button class="btn-logout" onclick="openLogoutModal()">
                    🚪 Logout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     MODAL EDIT PROFIL
     ============================================ -->
<div id="editModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2>
                <span>✏️</span> Edit Profil
            </h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        
        <form id="editProfileForm" action="profile_aksi.php" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="photo-upload">
                    <img id="modalPhotoPreview" src="<?php echo $foto_tampil; ?>" class="photo-preview" alt="Foto Profil" onclick="document.getElementById('fotoInput').click()">
                    <input type="file" name="foto" id="fotoInput" accept="image/jpeg,image/png,image/jpg" onchange="previewPhoto(this)" style="display: none;">
                    <button type="button" onclick="document.getElementById('fotoInput').click()" style="background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 30px; font-size: 0.75rem; cursor: pointer; margin-top: 8px;">📷 Pilih Foto</button>
                    <small>* Format: JPG/PNG, Max 2MB</small>
                </div>
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_siswa" value="<?php echo htmlspecialchars($d['nama_siswa']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telp" value="<?php echo htmlspecialchars($d['no_telp']); ?>" placeholder="Contoh: 081234567890">
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($d['email']); ?>" required>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeEditModal()">Batal</button>
                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================
     LOGOUT CONFIRMATION MODAL - STYLISH
     ============================================ -->
<div id="logoutModal" class="modal-overlay" onclick="closeLogoutModalOnOverlay(event)">
    <div class="logout-modal-container" onclick="event.stopPropagation()">
        <div style="padding: 32px;">
            <div class="logout-icon">
                <span>🚪</span>
            </div>
            <h3>Keluar dari Sistem?</h3>
            <p>Apakah Anda yakin ingin keluar? Anda harus login kembali untuk mengakses akun Anda.</p>
            <div class="logout-buttons">
                <button class="btn-logout-cancel" onclick="closeLogoutModal()">Batal</button>
                <a href="../../auth/logout.php" class="btn-logout-confirm" style="text-decoration: none; display: inline-block; text-align: center;">Ya, Keluar</a>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// MODAL EDIT FUNCTIONS
// ============================================

function openEditModal() {
    const modal = document.getElementById('editModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function closeModalOnOverlay(event) {
    if (event.target === document.getElementById('editModal')) {
        closeEditModal();
    }
}

// ============================================
// LOGOUT MODAL FUNCTIONS - STYLISH
// ============================================

function openLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function closeLogoutModalOnOverlay(event) {
    if (event.target === document.getElementById('logoutModal')) {
        closeLogoutModal();
    }
}

// Preview foto sebelum upload
function previewPhoto(input) {
    const modalPreview = document.getElementById('modalPhotoPreview');
    const profilePreview = document.getElementById('profileImagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            if (modalPreview) modalPreview.src = e.target.result;
            if (profilePreview) profilePreview.src = e.target.result;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Tampilkan notifikasi sukses jika ada pesan dari URL
<?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'update_sukses'): ?>
document.addEventListener('DOMContentLoaded', function() {
    showToast('Profil berhasil diperbarui!', 'success');
    // Hapus parameter dari URL
    const url = new URL(window.location.href);
    url.searchParams.delete('pesan');
    window.history.replaceState({}, document.title, url.pathname);
});
<?php endif; ?>

function showToast(message, type = 'success') {
    let toast = document.querySelector('.toast-notification');
    if(toast) toast.remove();
    
    toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = `
        <span style="color: ${type === 'success' ? '#10b981' : '#3b82f6'}; font-size: 1.1rem;">${type === 'success' ? '✓' : 'ℹ'}</span>
        <span style="font-weight: 500;">${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Tutup modal dengan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditModal();
        closeLogoutModal();
    }
});

// Efek hover tambahan
document.addEventListener('DOMContentLoaded', function() {
    const infoItems = document.querySelectorAll('.info-item');
    infoItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

<?php include '../../layouts/footer.php'; ?>