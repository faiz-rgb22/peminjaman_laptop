<?php
// 1. Nyalakan pelacak error supaya ketahuan salahnya di mana
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../includes/navbar.php';

// 2. Pastikan user sudah login
if (!isset($_SESSION['id_akun'])) {
    header("location:../../auth/login.php");
    exit();
}

$id_akun = $_SESSION['id_akun'];

// 3. Ambil data (Gunakan JOIN jika perlu, tapi untuk edit cukup dari tabel peminjam & akun)
$query = mysqli_query($conn, "SELECT peminjam.*, akun.username 
                              FROM peminjam 
                              JOIN akun ON peminjam.id_akun = akun.id_akun 
                              WHERE peminjam.id_akun = '$id_akun'");

if (!$query || mysqli_num_rows($query) == 0) {
    die("Data profil tidak ditemukan di database. ID Akun: " . $id_akun);
}

$d = mysqli_fetch_assoc($query);
?>

<div class="container" style="max-width: 600px; margin: 40px auto; padding: 0 20px;">
    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
        <h2 style="color: #1e3a8a; margin-bottom: 5px;">Ubah Data Profil</h2>
        <p style="color: #64748b; margin-bottom: 25px; font-size: 0.9rem;">Perbarui informasi akun Anda di bawah ini.</p>
        
        <form action="profile_aksi.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 20px; text-align: center;">
                <?php 
                $foto_path = "../../assets/img/profile/" . $d['foto_profil'];
                $foto_tampil = (!empty($d['foto_profil']) && file_exists($foto_path)) ? $foto_path : "../../assets/img/default-avatar.png";
                ?>
                <img src="<?php echo $foto_tampil; ?>" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 3px solid #e2e8f0;">
                <input type="file" name="foto" style="width: 100%; font-size: 0.8rem;">
                <small style="color: #94a3b8;">*Format: JPG/PNG, Max 2MB</small>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #475569;">Nama Lengkap</label>
                <input type="text" name="nama_siswa" value="<?php echo $d['nama_siswa']; ?>" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #475569;">No. Telepon</label>
                <input type="text" name="no_telp" value="<?php echo $d['no_telp']; ?>" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #475569;">Email</label>
                <input type="email" name="email" value="<?php echo $d['email']; ?>" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" name="update" style="flex: 2; padding: 14px; background: #1e40af; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer;">Simpan Perubahan</button>
                <a href="profile.php" style="flex: 1; padding: 14px; background: #f1f5f9; color: #64748b; text-align: center; text-decoration: none; border-radius: 10px; font-weight: 700;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>