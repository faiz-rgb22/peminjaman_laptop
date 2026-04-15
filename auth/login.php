<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login - PINJAMLAPTOP | Sistem Peminjaman Laptop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ========== RESET & GLOBAL ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Roboto', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f2b6d 0%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }

        /* Dekorasi latar belakang halus */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(96, 165, 250, 0.08) 0%, rgba(30, 58, 138, 0) 70%);
            pointer-events: none;
        }

        /* ========== CONTAINER UTAMA ========== */
        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            animation: fadeSlideUp 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        /* Animasi masuk yang halus */
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(24px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card login dengan efek modern */
        .login-box {
            background: rgba(255, 255, 255, 0.98);
            padding: 2.2rem 2rem 2rem 2rem;
            border-radius: 28px;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.35), 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .login-box:hover {
            box-shadow: 0 30px 55px -15px rgba(0, 0, 0, 0.4);
        }

        /* Logo & brand */
        .logo-section {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .logo-section h1 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(120deg, #1e3a8a, #2563eb);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 6px;
        }

        .logo-section h1 span {
            background: linear-gradient(120deg, #60a5fa, #3b82f6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .logo-section p {
            color: #5b6e8c;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* Judul dinamis */
        #login-title {
            text-align: center;
            font-size: 1.7rem;
            font-weight: 700;
            color: #0f2b5f;
            margin-bottom: 1.4rem;
            position: relative;
            width: 100%;
            transition: all 0.2s ease;
        }

        /* Role tabs - pill design responsif */
        .role-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 2rem;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 60px;
            width: 100%;
        }

        .role-tabs button {
            flex: 1;
            padding: 10px 8px;
            cursor: pointer;
            border: none;
            background: transparent;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #4a5b7a;
            transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            letter-spacing: 0.2px;
        }

        .role-tabs button:hover {
            color: #1e40af;
            background: rgba(59, 130, 246, 0.08);
        }

        .role-tabs button.active {
            background: #ffffff;
            color: #1e3a8a;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.02);
            font-weight: 700;
            border: 0.5px solid rgba(59, 130, 246, 0.2);
        }

        /* Input group styling premium */
        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e2a47;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.2px;
        }

        .input-group input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 20px;
            font-size: 0.95rem;
            background: #fefefe;
            transition: all 0.2s ease;
            outline: none;
            color: #0f2b3d;
        }

        .input-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
            background: white;
        }

        .input-group input::placeholder {
            color: #a0afc3;
            font-weight: 400;
        }

        /* Tombol utama dengan animasi micro-interaction */
        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(105deg, #1e3a8a, #2563eb);
            color: white;
            border: none;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 6px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
            letter-spacing: 0.3px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(105deg, #0f2b6d, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -8px rgba(30, 64, 175, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(1px);
        }

        /* Back home link */
        .back-home {
            text-align: center;
            margin-top: 1.8rem;
            padding-top: 0.5rem;
        }

        .back-home a {
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-home a:hover {
            color: #1e40af;
        }

        /* ========== NOTIFIKASI PROFESSIONAL DI TENGAH (TOAST) ========== */
        .toast-notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.9);
            background: white;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.98);
            padding: 1rem 2rem;
            border-radius: 60px;
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.3), 0 4px 18px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 5px solid;
            opacity: 0;
            transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            pointer-events: none;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .toast-notification.show {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
            pointer-events: none;
        }

        .toast-notification.success {
            border-left-color: #10b981;
            color: #065f46;
            background: #f0fdf9;
        }

        .toast-notification.error {
            border-left-color: #ef4444;
            color: #991b1b;
            background: #fef2f2;
        }

        .toast-notification.info {
            border-left-color: #3b82f6;
            color: #1e3a8a;
            background: #eff6ff;
        }

        .toast-icon {
            font-size: 1.3rem;
        }

        /* ========== RESPONSIVE DESIGN YANG LEBIH BAIK ========== */
        @media (max-width: 640px) {
            body {
                padding: 16px;
            }
            
            .login-container {
                max-width: 100%;
            }

            .login-box {
                padding: 1.8rem 1.5rem;
                border-radius: 28px;
            }
            
            .logo-section h1 {
                font-size: 1.9rem;
            }
            
            .logo-section p {
                font-size: 0.8rem;
            }
            
            .role-tabs {
                gap: 8px;
                padding: 5px;
            }
            
            .role-tabs button {
                padding: 9px 6px;
                font-size: 0.85rem;
            }
            
            #login-title {
                font-size: 1.5rem;
                margin-bottom: 1.2rem;
            }
            
            .input-group input {
                padding: 12px 14px;
                font-size: 0.9rem;
            }
            
            button[type="submit"] {
                padding: 13px;
                font-size: 0.95rem;
            }
            
            .toast-notification {
                white-space: normal;
                width: 85%;
                max-width: 320px;
                text-align: center;
                padding: 0.9rem 1.4rem;
                border-radius: 28px;
                font-size: 0.9rem;
                line-height: 1.4;
            }
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 1.5rem 1.2rem;
            }
            
            .role-tabs {
                gap: 6px;
            }
            
            .role-tabs button {
                padding: 8px 4px;
                font-size: 0.8rem;
            }
            
            #login-title {
                font-size: 1.35rem;
            }
            
            .logo-section h1 {
                font-size: 1.7rem;
            }
            
            .input-group label {
                font-size: 0.8rem;
                margin-bottom: 6px;
            }
            
            .input-group input {
                padding: 11px 12px;
                font-size: 0.85rem;
            }
            
            .back-home a {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 380px) {
            .role-tabs button {
                font-size: 0.72rem;
                padding: 7px 3px;
            }
            
            .login-box {
                padding: 1.3rem 1rem;
            }
        }

        /* Landscape mode pada mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 12px;
            }
            
            .login-box {
                padding: 1.2rem 1.5rem;
            }
            
            .logo-section {
                margin-bottom: 0.8rem;
            }
            
            .logo-section h1 {
                font-size: 1.5rem;
                margin-bottom: 2px;
            }
            
            .role-tabs {
                margin-bottom: 1rem;
            }
            
            .input-group {
                margin-bottom: 0.8rem;
            }
            
            .back-home {
                margin-top: 1rem;
            }
        }

        /* Micro animasi tambahan */
        .input-group input {
            transition: border 0.2s, box-shadow 0.2s;
        }
        
        .role-tabs button {
            transition: all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        .login-box {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        /* Fokus efek pada label */
        .input-group:focus-within label {
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <div class="logo-section">
            <h1><strong>PINJAM<span>LAPTOP</span></strong></h1>
            <p>Sistem Peminjaman Laptop | Profesional & Terpercaya</p>
        </div>

        <!-- Data pesan dari URL akan diproses oleh JavaScript menjadi toast modern -->
        <?php if(isset($_GET['pesan'])): ?>
            <div id="legacy-notif-data" style="display:none;" 
                 data-pesan="<?php echo htmlspecialchars($_GET['pesan']); ?>">
            </div>
        <?php endif; ?>

        <h2 id="login-title">Login Siswa</h2>

        <div class="role-tabs">
            <button onclick="setRole('peminjam', 'Login Siswa')" id="btn-peminjam" class="active">Siswa</button>
            <button onclick="setRole('petugas', 'Login Petugas')" id="btn-petugas">Petugas</button>
            <button onclick="setRole('admin', 'Login Admin')" id="btn-admin">Admin</button>
        </div>

        <form action="login_aksi.php" method="POST" id="loginForm">
            <input type="hidden" name="role" id="role-input" value="peminjam">
            
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username / NIS / ID" required autocomplete="username">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" name="login">Masuk Sekarang →</button>
        </form>

        <div class="back-home">
            <a href="../index.php">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

<script>
    // ========== FUNGSI TOAST NOTIFIKASI PROFESIONAL DI TENGAH LAYAR ==========
    function showToast(message, type = 'info') {
        // Hapus toast yang sudah ada sebelumnya
        const existingToast = document.querySelector('.toast-notification');
        if(existingToast) existingToast.remove();
        
        // Buat elemen toast baru
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        
        // Ikon berdasarkan tipe notifikasi
        let iconChar = '';
        if(type === 'success') iconChar = '✓';
        else if(type === 'error') iconChar = '⚠';
        else iconChar = 'ℹ';
        
        toast.innerHTML = `
            <span class="toast-icon">${iconChar}</span>
            <span>${message}</span>
        `;
        
        document.body.appendChild(toast);
        
        // Trigger animasi muncul
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        // Hapus setelah 3.5 detik
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if(toast.parentNode) toast.remove();
            }, 300);
        }, 3500);
    }
    
    // ========== HANDLE PESAN DARI URL PARAMETER ==========
    function handleUrlNotifications() {
        const legacyDiv = document.getElementById('legacy-notif-data');
        if(legacyDiv) {
            const pesan = legacyDiv.getAttribute('data-pesan');
            if(pesan) {
                let toastMsg = '';
                let toastType = 'error';
                
                if(pesan === 'username_salah') {
                    toastMsg = 'Username tidak ditemukan! Periksa kembali data Anda.';
                    toastType = 'error';
                } 
                else if(pesan === 'password_salah') {
                    toastMsg = 'Password yang Anda masukkan salah!';
                    toastType = 'error';
                }
                else if(pesan === 'berhasil_daftar') {
                    toastMsg = 'Pendaftaran Berhasil! Silakan login dengan akun Anda.';
                    toastType = 'success';
                }
                else if(pesan === 'logout_sukses') {
                    toastMsg = 'Anda telah berhasil keluar dari sistem. Sampai jumpa!';
                    toastType = 'success';
                }
                else {
                    toastMsg = 'Login gagal, periksa kembali data Anda!';
                    toastType = 'error';
                }
                
                // Tampilkan toast di tengah
                showToast(toastMsg, toastType);
                
                // Hapus parameter pesan dari URL tanpa reload halaman
                const url = new URL(window.location.href);
                if(url.searchParams.has('pesan')) {
                    url.searchParams.delete('pesan');
                    window.history.replaceState({}, document.title, url.pathname + url.search);
                }
                // Hapus elemen legacy
                legacyDiv.remove();
            }
        }
        
        // Cek parameter logout sukses
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('logout') && urlParams.get('logout') === 'sukses') {
            showToast('Anda telah keluar dari sistem. Sampai jumpa kembali!', 'success');
            urlParams.delete('logout');
            const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
            window.history.replaceState({}, document.title, newUrl);
        }
        
        // Cek hash logout
        if(window.location.hash === '#logout') {
            showToast('Anda telah logout dengan aman.', 'success');
            window.location.hash = '';
        }
    }
    
    // ========== SET ROLE DAN UPDATE UI ==========
    function setRole(role, title) {
        // Update hidden input
        const roleInput = document.getElementById('role-input');
        if(roleInput) roleInput.value = role;
        
        // Update judul halaman
        const titleEl = document.getElementById('login-title');
        if(titleEl) titleEl.innerText = title;
        
        // Update active class pada tabs
        const btns = document.querySelectorAll('.role-tabs button');
        btns.forEach(btn => btn.classList.remove('active'));
        const activeBtn = document.getElementById(`btn-${role}`);
        if(activeBtn) activeBtn.classList.add('active');
        
        // Efek animasi ringan pada judul
        if(titleEl) {
            titleEl.style.transform = 'scale(1.02)';
            setTimeout(() => {
                if(titleEl) titleEl.style.transform = '';
            }, 120);
        }
    }
    
    // ========== INISIALISASI HALAMAN ==========
    document.addEventListener('DOMContentLoaded', function() {
        // Proses notifikasi dari URL
        handleUrlNotifications();
        
        // Pastikan role yang aktif sesuai dengan nilai hidden input (default peminjam)
        const currentRole = document.getElementById('role-input')?.value || 'peminjam';
        if(currentRole === 'peminjam') {
            setRole('peminjam', 'Login Siswa');
        } else if(currentRole === 'petugas') {
            setRole('petugas', 'Login Petugas');
        } else if(currentRole === 'admin') {
            setRole('admin', 'Login Admin');
        }
        
        // Efek loading pada tombol submit
        const form = document.getElementById('loginForm');
        if(form) {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerText;
                submitBtn.innerText = 'Memproses ...';
                submitBtn.style.opacity = '0.8';
                // Reset setelah 2 detik (akan tergantikan oleh redirect sebenarnya)
                setTimeout(() => {
                    if(submitBtn.innerText === 'Memproses ...') {
                        submitBtn.innerText = originalText;
                        submitBtn.style.opacity = '1';
                    }
                }, 2000);
            });
        }
        
        // Animasi hover pada card (desktop)
        const loginBox = document.querySelector('.login-box');
        if(loginBox && window.innerWidth > 768) {
            loginBox.addEventListener('mouseenter', () => {
                loginBox.style.transform = 'translateY(-3px)';
            });
            loginBox.addEventListener('mouseleave', () => {
                loginBox.style.transform = 'translateY(0)';
            });
        }
        
        // Tambahkan efek fokus pada input group
        const inputs = document.querySelectorAll('.input-group input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transition = 'all 0.2s';
            });
        });
    });
    
    // Handler untuk resize window (memastikan toast tetap di tengah)
    window.addEventListener('resize', function() {
        const toast = document.querySelector('.toast-notification');
        if(toast && toast.classList.contains('show')) {
            // Reposisi toast tetap di tengah (CSS sudah handle, hanya memastikan)
            toast.style.transform = 'translate(-50%, -50%) scale(1)';
        }
    });
</script>

<!-- 
    ========== KOMENTAR KODE ==========
    1. Halaman ini merupakan halaman login dengan 3 role (Siswa, Petugas, Admin).
    2. Tidak ada tombol register sesuai permintaan (link register dihapus).
    3. Notifikasi menggunakan toast modern yang muncul di tengah layar, menggantikan notifikasi default PHP.
    4. Semua fungsi login tetap berjalan ke login_aksi.php dengan method POST.
    5. Responsif sempurna untuk semua ukuran layar (mobile, tablet, desktop, landscape).
    6. Warna tetap menggunakan skema biru (#1e3a8a, #2563eb) sesuai identitas LAPTOPRENT.
    7. Animasi halus pada card, tombol, dan tabs untuk kesan profesional.
    8. Pesan error/sukses dari parameter GET ditangani JavaScript dan ditampilkan sebagai toast.
    9. Parameter logout=sukses juga didukung untuk menampilkan notifikasi logout berhasil.
    10. Kode bersih, terstruktur, dan mudah dipelihara.
-->
</body>
</html>