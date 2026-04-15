<?php
$id_akun = $_SESSION['id_akun'];
$foto = "../../assets/img/default-avatar.png"; // Default jika belum ada foto

// 1. Cek apakah kolom foto_profil sudah kamu tambah lewat ALTER TABLE tadi
$cek_kolom = mysqli_query($conn, "SHOW COLUMNS FROM peminjam LIKE 'foto_profil'");

if(mysqli_num_rows($cek_kolom) > 0) {
    // 2. Ambil foto berdasarkan id_akun (bukan username)
    $query_user = mysqli_query($conn, "SELECT foto_profil FROM peminjam WHERE id_akun = '$id_akun'");
    
    if($query_user && mysqli_num_rows($query_user) > 0) {
        $u = mysqli_fetch_assoc($query_user);
        if(!empty($u['foto_profil'])) {
            $foto = "../../assets/img/profile/" . $u['foto_profil'];
        }
    }
}
?>

<nav style="background: white; padding: 10px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); font-family: 'Segoe UI', sans-serif;">
    <div style="font-size: 1.5rem; font-weight: bold; color: #1e3a8a;">
        PINJAM<span style="color: #60a5fa;">LAPTOP</span>
    </div>
    
    <div style="display: flex; align-items: center; gap: 25px;">
        <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.95rem;">Katalog</a>
        <a href="riwayat.php" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.95rem;">Riwayat</a>
        <a href="pinjaman_saya.php" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.95rem;">Pinjaman Saya</a>
        
        <div style="height: 30px; width: 1px; background: #e2e8f0;"></div>
        
        <a href="profile.php" style="display: flex; align-items: center; gap: 12px; text-decoration: none; padding: 5px 10px; border-radius: 50px;">
            <div style="text-align: right; line-height: 1.2;">
                <small style="display: block; font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Peminjam</small>
                <strong style="color: #1e293b; font-size: 0.95rem;"><?php echo $_SESSION['username']; ?></strong>
            </div>
            <img src="<?php echo $foto; ?>" onerror="this.src='../../assets/img/default-avatar.png'" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #60a5fa;">
        </a>
    </div>
</nav>