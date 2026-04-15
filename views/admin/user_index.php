<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

$query_str = "SELECT akun.*, peminjam.nama_siswa, peminjam.nis, peminjam.no_telp, peminjam.email, peminjam.foto_profil, peminjam.id_kelas, kelas.nama_kelas 
              FROM akun 
              LEFT JOIN peminjam ON akun.id_akun = peminjam.id_akun 
              LEFT JOIN kelas ON peminjam.id_kelas = kelas.id_kelas";

if ($search != "") {
    $query_str .= " WHERE akun.username LIKE '%$search%' OR peminjam.nama_siswa LIKE '%$search%'";
}

$query_str .= " ORDER BY akun.role ASC";
$sql = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - PINJAMLAPTOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-dark: #0f2b6d;
            --primary-light: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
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

        .search-bar {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-input {
            padding: 12px 20px;
            border-radius: 60px;
            border: 1px solid var(--border);
            background: white;
            width: 280px;
            font-size: 0.875rem;
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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

        .badge.admin {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.petugas {
            background: #e0f2fe;
            color: #075985;
        }

        .badge.peminjam {
            background: #dcfce7;
            color: #166534;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .action-btn {
            background: none;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-view {
            color: var(--primary);
            background: #eff6ff;
        }

        .btn-view:hover {
            background: var(--primary);
            color: white;
        }

        .btn-edit {
            color: var(--warning);
            background: #fffbeb;
        }

        .btn-edit:hover {
            background: var(--warning);
            color: white;
        }

        .btn-delete {
            color: var(--danger);
            background: #fef2f2;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            animation: slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 90%;
            max-width: 550px;
            max-height: 85vh;
            overflow-y: auto;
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
            padding: 24px 28px;
            text-align: center;
        }

        .modal-header.tambah {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }

        .modal-header.edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .modal-header.detail {
            background: linear-gradient(135deg, var(--dark), #1e293b);
            color: white;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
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
            font-size: 0.75rem;
            color: var(--slate);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            font-size: 0.875rem;
            transition: var(--transition);
            font-family: inherit;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .info-card {
            background: #f8fafc;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid var(--border);
            margin-bottom: 12px;
        }

        .info-label {
            display: block;
            font-size: 0.6875rem;
            color: var(--slate);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9375rem;
        }

        .profile-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 12px;
        }

        .toast-notification {
            position: fixed;
            top: 24px;
            right: 24px;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 16px 20px;
            min-width: 320px;
            max-width: 400px;
            z-index: 1100;
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(400px);
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border-left: 4px solid;
        }

        .toast-notification.show {
            transform: translateX(0);
        }

        .toast-notification.success {
            border-left-color: var(--success);
        }

        .toast-notification.error {
            border-left-color: var(--danger);
        }

        .toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .toast-icon.success {
            background: #dcfce7;
            color: var(--success);
        }

        .toast-icon.error {
            background: #fee2e2;
            color: var(--danger);
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .toast-message {
            font-size: 0.75rem;
            color: var(--slate);
        }

        .toast-close {
            cursor: pointer;
            color: var(--slate);
            transition: var(--transition);
        }

        .toast-close:hover {
            color: var(--dark);
        }

        .status-banner {
            padding: 16px;
            border-radius: 16px;
            text-align: center;
            font-weight: 700;
            font-size: 0.8125rem;
            margin-top: 16px;
        }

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
            
            .header-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-bar {
                flex-direction: column;
            }
            
            .search-input {
                width: 100%;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 6px;
            }
            
            .toast-notification {
                left: 16px;
                right: 16px;
                min-width: auto;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <div class="header-section">
            <h2><i class="fas fa-users" style="color: var(--primary); margin-right: 12px;"></i> Manajemen Pengguna</h2>
            <div class="search-bar">
                <form action="" method="GET" style="display: flex; gap: 8px;">
                    <input type="text" name="search" class="search-input" placeholder="Cari username atau nama..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn-primary" style="padding: 12px 20px;">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
                <button onclick="openModal('tambahModal')" class="btn-primary">
                    <i class="fas fa-plus"></i> Akun Baru
                </button>
            </div>
        </div>

        <div class="table-container">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Kelas</th>
                            <th style="text-align: center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($d = mysqli_fetch_array($sql)): 
                            $foto = !empty($d['foto_profil']) && file_exists("../../assets/img/profile/".$d['foto_profil']) 
                                    ? "../../assets/img/profile/".$d['foto_profil'] 
                                    : "../../assets/img/default-user.png";
                            
                            // Set display name based on role
                            if($d['role'] == 'admin') {
                                $display_name = 'Administrator';
                                $nis_value = '-';
                                $telp_value = '-';
                                $email_value = '-';
                                $kelas_value = '-';
                            } elseif($d['role'] == 'petugas') {
                                $display_name = 'Petugas Lab';
                                $nis_value = '-';
                                $telp_value = '-';
                                $email_value = '-';
                                $kelas_value = '-';
                            } else {
                                $display_name = !empty($d['nama_siswa']) ? htmlspecialchars($d['nama_siswa']) : 'Belum lengkap';
                                $nis_value = !empty($d['nis']) ? htmlspecialchars($d['nis']) : '-';
                                $telp_value = !empty($d['no_telp']) ? htmlspecialchars($d['no_telp']) : '-';
                                $email_value = !empty($d['email']) ? htmlspecialchars($d['email']) : '-';
                                $kelas_value = !empty($d['nama_kelas']) ? htmlspecialchars($d['nama_kelas']) : '-';
                            }
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($d['username']) ?></strong></td>
                            <td><?= $display_name ?></td>
                            <td>
                                <span class="badge <?= $d['role'] ?>">
                                    <i class="fas <?= $d['role'] == 'admin' ? 'fa-crown' : ($d['role'] == 'petugas' ? 'fa-user-tie' : 'fa-user-graduate') ?>"></i>
                                    <?= strtoupper($d['role']) ?>
                                </span>
                            </td>
                            <td><?= $kelas_value ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn btn-view" onclick="viewDetail('<?= $foto ?>', '<?= addslashes($display_name) ?>', '<?= addslashes($d['username']) ?>', '<?= $d['role'] ?>', '<?= $nis_value ?>', '<?= $telp_value ?>', '<?= $email_value ?>', '<?= $kelas_value ?>', '<?= $d['id_akun'] ?>')">
                                        <i class="fas fa-eye"></i> Lihat
                                    </button>
                                    <button class="action-btn btn-edit" onclick="openEdit('<?= $d['id_akun'] ?>', '<?= addslashes($d['username']) ?>', '<?= $d['role'] ?>', '<?= addslashes($d['nama_siswa']) ?>', '<?= addslashes($d['nis']) ?>', '<?= addslashes($d['no_telp']) ?>', '<?= addslashes($d['email']) ?>', '<?= $d['id_kelas'] ?>')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <?php if($d['username'] != $_SESSION['username']): ?>
                                        <button class="action-btn btn-delete" onclick="confirmDelete('<?= $d['id_akun'] ?>', '<?= addslashes($d['username']) ?>')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div id="tambahModal" class="modal">
    <div class="modal-content">
        <div class="modal-header tambah">
            <h3><i class="fas fa-user-plus"></i> Tambah Akun Baru</h3>
        </div>
        <form action="user_simpan.php" method="POST" class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" class="form-input" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user-circle"></i> Nama Lengkap</label>
                    <input type="text" name="nama_siswa" class="form-input" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> NIS</label>
                    <input type="text" name="nis" class="form-input" required>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No. Telepon</label>
                    <input type="text" name="no_telp" class="form-input" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-graduation-cap"></i> Kelas</label>
                <select name="id_kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php
                    $qk = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas");
                    while($k = mysqli_fetch_array($qk)) {
                        echo "<option value='".$k['id_kelas']."'>".htmlspecialchars($k['nama_kelas'])."</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" name="tambah_user" class="btn-primary" style="width:100%; margin-top: 8px;">
                <i class="fas fa-save"></i> Simpan Data
            </button>
        </form>
    </div>
</div>

<!-- Modal Edit User -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header edit">
            <h3><i class="fas fa-edit"></i> Edit Data Pengguna</h3>
        </div>
        <form action="user_update_proses.php" method="POST" class="modal-body">
            <input type="hidden" name="id_akun" id="edit-id">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" id="edit-username" class="form-input" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Role</label>
                    <select name="role" id="edit-role" class="form-select" onchange="toggleEditFields()">
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="peminjam">Peminjam</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-key"></i> Password Baru</label>
                <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak ingin mengganti password">
            </div>
            <div id="editSiswaFields">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user-circle"></i> Nama Siswa</label>
                        <input type="text" name="nama_siswa" id="edit-nama" class="form-input">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> NIS</label>
                        <input type="text" name="nis" id="edit-nis" class="form-input">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> No. Telepon</label>
                        <input type="text" name="no_telp" id="edit-telp" class="form-input">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" id="edit-email" class="form-input">
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-graduation-cap"></i> Kelas</label>
                    <select name="id_kelas" id="edit-kelas" class="form-select">
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        $qk2 = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas");
                        while($k = mysqli_fetch_array($qk2)) {
                            echo "<option value='".$k['id_kelas']."'>".htmlspecialchars($k['nama_kelas'])."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <button type="submit" name="update" class="btn-primary" style="width:100%; background: linear-gradient(135deg, #f59e0b, #d97706); margin-top: 8px;">
                <i class="fas fa-save"></i> Update Data
            </button>
        </form>
    </div>
</div>

<!-- Modal Detail User -->
<div id="detailModal" class="modal">
    <div class="modal-content" style="max-width: 450px;">
        <div class="modal-header detail" style="text-align: center;">
            <img id="p-foto" class="profile-photo" src="" alt="Foto Profil">
            <h3 id="p-nama" style="margin: 8px 0 4px 0;"></h3>
            <div id="p-role-badge"></div>
        </div>
        <div class="modal-body">
            <div class="info-card">
                <span class="info-label"><i class="fas fa-user"></i> Username</span>
                <div class="info-value" id="p-user"></div>
            </div>
            <div id="nis-card" class="info-card">
                <span class="info-label"><i class="fas fa-id-card"></i> NIS</span>
                <div class="info-value" id="p-nis"></div>
            </div>
            <div id="telp-card" class="info-card">
                <span class="info-label"><i class="fas fa-phone"></i> WhatsApp</span>
                <div class="info-value" id="p-telp-view"></div>
            </div>
            <div id="email-card" class="info-card">
                <span class="info-label"><i class="fas fa-envelope"></i> Email</span>
                <div class="info-value" id="p-email-view"></div>
            </div>
            <div id="kelas-card" class="info-card">
                <span class="info-label"><i class="fas fa-graduation-cap"></i> Kelas</span>
                <div class="info-value" id="p-kelas"></div>
            </div>
            <div id="status-peminjaman" class="status-banner" style="display: none;"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Toast Notification
    function showToast(title, message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `
            <div class="toast-icon ${type}">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            </div>
            <div class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
    
    // Check URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('success')) {
        const successType = urlParams.get('success');
        const nama = urlParams.get('nama') || '';
        if(successType === 'tambah') {
            showToast('Berhasil!', `Akun baru berhasil ditambahkan.`, 'success');
        } else if(successType === 'edit') {
            showToast('Berhasil!', `Data pengguna berhasil diperbarui.`, 'success');
        } else if(successType === 'hapus') {
            showToast('Berhasil!', `Pengguna berhasil dihapus.`, 'success');
        }
        const url = new URL(window.location.href);
        url.searchParams.delete('success');
        url.searchParams.delete('nama');
        window.history.replaceState({}, document.title, url.pathname);
    }
    
    if(urlParams.has('error')) {
        showToast('Gagal!', decodeURIComponent(urlParams.get('error')), 'error');
        const url = new URL(window.location.href);
        url.searchParams.delete('error');
        window.history.replaceState({}, document.title, url.pathname);
    }
    
    // Modal Functions
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
        document.body.style.overflow = 'auto';
    }
    
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            closeModal();
        }
    }
    
    // Toggle Edit Fields
    function toggleEditFields() {
        const role = document.getElementById('edit-role').value;
        const siswaFields = document.getElementById('editSiswaFields');
        if (role === 'admin' || role === 'petugas') {
            siswaFields.style.display = 'none';
        } else {
            siswaFields.style.display = 'block';
        }
    }
    
    // Edit Function
    function openEdit(id, user, role, nama, nis, telp, email, kelas) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-username').value = user || '';
        document.getElementById('edit-role').value = role;
        
        if (role === 'peminjam') {
            document.getElementById('editSiswaFields').style.display = 'block';
            document.getElementById('edit-nama').value = nama || '';
            document.getElementById('edit-nis').value = nis || '';
            document.getElementById('edit-telp').value = telp || '';
            document.getElementById('edit-email').value = email || '';
            document.getElementById('edit-kelas').value = kelas || '';
        } else {
            document.getElementById('editSiswaFields').style.display = 'none';
        }
        
        openModal('editModal');
    }
    
    // Detail View Function
    function viewDetail(foto, nama, user, role, nis, telp, email, kelas, id_akun) {
        document.getElementById('p-foto').src = foto;
        document.getElementById('p-nama').innerText = nama;
        document.getElementById('p-user').innerText = user;
        document.getElementById('p-nis').innerText = nis;
        document.getElementById('p-telp-view').innerText = telp;
        document.getElementById('p-email-view').innerText = email;
        document.getElementById('p-kelas').innerText = kelas;
        document.getElementById('p-role-badge').innerHTML = `<span class="badge ${role}" style="background: rgba(255,255,255,0.2); color: white;">${role.toUpperCase()}</span>`;
        
        const isPeminjam = (role === 'peminjam');
        document.getElementById('nis-card').style.display = isPeminjam ? 'block' : 'none';
        document.getElementById('telp-card').style.display = isPeminjam ? 'block' : 'none';
        document.getElementById('email-card').style.display = isPeminjam ? 'block' : 'none';
        document.getElementById('kelas-card').style.display = isPeminjam ? 'block' : 'none';
        
        const statusBox = document.getElementById('status-peminjaman');
        if (isPeminjam) {
            statusBox.style.display = 'block';
            statusBox.style.background = '#f1f5f9';
            statusBox.style.color = '#475569';
            statusBox.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari data pinjaman...';
            
            fetch(`get_user_status.php?id_akun=${id_akun}`)
                .then(res => res.json())
                .then(data => {
                    if(data.sedang_pinjam) {
                        statusBox.style.background = '#fffbeb';
                        statusBox.style.color = '#92400e';
                        statusBox.innerHTML = `<i class="fas fa-exclamation-triangle"></i> SEDANG PINJAM: ${data.laptop}<br><small>${data.tgl}</small>`;
                    } else {
                        statusBox.style.background = '#ecfdf5';
                        statusBox.style.color = '#065f46';
                        statusBox.innerHTML = '<i class="fas fa-check-circle"></i> TIDAK ADA PINJAMAN AKTIF';
                    }
                })
                .catch(() => {
                    statusBox.style.background = '#fef2f2';
                    statusBox.style.color = '#991b1b';
                    statusBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> Gagal memuat status';
                });
        } else {
            statusBox.style.display = 'none';
        }
        
        openModal('detailModal');
    }
    
    // Delete Confirmation
    function confirmDelete(id, username) {
        Swal.fire({
            title: 'Hapus Pengguna?',
            html: `Apakah Anda yakin ingin menghapus pengguna <strong>${username}</strong>?<br><span style="font-size: 0.8rem;">Tindakan ini tidak dapat dibatalkan.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `user_hapus.php?id=${id}`;
            }
        });
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>

</body>
</html>