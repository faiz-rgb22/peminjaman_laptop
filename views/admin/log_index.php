<?php
session_start();
include '../../config/koneksi.php';
// Sesuaikan path include di bawah ini jika error
include '../../config/fungsi_log.php'; 

if($_SESSION['role'] != 'admin'){
    header("location:../../index.php?pesan=denied");
    exit();
}

$sql = mysqli_query($conn, "SELECT * FROM log_aktivitas ORDER BY id_log DESC LIMIT 50");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas - PINJAM LAPTOP</title>
    <link rel="stylesheet" href="../../assets/css/style-admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="30"> <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; margin: 0; color: #1e293b; }
        .wrapper { display: flex; min-height: 100vh; }
        .main-content { flex: 1; margin-left: 260px; padding: 30px; }
        
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        .log-container { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); overflow: hidden; border: 1px solid #e2e8f0; }
        
        /* Baris Log */
        .log-row { display: flex; padding: 20px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s; }
        .log-row:hover { background: #f8fafc; }
        .log-row:last-child { border-bottom: none; }
        
        /* Icon Lingkaran */
        .log-icon { width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-right: 20px; flex-shrink: 0; }
        .bg-blue { background: #e0f2fe; }
        .bg-red { background: #fee2e2; }
        .bg-green { background: #dcfce7; }
        
        /* Teks Detail */
        .log-info { flex-grow: 1; }
        .log-user { font-weight: 700; color: #0f172a; margin: 0; font-size: 14px; }
        .log-desc { color: #64748b; font-size: 13px; margin: 4px 0; line-height: 1.4; }
        .log-meta { font-size: 11px; color: #94a3b8; display: flex; gap: 10px; }
        
        .log-time { text-align: right; min-width: 150px; }
        .time-text { font-size: 12px; font-weight: 600; color: #64748b; display: block; }
        .date-text { font-size: 11px; color: #94a3b8; }

        .btn-export { background: #1e293b; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 8px; }
        .btn-export:hover { background: #334155; }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <div class="main-content">
        <div class="header-box">
            <div>
                <h2 style="margin: 0;">Log Aktivitas Sistem</h2>
                <p style="color: #64748b; font-size: 14px; margin-top: 5px;">Memantau setiap aksi user dan admin secara real-time.</p>
            </div>
            <a href="export_log.php" class="btn-export">
                <span>📥</span> Export ke Excel
            </a>
        </div>

        <div class="log-container">
            <?php if(mysqli_num_rows($sql) > 0): ?>
                <?php while($l = mysqli_fetch_array($sql)): 
                    // Logika Icon dan Warna berdasarkan Aksi
                    $icon = "📝"; $bg = "bg-blue";
                    if(strpos($l['aksi'], 'Gagal') !== false) { $icon = "⚠️"; $bg = "bg-red"; }
                    if(strpos($l['aksi'], 'Tambah') !== false) { $icon = "➕"; $bg = "bg-green"; }
                    if(strpos($l['aksi'], 'Login') !== false && strpos($l['aksi'], 'Gagal') === false) { $icon = "🔑"; $bg = "bg-blue"; }
                    if(strpos($l['aksi'], 'Hapus') !== false) { $icon = "🗑️"; $bg = "bg-red"; }
                ?>
                <div class="log-row">
                    <div class="log-icon <?= $bg ?>"><?= $icon ?></div>
                    <div class="log-info">
                        <p class="log-user"><?= strtoupper($l['username']) ?> &bull; <span style="color:#6366f1; font-weight:500;"><?= $l['aksi'] ?></span></p>
                        <p class="log-desc"><?= $l['keterangan'] ?></p>
                        <div class="log-meta">
                            <span>📍 IP: <?= $l['ip_address'] ?></span>
                            <span>💻 <?= substr($l['perangkat'], 0, 40) ?>...</span>
                        </div>
                    </div>
                    <div class="log-time">
                        <span class="time-text"><?= date('H:i:s', strtotime($l['waktu'])) ?></span>
                        <span class="date-text"><?= date('d M Y', strtotime($l['waktu'])) ?></span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="padding: 50px; text-align: center; color: #94a3b8;">
                    Belum ada rekaman aktivitas.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>