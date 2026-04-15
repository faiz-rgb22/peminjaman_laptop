<?php
$base = "http://localhost/peminjaman_laptop/views/";
?>

<!-- ============================================
     MODERN SIDEBAR PETUGAS - PROFESSIONAL & RESPONSIVE
     ============================================ -->
<style>
    /* ============================================
       SIDEBAR STYLES - MODERN & CONSISTENT
       ============================================ */
    
    .sidebar-petugas {
        width: 280px;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    /* Scrollbar Styling */
    .sidebar-petugas::-webkit-scrollbar {
        width: 4px;
    }
    
    .sidebar-petugas::-webkit-scrollbar-track {
        background: #334155;
    }
    
    .sidebar-petugas::-webkit-scrollbar-thumb {
        background: #3b82f6;
        border-radius: 4px;
    }
    
    /* Sidebar Header */
    .sidebar-header-petugas {
        padding: 28px 24px;
        text-align: center;
        border-bottom: 1px solid rgba(59, 130, 246, 0.2);
        background: rgba(15, 23, 42, 0.5);
        flex-shrink: 0;
    }
    
    .sidebar-header-petugas h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        margin: 0;
        background: linear-gradient(135deg, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        letter-spacing: -0.5px;
    }
    
    .sidebar-header-petugas h3 span {
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .sidebar-header-petugas small {
        display: block;
        color: #94a3b8;
        font-size: 0.7rem;
        margin-top: 6px;
        letter-spacing: 0.5px;
    }
    
    /* Menu Container */
    .sidebar-menu-petugas {
        flex: 1;
        padding: 20px 0;
    }
    
    /* Menu Items */
    .sidebar-menu-petugas ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-menu-petugas li {
        padding: 4px 16px;
    }
    
    .sidebar-menu-petugas li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    
    .sidebar-menu-petugas li a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #3b82f6, #60a5fa);
        transform: scaleY(0);
        transition: transform 0.25s ease;
    }
    
    .sidebar-menu-petugas li a:hover::before,
    .sidebar-menu-petugas li a.active::before {
        transform: scaleY(1);
    }
    
    .sidebar-menu-petugas li a:hover {
        background: rgba(59, 130, 246, 0.1);
        color: white;
        transform: translateX(4px);
    }
    
    .sidebar-menu-petugas li a.active {
        background: rgba(59, 130, 246, 0.15);
        color: white;
    }
    
    /* Section Title */
    .menu-section-title {
        padding: 16px 24px 8px;
        margin: 0;
        font-size: 0.65rem;
        color: #5b6e8c;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.2px;
    }
    
    /* Footer */
    .sidebar-footer-petugas {
        padding: 20px;
        border-top: 1px solid rgba(59, 130, 246, 0.15);
        margin-top: auto;
        flex-shrink: 0;
    }
    
    .logout-btn-petugas {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 12px 16px;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    
    .logout-btn-petugas:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
        transform: translateX(4px);
    }
    
    .logout-btn-petugas i {
        font-size: 1rem;
        transition: transform 0.2s ease;
    }
    
    .logout-btn-petugas:hover i {
        transform: translateX(2px);
    }
    
    /* Mobile Menu Toggle */
    .sidebar-toggle-petugas {
        position: fixed;
        left: 20px;
        top: 20px;
        z-index: 1001;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        border: none;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
    
    .sidebar-toggle-petugas:hover {
        transform: scale(1.05);
    }
    
    /* Mobile Overlay */
    .sidebar-overlay-petugas {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 999;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    /* Responsive Styles */
    @media (max-width: 1024px) {
        .sidebar-petugas {
            transform: translateX(-100%);
            width: 280px;
        }
        
        .sidebar-petugas.mobile-open {
            transform: translateX(0);
        }
        
        .sidebar-toggle-petugas {
            display: flex;
        }
        
        .sidebar-overlay-petugas.active {
            display: block;
            opacity: 1;
        }
    }
    
    @media (max-width: 768px) {
        .sidebar-petugas {
            width: 260px;
        }
        
        .sidebar-header-petugas {
            padding: 20px 16px;
        }
        
        .sidebar-header-petugas h3 {
            font-size: 1.25rem;
        }
        
        .sidebar-menu-petugas li a {
            padding: 10px 14px;
            font-size: 0.8125rem;
        }
        
        .logout-btn-petugas {
            padding: 10px 14px;
            font-size: 0.8125rem;
        }
    }
    
    /* Animation for active page */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .sidebar-menu-petugas li a.active {
        animation: slideIn 0.3s ease;
    }
    
    /* Adjust main content margin */
    .main-content-petugas {
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }
    
    @media (max-width: 1024px) {
        .main-content-petugas {
            margin-left: 0;
        }
    }
</style>

<!-- Mobile Toggle Button -->
<button class="sidebar-toggle-petugas" id="sidebarTogglePetugas" onclick="toggleSidebarPetugas()">
    <i class="fas fa-bars"></i>
</button>

<!-- Mobile Overlay -->
<div class="sidebar-overlay-petugas" id="sidebarOverlayPetugas" onclick="closeSidebarPetugas()"></div>

<!-- Sidebar Container -->
<aside class="sidebar-petugas" id="sidebarPetugas">
    <!-- Header Section -->
    <div class="sidebar-header-petugas">
        <h3>PINJAM<span>LAPTOP</span></h3>
        <small>Petugas Panel</small>
    </div>
    
    <!-- Menu Section -->
    <div class="sidebar-menu-petugas">
        <!-- Main Menu -->
        <div class="menu-section-title">Menu Utama</div>
        <ul>
            <li>
                <a href="<?php echo $base; ?>petugas/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line" style="width: 20px;"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
        
        <!-- Transaction Section -->
        <div class="menu-section-title">Transaksi</div>
        <ul>
            <li>
                <a href="<?php echo $base; ?>petugas/persetujuan.php" class="<?= strpos($_SERVER['PHP_SELF'], 'persetujuan') !== false ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list" style="width: 20px;"></i>
                    <span>Persetujuan Peminjaman</span>
                </a>
            </li>
            <li>
                <a href="<?php echo $base; ?>petugas/data_peminjaman.php" class="<?= strpos($_SERVER['PHP_SELF'], 'data_peminjaman') !== false ? 'active' : '' ?>">
                    <i class="fas fa-exchange-alt" style="width: 20px;"></i>
                    <span>Data Peminjaman</span>
                </a>
            </li>
            <li>
                <a href="<?php echo $base; ?>petugas/kelola_laptop.php" class="<?= strpos($_SERVER['PHP_SELF'], 'pengembalian') !== false ? 'active' : '' ?>">
                    <i class="fas fa-undo-alt" style="width: 20px;"></i>
                    <span>Kelola Laptop</span>
                </a>
            </li>
        </ul>
        
        <?php if($_SESSION['role'] == 'admin'): ?>
            <!-- Admin Section (Only visible for admin) -->
            <div class="menu-section-title">Administrator</div>
            <ul>
                <li>
                    <a href="<?php echo $base; ?>admin/data_laptop.php" class="<?= strpos($_SERVER['PHP_SELF'], 'data_laptop') !== false ? 'active' : '' ?>">
                        <i class="fas fa-laptop" style="width: 20px;"></i>
                        <span>Data Laptop</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base; ?>admin/data_siswa.php" class="<?= strpos($_SERVER['PHP_SELF'], 'data_siswa') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users" style="width: 20px;"></i>
                        <span>Data Siswa</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base; ?>admin/kategori.php" class="<?= strpos($_SERVER['PHP_SELF'], 'kategori') !== false ? 'active' : '' ?>">
                        <i class="fas fa-tags" style="width: 20px;"></i>
                        <span>Kategori Alat</span>
                    </a>
                </li>
            </ul>
        <?php endif; ?>
    </div>
    
    <!-- Footer with Logout Button -->
    <div class="sidebar-footer-petugas">
        <a href="javascript:void(0)" onclick="confirmLogoutPetugas()" class="logout-btn-petugas">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ============================================
    // SIDEBAR FUNCTIONS - MOBILE RESPONSIVE
    // ============================================
    
    function toggleSidebarPetugas() {
        const sidebar = document.getElementById('sidebarPetugas');
        const overlay = document.getElementById('sidebarOverlayPetugas');
        
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
        
        // Prevent body scroll when sidebar is open on mobile
        if (sidebar.classList.contains('mobile-open')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    
    function closeSidebarPetugas() {
        const sidebar = document.getElementById('sidebarPetugas');
        const overlay = document.getElementById('sidebarOverlayPetugas');
        
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // Close sidebar on window resize (if screen becomes larger)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            const sidebar = document.getElementById('sidebarPetugas');
            const overlay = document.getElementById('sidebarOverlayPetugas');
            
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // ============================================
    // LOGOUT CONFIRMATION WITH SWEETALERT2
    // ============================================
    
    function confirmLogoutPetugas() {
        Swal.fire({
            title: 'Konfirmasi Keluar',
            text: "Apakah Anda yakin ingin keluar dari sistem?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Logout!',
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
                    text: 'Sedang keluar dari sistem',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirect to logout page
                window.location.href = "http://localhost/peminjaman_laptop/auth/logout.php";
            }
        });
    }
    
    // ============================================
    // AUTO DETECT ACTIVE MENU
    // ============================================
    
    document.addEventListener('DOMContentLoaded', function() {
        const currentUrl = window.location.pathname;
        const menuLinks = document.querySelectorAll('.sidebar-menu-petugas a');
        
        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && currentUrl.includes(href)) {
                link.classList.add('active');
            }
        });
    });
    
    // Close sidebar when clicking a link on mobile
    document.querySelectorAll('.sidebar-menu-petugas a').forEach(link => {
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024) {
                setTimeout(() => {
                    closeSidebarPetugas();
                }, 150);
            }
        });
    });
</script>

<!-- Font Awesome for icons (add to your header if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">