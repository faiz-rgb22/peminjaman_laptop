<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// --- FUNGSI GENERATE KODE OTOMATIS ---
function getAutoCode($conn, $jenis) {
    $prefix = ($jenis == 'Laptop') ? 'LPT' : 'INF';
    $query = mysqli_query($conn, "SELECT MAX(kode_laptop) as maxKode FROM laptop WHERE jenis_alat='$jenis'");
    $data = mysqli_fetch_array($query);
    $noUrut = (int) substr($data['maxKode'] ?? '', 4, 3);
    $noUrut++;
    return $prefix . "-" . sprintf("%03s", $noUrut);
}

$kode_lpt = getAutoCode($conn, 'Laptop');
$kode_inf = getAutoCode($conn, 'Infocus');

// --- QUERY DATA ---
$query_str = "SELECT l.*, k.nama_kategori FROM laptop l 
              LEFT JOIN kategori k ON l.id_kategori = k.id_kategori";
if ($search != "") {
    $query_str .= " WHERE l.kode_laptop LIKE '%$search%' OR k.nama_kategori LIKE '%$search%' OR l.seri LIKE '%$search%'";
}
$query_str .= " ORDER BY l.id_laptop DESC"; 
$sql = mysqli_query($conn, $query_str);

// --- QUERY RINGKASAN DATA ---
$total_all = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop"))['total'];
$total_tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE status='tersedia'"))['total'];
$total_dipinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE status='dipinjam'"))['total'];
$total_perbaikan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE status='perbaikan'"))['total'];
$total_laptop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE jenis_alat='Laptop'"))['total'];
$total_infocus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laptop WHERE jenis_alat='Infocus'"))['total'];

