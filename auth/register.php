<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa - LAPTOPRENT</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #1e3a8a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .register-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 550px;
        }

        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-section h1 {
            font-size: 2rem;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .logo-section h1 span {
            color: #60a5fa;
        }

        .logo-section p {
            color: #64748b;
            font-size: 0.9rem;
        }

        h2 {
            text-align: center;
            font-size: 1.8rem;
            color: #1e3a8a;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #cbd5e1;
            z-index: -1;
        }

        .step {
            text-align: center;
            flex: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: #e2e8f0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }

        .step.active .step-number {
            background: #1e40af;
            color: white;
        }

        .step-label {
            font-size: 0.75rem;
            color: #64748b;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            background: #f8fafc;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #60a5fa;
            background: white;
        }

        .input-group input::placeholder {
            color: #94a3b8;
        }

        hr {
            border: none;
            height: 1px;
            background: #e2e8f0;
            margin: 30px 0;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .section-title {
            color: #1e40af;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: #1e40af;
            border-radius: 2px;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background: #1e3a8a;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
        }

        .login-link a {
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-home a:hover {
            color: #1e40af;
        }

        /* Grid Layout untuk Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-container {
                padding: 15px;
            }

            .login-box {
                padding: 30px 25px;
            }

            h2 {
                font-size: 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .progress-steps {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="login-box">
            <div class="logo-section">
                <h1><strong>LAPTOP<span>RENT</span></strong></h1>
                <p>Sistem Peminjaman Laptop</p>
            </div>

<?php 
if(isset($_GET['pesan'])){
    $pesan = $_GET['pesan'];
    $teks = "";
    $warna = "#fee2e2";
    $warna_teks = "#b91c1c";

    if($pesan == "username_ada") $teks = "Username sudah digunakan!";
    if($pesan == "nis_ada") $teks = "NIS sudah terdaftar!";
    if($pesan == "telp_ada") $teks = "Nomor Telepon sudah digunakan!";
    if($pesan == "email_ada") $teks = "Email sudah digunakan!";

    if($teks != ""){
        echo "
        <div style='background: $warna; color: $warna_teks; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca; font-weight: 600; text-align: center;'>
            ⚠️ Gagal: $teks
        </div>";
    }
}
?>

            <h2>Daftar Akun Siswa</h2>

            <div class="progress-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Akun</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Data Diri</div>
                </div>
                <div class="step active">
                    <div class="step-number">3</div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>

            <form action="register_aksi.php" method="POST">
                <div class="form-section">
                    <div class="section-title">🔐 Informasi Akun</div>
                    <div class="form-grid">
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Pilih username unik" required>
                        </div>
                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="form-section">
                    <div class="section-title">👤 Data Pribadi</div>
                    <div class="form-grid">
                        <div class="input-group">
                            <label>NIS</label>
                            <input type="number" name="nis" placeholder="Nomor Induk Siswa" required>
                        </div>
                        <div class="input-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_siswa" placeholder="Nama sesuai KTP" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="input-group">
                            <label>No. Telepon</label>
                            <input type="text" name="no_telp" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="input-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="contoh@mail.com" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Kelas & Jurusan</label>
                        <select name="id_kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php
                            $sql_kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                            while($k = mysqli_fetch_assoc($sql_kelas)){
                                echo "<option value='".$k['id_kelas']."'>".$k['nama_kelas']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <button type="submit" name="register">Daftar Sekarang 🚀</button>
            </form>

            <p class="login-link">Sudah punya akun? <a href="../auth/login.php">Login Sekarang</a></p>

            <div class="back-home">
                <a href="../index.php">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html