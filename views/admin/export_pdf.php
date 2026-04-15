<?php
// 1. Sertakan koneksi database
include '../../config/koneksi.php';

// 2. Load library Dompdf (Pastikan jalur/path ke folder dompdf benar)
// Jika kamu belum punya, download dompdf dan letakkan di folder 'lib'
require_once '../../lib/dompdf/autoload.inc.php'; 
use Dompdf\Dompdf;
use Dompdf\Options;

// 3. Inisialisasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); // Penting jika ada gambar/CSS eksternal
$dompdf = new Dompdf($options);

date_default_timezone_set('Asia/Jakarta');

// 4. Mulai menangkap output HTML
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f2f2f2; padding: 10px; }
        td { padding: 8px; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT SEKOLAH</h2>
        <h2>SMK NEGERI 1 CISARUA</h2>
        <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Siswa</th>
                <th>Alat</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($conn, "SELECT p.*, s.nama_siswa, l.seri, k.nama_kategori 
                                        FROM peminjaman p
                                        LEFT JOIN peminjam s ON p.id_peminjam = s.id_peminjam
                                        LEFT JOIN laptop l ON p.id_laptop = l.id_laptop
                                        LEFT JOIN kategori k ON l.id_kategori = k.id_kategori");
            while($d = mysqli_fetch_array($sql)){
                echo "<tr>
                        <td align='center'>".$no++."</td>
                        <td>".$d['nama_siswa']."</td>
                        <td>".$d['nama_kategori']." ".$d['seri']."</td>
                        <td>".date('d/m/Y', strtotime($d['tgl_pinjam']))."</td>
                        <td>".$d['status_peminjaman']."</td>
                        <td>Rp ".number_format($d['denda'])."</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
    <div class="footer">
        <p>Petugas Logistik: <?php echo $_SESSION['username'] ?? 'Admin'; ?></p>
    </div>
</body>
</html>

<?php
// 5. Ambil data HTML dari buffer
$html = ob_get_clean();

// 6. Masukkan HTML ke Dompdf
$dompdf->loadHtml($html);

// 7. Atur ukuran kertas (A4, Portrait)
$dompdf->setPaper('A4', 'portrait');

// 8. Render HTML ke PDF
$dompdf->render();

// 9. Stream/Download PDF (Attachment: 1 berarti langsung download)
$dompdf->stream("Laporan_Peminjaman_".date('Ymd').".pdf", array("Attachment" => 1));
?>