// Hitung total stok
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total_stok FROM laptop"))['total_stok'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Inventaris Pro - PINJAMLAPTOP</title>
    <link rel="stylesheet" href="../../assets/css/style-admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #4f46e5; 
            --success: #10b981; 
            --warning: #f59e0b; 
            --danger: #ef4444; 
            --slate: #64748b; 
            --info: #3b82f6;
            --sidebar-width: 260px;
            --sidebar-width-mobile: 0px;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        .wrapper { 
            display: flex; 
            min-height: 100vh;
            position: relative;
        }
        
        .main-content { 
            flex: 1; 
            margin-left: var(--sidebar-width); 
            padding: 20px 30px;
            transition: margin-left 0.3s ease;
            width: calc(100% - var(--sidebar-width));
        }
        
        /* Summary Cards - Responsive Grid */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .summary-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate);
        }
        
        .summary-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        
        .summary-value {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .summary-sub {
            font-size: 12px;
            color: var(--slate);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .summary-sub span { 
            display: flex; 
            align-items: center; 
            gap: 4px;
            white-space: nowrap;
        }
        
        /* Header Section */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header-title h2 {
            margin: 0;
            font-size: clamp(20px, 5vw, 28px);
        }
        
        .header-title p {
            color: var(--slate);
            font-size: 13px;
            margin: 5px 0 0;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .search-form input {
            width: 200px;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-family: inherit;
            transition: all 0.2s;
        }
        
        .search-form input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        /* Table Container - Responsive */
        .table-container {
            background: white;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            overflow-y: visible;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            -webkit-overflow-scrolling: touch;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        
        th {
            background: #fcfcfd;
            padding: 15px;
            text-align: left;
            font-size: 11px;
            color: var(--slate);
            text-transform: uppercase;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            vertical-align: middle;
        }
        
        /* Modal - Responsive */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background: rgba(0,0,0,0.6);
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            padding: 20px;
        }
        
        .modal-content {
            background: white;
            border-radius: 24px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn { 
            from { transform: translateY(-20px); opacity: 0; } 
            to { transform: translateY(0); opacity: 1; } 
        }
        
        /* Form Elements */
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            margin-top: 5px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .btn-main {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.2s;
            font-size: 14px;
        }
        
        .btn-main:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
        .btn-main:active {
            transform: translateY(0);
        }
        
        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            white-space: nowrap;
        }
        
        .tersedia { background: #dcfce7; color: #15803d; }
        .dipinjam { background: #e0e7ff; color: #4338ca; }
        .perbaikan { background: #fffbe6; color: #d4a017; }
        
        .form-group { 
            margin-bottom: 18px;
        }
        
        .form-group label { 
            font-size: 12px; 
            font-weight: 700; 
            color: var(--slate); 
            display: block; 
            margin-bottom: 5px;
        }
        
        .form-row { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 15px; 
        }
        
        .current-photo { 
            margin-top: 10px; 
            font-size: 11px; 
            color: var(--slate); 
        }
        
        .current-photo img { 
            border-radius: 8px; 
            margin-top: 5px;
            max-width: 100%;
            height: auto;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-edit {
            border: none;
            background: #fef3c7;
            color: #92400e;
            padding: 7px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.2s;
        }
        
        .btn-edit:hover {
            background: #fde68a;
            transform: scale(1.02);
        }
        
        .btn-delete {
            text-decoration: none;
            background: #fee2e2;
            color: #dc2626;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.2s;
        }
        
        .btn-delete:hover {
            background: #fecaca;
            transform: scale(1.02);
        }
        
        /* Stok badge style */
        .stok-badge {
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        
        .stok-tersedia {
            background: #dcfce7;
            color: #15803d;
        }
        
        .stok-habis {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .stok-sedikit {
            background: #fef3c7;
            color: #92400e;
        }
        
        .alert-message {
            padding: 15px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .unit-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .unit-img {
            width: 55px;
            height: 42px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        
        .unit-details {
            flex: 1;
            min-width: 100px;
        }
        
        .unit-brand {
            font-weight: 700;
            font-size: 14px;
        }
        
        .unit-seri {
            font-size: 11px;
            color: var(--slate);
        }
        
        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
            font-size: 20px;
        }
        
        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .main-content {
                margin-left: var(--sidebar-width);
                padding: 20px;
            }
            
            .summary-grid {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 70px 15px 20px 15px;
                width: 100%;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .header-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .header-actions {
                flex-direction: column;
            }
            
            .search-form input {
                width: 100%;
            }
            
            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .summary-card {
                padding: 15px;
            }
            
            .summary-value {
                font-size: 24px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .modal-content {
                max-width: 95%;
                margin: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn-edit, .btn-delete {
                text-align: center;
                width: 100%;
            }
            
            td {
                padding: 12px 10px;
            }
            
            .unit-info {
                gap: 8px;
            }
            
            .unit-img {
                width: 45px;
                height: 35px;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 70px 12px 20px 12px;
            }
            
            .summary-sub {
                font-size: 10px;
                gap: 8px;
            }
            
            .summary-sub span {
                white-space: normal;
            }
            
            th, td {
                font-size: 12px;
                padding: 10px 8px;
            }
            
            .badge-status {
                font-size: 9px;
                padding: 3px 8px;
            }
            
            .btn-edit, .btn-delete {
                padding: 6px 10px;
                font-size: 11px;
            }
            
            .modal-content {
                border-radius: 16px;
            }
            
            .modal-content h3 {
                font-size: 18px;
            }
        }
        
        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--slate);
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--slate);
        }
    </style>
</head>
<body>

<button class="mobile-menu-toggle" onclick="toggleSidebar()">☰</button>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert-message">
                <?php 
                    if($_GET['pesan'] == 'success') echo "✅ Data berhasil disimpan!";
                    if($_GET['pesan'] == 'update_success') echo "✅ Data berhasil diupdate!";
                    if($_GET['pesan'] == 'hapus_sukses') echo "🗑️ Data berhasil dihapus!";
                ?>
            </div>
        <?php endif; ?>

        <div class="header-section">
            <div class="header-title">
                <h2>Inventaris Barang</h2>
                <p>Kelola unit laptop & infocus secara otomatis.</p>
            </div>
            <div class="header-actions">
                <form action="" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="🔍 Cari Kode/Seri/Merek..." value="<?= htmlspecialchars($search) ?>">
                </form>
                <button onclick="openTambah()" class="btn-main">+ Unit Baru</button>
            </div>
        </div>

        <!-- SUMMARY CARDS - RESPONSIVE -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-header">
                    <span class="summary-title">Total Unit</span>
                    <div class="summary-icon" style="background:#eef2ff; color:var(--primary);">📦</div>
                </div>
                <div class="summary-value"><?= $total_all ?></div>
                <div class="summary-sub">
                    <span>💻 Laptop: <?= $total_laptop ?></span>
                    <span>📽️ Infocus: <?= $total_infocus ?></span>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <span class="summary-title">Status</span>
                    <div class="summary-icon" style="background:#dcfce7; color:var(--success);">🟢</div>
                </div>
                <div class="summary-value"><?= $total_tersedia ?></div>
                <div class="summary-sub">
                    <span>✅ Tersedia</span>
                    <span>📌 Dipinjam: <?= $total_dipinjam ?></span>
                    <span>🔧 Perbaikan: <?= $total_perbaikan ?></span>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <span class="summary-title">Total Stok</span>
                    <div class="summary-icon" style="background:#fef3c7; color:var(--warning);">📊</div>
                </div>
                <div class="summary-value"><?= $total_stok ?></div>
                <div class="summary-sub">
                    <span>📦 Seluruh unit</span>
                    <span>💯 Total keseluruhan</span>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <span class="summary-title">Ketersediaan</span>
                    <div class="summary-icon" style="background:#e0e7ff; color:var(--info);">📈</div>
                </div>
                <div class="summary-value"><?= round(($total_tersedia / max($total_all, 1)) * 100) ?>%</div>
                <div class="summary-sub">
                    <span>📈 Siap pakai</span>
                    <span><?= $total_tersedia ?> dari <?= $total_all ?> unit</span>
                </div>
            </div>
        </div>

        <!-- TABLE - RESPONSIVE WITH HORIZONTAL SCROLL -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Unit & Foto</th>
                        <th>Kode Unit</th>
                        <th>Jenis</th>
                        <th>Merek</th>
                        <th>Seri</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($sql) > 0): ?>
                        <?php while($l = mysqli_fetch_array($sql)): 
                            $foto_path = !empty($l['foto_laptop']) ? "../../assets/img/laptop/".$l['foto_laptop'] : "../../assets/img/laptop/default.jpg";
                            
                            // Tentukan class badge untuk stok
                            $stok_class = 'stok-habis';
                            if($l['stok'] > 5) {
                                $stok_class = 'stok-tersedia';
                            } elseif($l['stok'] > 0 && $l['stok'] <= 5) {
                                $stok_class = 'stok-sedikit';
                            }
                        ?>
                        <tr>
                            <td>
                                <div class="unit-info">
                                    <img src="<?= $foto_path ?>" class="unit-img" alt="Foto Unit">
                                    <div class="unit-details">
                                        <div class="unit-brand"><?= $l['nama_kategori'] ?></div>
                                        <div class="unit-seri"><?= $l['seri'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><b style="color:var(--primary); font-family:monospace;"><?= $l['kode_laptop'] ?></b></b></td>
                            <td><?= $l['jenis_alat'] ?></b></td>
                            <td><?= $l['nama_kategori'] ?></b></td>
                            <td><?= $l['seri'] ?></b></td>
                            <td>
                                <span class="stok-badge <?= $stok_class ?>">
                                    <?= $l['stok'] ?> Unit
                                </span>
                            </b></td>
                            <td><span class="badge-status <?= strtolower($l['status'] ?? '') ?>"><?= $l['status'] ?></span></b></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" onclick="openEdit(
                                        '<?= $l['id_laptop'] ?>',
                                        '<?= addslashes($l['kode_laptop']) ?>',
                                        '<?= $l['jenis_alat'] ?>',
                                        '<?= $l['id_kategori'] ?>',
                                        '<?= addslashes($l['seri']) ?>',
                                        '<?= $l['status'] ?>',
                                        '<?= $foto_path ?>',
                                        '<?= addslashes($l['foto_laptop']) ?>',
                                        '<?= $l['stok'] ?>'
                                    )">✏️ Edit</button>
                                    
                                    <a href="laptop_hapus.php?id=<?= $l['id_laptop'] ?>" 
                                       onclick="return confirm('Hapus unit <?= $l['kode_laptop'] ?>?')" 
                                       class="btn-delete">🗑️ Hapus</a>
                                </div>
                            </b></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty-state">
                                📭 Tidak ada data ditemukan
                            </b></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH - RESPONSIVE -->
<div id="tambahModal" class="modal">
    <div class="modal-content">
        <div style="padding:20px; background:var(--primary); color:white; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h3 style="margin:0">Tambah Unit Baru</h3>
            <span onclick="closeModal('tambahModal')" style="cursor:pointer; font-size:24px; line-height:1;">&times;</span>
        </div>
        <form action="laptop_simpan.php" method="POST" enctype="multipart/form-data" style="padding:25px">
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Alat</label>
                    <select name="jenis_alat" id="jenis_tambah" onchange="updateAutoCode(); filterMerek('tambah');" required>
                        <option value="Laptop">Laptop</option>
                        <option value="Infocus">Infocus</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kode (Otomatis)</label>
                    <input type="text" name="kode_laptop" id="kode_tambah" value="<?= $kode_lpt ?>" readonly style="background:#f1f5f9; font-weight:bold; color:var(--primary);">
                </div>
            </div>

            <div class="form-group">
                <label>Merek</label>
                <select name="id_kategori" id="kat_tambah" required>
                    <?php 
                    $kats_q = mysqli_query($conn, "SELECT * FROM kategori");
                    while($kt = mysqli_fetch_array($kats_q)) {
                        echo "<option value='{$kt['id_kategori']}' data-jenis='{$kt['jenis_kategori']}'>{$kt['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Seri / Model</label>
                <input type="text" name="seri" placeholder="Contoh: MacBook Air M2" required>
            </div>

            <div class="form-group">
                <label>Jumlah Stok Awal</label>
                <input type="number" name="stok" min="0" value="0" required placeholder="0">
            </div>

            <div class="form-group">
                <label>Status Awal</label>
                <select name="status">
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="perbaikan">Perbaikan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Unit</label>
                <input type="file" name="foto_laptop" required style="padding:8px;">
                <div class="current-photo">* Upload foto unit (max 2MB)</div>
            </div>

            <button type="submit" class="btn-main" style="width:100%">Simpan Inventaris</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT - RESPONSIVE -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div style="padding:20px; background:var(--warning); color:white; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h3 style="margin:0">Edit Data Unit</h3>
            <span onclick="closeModal('editModal')" style="cursor:pointer; font-size:24px; line-height:1;">&times;</span>
        </div>
        <form action="laptop_update.php" method="POST" enctype="multipart/form-data" style="padding:25px">
            <input type="hidden" name="id_laptop" id="edit_id">
            <input type="hidden" name="foto_lama" id="edit_foto_lama">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Alat</label>
                    <select name="jenis_alat" id="edit_jenis_alat" required>
                        <option value="Laptop">Laptop</option>
                        <option value="Infocus">Infocus</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kode Unit</label>
                    <input type="text" name="kode_laptop" id="edit_kode_laptop" readonly style="background:#f1f5f9; font-weight:bold; font-family:monospace;">
                </div>
            </div>

            <div class="form-group">
                <label>Merek</label>
                <select name="id_kategori" id="edit_id_kategori" required>
                    <?php 
                    $kats_q2 = mysqli_query($conn, "SELECT * FROM kategori");
                    while($kt = mysqli_fetch_array($kats_q2)) {
                        echo "<option value='{$kt['id_kategori']}' data-jenis='{$kt['jenis_kategori']}'>{$kt['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Seri / Model</label>
                <input type="text" name="seri" id="edit_seri" required>
            </div>

            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" id="edit_stok" min="0" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="perbaikan">Perbaikan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Saat Ini</label>
                <div id="edit_current_photo" style="margin-bottom: 10px;"></div>
                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto_laptop" style="padding:8px;">
                <div class="current-photo">* Kosongkan jika tidak ingin mengganti foto</div>
            </div>

            <button type="submit" class="btn-main" style="width:100%; background:var(--warning);">Update Data</button>
        </form>
    </div>
</div>

<script>
// Ambil variabel dari PHP ke JS
const codeLPT = "<?= $kode_lpt ?>";
const codeINF = "<?= $kode_inf ?>";

function closeModal(id) { 
    document.getElementById(id).style.display = 'none'; 
}

function openTambah() { 
    document.getElementById('tambahModal').style.display = 'flex'; 
    filterMerek('tambah');
    document.getElementById('jenis_tambah').value = 'Laptop';
    updateAutoCode();
    filterMerek('tambah');
}

function updateAutoCode() {
    const jenis = document.getElementById('jenis_tambah').value;
    document.getElementById('kode_tambah').value = (jenis === 'Laptop') ? codeLPT : codeINF;
}

function filterMerek(mode) {
    let jns = document.getElementById('jenis_tambah').value;
    let opts = document.querySelectorAll('#kat_tambah option');
    let firstVisible = null;

    opts.forEach(o => {
        if (o.getAttribute('data-jenis') === jns) {
            o.style.display = 'block';
            if(!firstVisible) firstVisible = o.value;
        } else {
            o.style.display = 'none';
        }
    });
    if(firstVisible) document.getElementById('kat_tambah').value = firstVisible;
}

function filterMerekEdit(jenis) {
    let opts = document.querySelectorAll('#edit_id_kategori option');
    let firstVisible = null;
    
    opts.forEach(o => {
        if (o.getAttribute('data-jenis') === jenis) {
            o.style.display = 'block';
            if(!firstVisible) firstVisible = o.value;
        } else {
            o.style.display = 'none';
        }
    });
    if(firstVisible) return firstVisible;
    return null;
}

function openEdit(id, kode, jenis, id_kategori, seri, status, foto_url, foto_nama, stok) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode_laptop').value = kode;
    document.getElementById('edit_seri').value = seri;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_jenis_alat').value = jenis;
    document.getElementById('edit_foto_lama').value = foto_nama;
    document.getElementById('edit_stok').value = stok;
    
    // Filter merek berdasarkan jenis alat
    filterMerekEdit(jenis);
    let opts = document.querySelectorAll('#edit_id_kategori option');
    opts.forEach(o => {
        if(o.value == id_kategori) {
            o.selected = true;
        }
    });
    
    // Tampilkan foto saat ini
    let currentPhotoHtml = '<img src="' + foto_url + '" style="width:100px; height:75px; object-fit:cover; border-radius:8px; border:1px solid #ddd; max-width:100%;">';
    currentPhotoHtml += '<div style="font-size:11px; margin-top:5px;">File: ' + (foto_nama || 'default.jpg') + '</div>';
    document.getElementById('edit_current_photo').innerHTML = currentPhotoHtml;
    
    document.getElementById('editModal').style.display = 'flex';
}

// Event listener untuk perubahan jenis alat di modal edit
document.addEventListener('DOMContentLoaded', function() {
    const editJenis = document.getElementById('edit_jenis_alat');
    if(editJenis) {
        editJenis.addEventListener('change', function() {
            let jenis = this.value;
            let opts = document.querySelectorAll('#edit_id_kategori option');
            let firstVisible = null;
            
            opts.forEach(o => {
                if (o.getAttribute('data-jenis') === jenis) {
                    o.style.display = 'block';
                    if(!firstVisible) firstVisible = o.value;
                } else {
                    o.style.display = 'none';
                }
            });
            if(firstVisible) document.getElementById('edit_id_kategori').value = firstVisible;
        });
    }
});

function toggleSidebar() {
    const sidebar = document.querySelector('.wrapper > div:first-child');
    const mainContent = document.querySelector('.main-content');
    
    if(sidebar.style.display === 'none' || sidebar.style.display === '') {
        sidebar.style.display = 'block';
        mainContent.style.marginLeft = '260px';
    } else {
        sidebar.style.display = 'none';
        mainContent.style.marginLeft = '0';
    }
}

// Close modal when clicking outside
window.onclick = (e) => { 
    if(e.target.className === 'modal') e.target.style.display = 'none'; 
}

// Handle responsive sidebar on resize
window.addEventListener('resize', function() {
    const sidebar = document.querySelector('.wrapper > div:first-child');
    const mainContent = document.querySelector('.main-content');
    
    if(window.innerWidth > 768) {
        if(sidebar) sidebar.style.display = 'block';
        mainContent.style.marginLeft = '260px';
    } else {
        if(sidebar) sidebar.style.display = 'none';
        mainContent.style.marginLeft = '0';
    }
});

// Initialize on load
window.addEventListener('load', function() {
    if(window.innerWidth <= 768) {
        const sidebar = document.querySelector('.wrapper > div:first-child');
        const mainContent = document.querySelector('.main-content');
        if(sidebar) sidebar.style.display = 'none';
        mainContent.style.marginLeft = '0';
    }
});
</script>

</body>
</html>