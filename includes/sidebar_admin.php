<!-- ============================================
     MODERN SIDEBAR ADMIN - PROFESSIONAL & RESPONSIVE
     ============================================ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    /* ============================================
       SIDEBAR STYLES - MODERN & RESPONSIVE
       ============================================ */
    
    /* Sidebar Container */
    .admin-sidebar {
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
    .admin-sidebar::-webkit-scrollbar {
        width: 4px;
    }
    
    .admin-sidebar::-webkit-scrollbar-track {
        background: #334155;
    }
    
    .admin-sidebar::-webkit-scrollbar-thumb {
        background: #38bdf8;
        border-radius: 4px;
    }
    
    /* Sidebar Logo Section */
    .sidebar-logo {
        padding: 28px 20px;
        text-align: center;
        border-bottom: 1px solid rgba(56, 189, 248, 0.2);
        background: rgba(15, 23, 42, 0.5);
        flex-shrink: 0;
    }
    
    .sidebar-logo h2 {
        background: linear-gradient(135deg, #38bdf8, #3b82f6);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin: 0;
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: 1px;
    }
    
    .sidebar-logo span {
        background: linear-gradient(135deg, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .sidebar-logo small {
        color: #94a3b8;
        font-size: 0.7rem;
        display: block;
        margin-top: 6px;
    }
    
    /* Menu Container */
    .sidebar-menu {
        flex: 1;
        padding: 24px 0;
    }
    
    /* Menu Section Title */
    .menu-section-title {
        padding: 16px 24px 8px;
        margin: 0;
        font-size: 0.65rem;
        color: #5b6e8c;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.2px;
    }
    
    /* Menu Items */
    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .menu-item {
        padding: 4px 16px;
    }
    
    .menu-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.25s ease;
        font-size: 0.875rem;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }
    
    .menu-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #38bdf8, #3b82f6);
        transform: scaleY(0);
        transition: transform 0.25s ease;
    }
    
    .menu-link:hover::before,
    .menu-link.active::before {
        transform: scaleY(1);
    }
    
    .menu-link:hover {
        background: rgba(56, 189, 248, 0.1);
        color: white;
        transform: translateX(4px);
    }
    
    .menu-link.active {
        background: rgba(56, 189, 248, 0.15);
        color: white;
    }
    
    .menu-icon {
        width: 24px;
        font-size: 1.1rem;
        text-align: center;
        transition: transform 0.2s ease;
    }
    
    .menu-link:hover .menu-icon {
        transform: scale(1.1);
    }
    
    .menu-text {
        flex: 1;
    }
    
    /* Logout Section */
    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid rgba(56, 189, 248, 0.15);
        margin-top: auto;
        flex-shrink: 0;
    }
    
    .logout-btn {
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
    
    .logout-btn:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
        transform: translateX(4px);
    }
    
    .logout-btn i {
        font-size: 1rem;
        transition: transform 0.2s ease;
    }
    
    .logout-btn:hover i {
        transform: translateX(2px);
    }
    
    /* Mobile Menu Toggle Button */
    .sidebar-toggle {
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
    
    .sidebar-toggle:hover {
        transform: scale(1.05);
    }
    
    /* Mobile Overlay */
    .sidebar-overlay {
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
        .admin-sidebar {
            transform: translateX(-100%);
            width: 280px;
        }
        
        .admin-sidebar.mobile-open {
            transform: translateX(0);
        }
        
        .sidebar-toggle {
            display: flex;
        }
        
        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
    }
    
    @media (max-width: 768px) {
        .admin-sidebar {
            width: 260px;
        }
        
        .sidebar-logo {
            padding: 20px 16px;
        }
        
        .sidebar-logo h2 {
            font-size: 1.25rem;
        }
        
        .menu-link {
            padding: 10px 14px;
            font-size: 0.8125rem;
        }
        
        .menu-icon {
            width: 20px;
            font-size: 0.9rem;
        }
        
        .logout-btn {
            padding: 10px 14px;
            font-size: 0.8125rem;
        }
    }
    
    /* Animation for active page indicator */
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
    
    .menu-link.active .menu-text {
        animation: slideIn 0.3s ease;
    }
</style>

<!-- Mobile Toggle Button -->
<button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar Container -->
<aside class="admin-sidebar" id="adminSidebar">
    <!-- Logo Section -->
    <div class="sidebar-logo">
        <h2>PINJAM<span>LAPTOP</span></h2>
        <small>Administrator Mode</small>
    </div>
    
    <!-- Menu Section -->
    <div class="sidebar-menu">
        <!-- Main Menu -->
        <div class="menu-section-title">Menu Utama</div>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="../admin/dashboard.php" class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line menu-icon"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
        </ul>
        
        <!-- Management Data Section -->
        <div class="menu-section-title">Manajemen Data</div>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="../admin/user_index.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'user_index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users menu-icon"></i>
                    <span class="menu-text">Data User</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="../admin/laptop_index.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'laptop_index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-laptop menu-icon"></i>
                    <span class="menu-text">Data Alat</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="../admin/kategori_index.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'kategori_index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-tags menu-icon"></i>
                    <span class="menu-text">Kategori Alat</span>
                </a>
            </li>
        </ul>
        
        <!-- Transaction Section -->
        <div class="menu-section-title">Transaksi & Log</div>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="../admin/peminjaman_index.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'peminjaman_index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-book-open menu-icon"></i>
                    <span class="menu-text">Data Peminjaman</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="../admin/pengembalian.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'pengembalian') !== false ? 'active' : '' ?>">
                    <i class="fas fa-undo-alt menu-icon"></i>
                    <span class="menu-text">Data Pengembalian</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="../admin/log_index.php" class="menu-link <?= strpos($_SERVER['PHP_SELF'], 'log_index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-history menu-icon"></i>
                    <span class="menu-text">Log Aktivitas</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Footer with Logout Button -->
    <div class="sidebar-footer">
        <button onclick="konfirmasiLogout()" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </div>
</aside>

<script>
    // ============================================
    // SIDEBAR FUNCTIONS - MOBILE RESPONSIVE
    // ============================================
    
    function toggleSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
        
        // Prevent body scroll when sidebar is open on mobile
        if (sidebar.classList.contains('mobile-open')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    
    function closeSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // Close sidebar on window resize (if screen becomes larger)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // ============================================
    // LOGOUT CONFIRMATION WITH SWEETALERT2
    // ============================================
    
    function konfirmasiLogout() {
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
                window.location.href = "../../auth/logout.php";
            }
        });
    }
    
    // ============================================
    // AUTO DETECT ACTIVE MENU (if not using PHP)
    // ============================================
    
    document.addEventListener('DOMContentLoaded', function() {
        const currentUrl = window.location.pathname;
        const menuLinks = document.querySelectorAll('.menu-link');
        
        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && currentUrl.includes(href)) {
                link.classList.add('active');
            }
        });
    });
    
    // Close sidebar when clicking a link on mobile
    document.querySelectorAll('.menu-link').forEach(link => {
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024) {
                setTimeout(() => {
                    closeSidebar();
                }, 150);
            }
        });
    });
</script>

<!-- Add margin to main content when sidebar is fixed -->
<style>
    /* Adjust main content margin to accommodate sidebar */
    .main-content {
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }
    
    @media (max-width: 1024px) {
        .main-content {
            margin-left: 0;
        }
    }
</style>