<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

// Statistik
$total_kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM kategori"))['jml'];
$total_laptop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM kategori WHERE jenis_kategori='Laptop'"))['jml'];
$total_infocus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM kategori WHERE jenis_kategori='Infocus'"))['jml'];

// Data kategori dengan total unit
$query = mysqli_query($conn, "SELECT k.*, 
        (SELECT COUNT(*) FROM laptop l WHERE l.id_kategori = k.id_kategori) as total_unit 
        FROM kategori k ORDER BY k.jenis_kategori ASC, k.nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Merek - LAPTOPRENT</title>
    <link rel="stylesheet" href="../../assets/css/style-admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --bg: #f8fafc;
            --dark: #0f172a;
            --slate: #64748b;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .page-header h2 {
            color: var(--dark);
            margin-bottom: 5px;
            font-size: 28px;
        }

        .page-header p {
            color: var(--slate);
            margin-bottom: 30px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
        }

        .stat-card small {
            color: var(--slate);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card h2 {
            margin: 8px 0 0;
            color: var(--dark);
            font-size: 32px;
        }

        /* Grid Layout */
        .grid-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
            height: fit-content;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        .card h3 {
            margin: 0 0 24px 0;
            font-size: 18px;
            color: var(--dark);
        }

        /* Form Elements */
        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--slate);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        select,
        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 18px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }

        select:focus,
        input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-simpan {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-simpan:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-simpan:active {
            transform: translateY(0);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            text-align: left;
            padding: 16px;
            color: var(--slate);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #edf2f7;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: var(--dark);
        }

        /* Badges */
        .badge-jenis {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .laptop {
            background: #eef2ff;
            color: #4338ca;
        }

        .infocus {
            background: #fff7ed;
            color: #9a3412;
        }

        /* Action Buttons */
        .btn-action {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-right: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .edit {
            color: #f59e0b;
            border: none;
            background: none;
            padding: 0;
            font-family: inherit;
        }

        .edit:hover {
            color: #d97706;
            text-decoration: underline;
        }

        .del {
            color: #ef4444;
        }

        .del:hover {
            color: #dc2626;
            text-decoration: underline;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            padding: 32px;
            border-radius: 20px;
            width: 420px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: var(--slate);
            border: none;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .grid-container {
                grid-template-columns: 1fr;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <span style="color: #64748b;">Panel Utama <b>Administrator</b></span>
            <span>Halo, <strong style="color: #0f172a;"><?php echo $_SESSION['username']; ?></strong> 👋</span>
        </div>

        <div class="page-header">
            <h2>Manajemen Kategori Merek</h2>
            <p>Kelola merek dan pantau jumlah unit alat yang terdaftar</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <small>Total Kategori</small>
                <h2><?= $total_kategori ?></h2>
            </div>
            <div class="stat-card">
                <small>Merek Laptop</small>
                <h2><?= $total_laptop ?></h2>
            </div>
            <div class="stat-card">
                <small>Merek Infocus</small>
                <h2><?= $total_infocus ?></h2>
            </div>
        </div>

        <div class="grid-container">
            <!-- Form Tambah -->
            <div class="card">
                <h3>Tambah Merek Baru</h3>
                <form action="kategori_simpan.php" method="POST">
                    <label>Jenis Alat</label>
                    <select name="jenis_kategori" required>
                        <option value="Laptop">Laptop</option>
                        <option value="Infocus">Infocus</option>
                    </select>
                    
                    <label>Nama Merek</label>
                    <input type="text" name="nama_kategori" placeholder="Contoh: Asus / Epson" required>
                    
                    <button type="submit" class="btn-simpan">Tambahkan Merek</button>
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="card">
                <h3>Daftar Merek Terdaftar</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis</th>
                            <th>Nama Merek</th>
                            <th style="text-align: center;">Total Unit</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($k = mysqli_fetch_array($query)): 
                        ?>
                        <tr>
                            <td style="color: var(--slate); font-weight: 600;"><?= $no++; ?></td>
                            <td>
                                <span class="badge-jenis <?= strtolower($k['jenis_kategori']) ?>">
                                    <?= $k['jenis_kategori']; ?>
                                </span>
                            </td>
                            <td><strong><?= $k['nama_kategori']; ?></strong></td>
                            <td style="text-align: center;">
                                <span style="font-weight: 700; color: var(--primary);"><?= $k['total_unit']; ?></span>
                                <small style="color: var(--slate);"> Unit</small>
                            </td>
                            <td style="text-align: center;">
                                <button onclick="openEdit('<?= $k['id_kategori'] ?>', '<?= $k['nama_kategori'] ?>', '<?= $k['jenis_kategori'] ?>')" 
                                        class="btn-action edit">Edit</button>
                                
                                <a href="kategori_hapus.php?id=<?= $k['id_kategori']; ?>" 
                                   class="btn-action del" 
                                   onclick="return confirm('Hapus merek ini? Unit terkait mungkin akan bermasalah.')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Edit Merek</h3>
        <form action="kategori_update.php" method="POST">
            <input type="hidden" name="id_kategori" id="edit_id">
            
            <label>Jenis Alat</label>
            <select name="jenis_kategori" id="edit_jenis" required>
                <option value="Laptop">Laptop</option>
                <option value="Infocus">Infocus</option>
            </select>

            <label>Nama Merek</label>
            <input type="text" name="nama_kategori" id="edit_nama" required>

            <div class="btn-group">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                <button type="button" onclick="closeEdit()" class="btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEdit(id, nama, jenis) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_jenis').value = jenis;
        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEdit() {
        document.getElementById('editModal').style.display = 'none';
    }

    window.onclick = function(event) {
        let modal = document.getElementById('editModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>

</body>
</html>