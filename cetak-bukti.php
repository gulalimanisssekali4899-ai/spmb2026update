<?php
include 'config.php';

// Ambil ID pendaftaran dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE no_pendaftaran = '$id'");
$d = mysqli_fetch_assoc($query);

if (!$d) {
    die("Data pendaftaran tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu PPDB - <?= $d['nama']; ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .kartu-container { 
            width: 800px; 
            margin: 20px auto; 
            padding: 30px; 
            border: 2px solid #333;
            position: relative;
        }
        .header { 
            display: flex; 
            align-items: center; 
            border-bottom: 4px double #333; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .logo { width: 80px; height: 80px; margin-right: 20px; }
        .judul-instansi h2 { margin: 0; font-size: 22px; text-transform: uppercase; }
        .judul-instansi p { margin: 5px 0 0; font-size: 12px; color: #666; }
        
        .isi-kartu { margin-top: 20px; }
        .nomor-reg { 
            background: #f4f4f4; 
            padding: 10px; 
            text-align: center; 
            font-size: 18px; 
            font-weight: bold; 
            border: 1px dashed #333;
            margin-bottom: 25px;
        }
        
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 8px 0; vertical-align: top; }
        .label { width: 30%; font-weight: bold; }
        
        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        .qr-code { width: 100px; height: 100px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #ccc; }
        .ttd { text-align: center; }
        
        @media print {
            .btn-cetak { display: none; }
            body { padding: 0; margin: 0; }
            .kartu-container { border: 1px solid #eee; }
        }
    </style>
</head>
<body>

    <div style="text-align:center; margin-top: 20px;" class="btn-cetak">
        <button onclick="window.print()" style="padding: 10px 20px; cursor:pointer; background: #2563eb; color: white; border:none; border-radius:5px; font-weight:bold;">
            KLIK UNTUK CETAK SEKARANG
        </button>
        <p style="font-size: 12px; color: #666;">(Gunakan Browser Chrome/Edge, lalu simpan sebagai PDF)</p>
    </div>

    <div class="kartu-container">
        <div class="header">
            <img src="assets/img/logoSMK.png" class="logo" alt="Logo">
            <div class="judul-instansi">
                <h2>SMK TADIKA PERTIWI</h2>
                <p>Jl. H. Jaeran No. 1, Cinere-Depok, Jawa Barat | Telp: (021) 753-1622</p>
                <p>Website: www.smktadikapertiwi.sch.id | Email: ppdb@sekolah.sch.id</p>
            </div>
        </div>

        <h3 style="text-align: center; text-decoration: underline;">KARTU BUKTI PENDAFTARAN ONLINE</h3>

        <div class="nomor-reg">
            NO. PENDAFTARAN: <?= $d['no_pendaftaran']; ?>
        </div>

        <div class="isi-kartu">
            <table>
                <tr><td class="label">Nama Lengkap</td><td>: <?= $d['nama']; ?></td></tr>
                <tr><td class="label">NISN</td><td>: <?= $d['nisn']; ?></td></tr>
                <tr><td class="label">Tempat, Tgl Lahir</td><td>: <?= $d['tempat_lahir']; ?>, <?= date('d F Y', strtotime($d['tgl_lahir'])); ?></td></tr>
                <tr><td class="label">Jenis Kelamin</td><td>: <?= ($d['jk'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?></td></tr>
                <tr><td class="label">Sekolah Asal</td><td>: <?= $d['sekolah_asal']; ?></td></tr>
                <tr><td class="label">Tanggal Daftar</td><td>: <?= date('d/m/Y H:i', strtotime($d['tgl_daftar'])); ?></td></tr>
                <tr><td class="label">Alamat</td><td>: <?= $d['alamat']; ?></td></tr>
            </table>
        </div>

        <div class="footer">
    <div class="qr-box" style="text-align: center;">
    <?php
        // Ambil nomor pendaftaran
        $no_reg = trim($d['no_pendaftaran']);
        
        // Buat link verifikasi
        $data_qr = "http://localhost/ppdb/detail-siswa.php?id=" . $no_reg;
        
        // Gunakan API Alternatif (goqr.me) - Sangat Stabil
        $api_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $data_qr;
    ?>
    
    <img src="<?= $api_url; ?>" 
         alt="QR Code" 
         style="border: 1px solid #000; width: 130px; height: 130px;"
         onerror="this.onerror=null; this.src='https://via.placeholder.com/150?text=Koneksi+Internet+Diperlukan';">
    
    <p style="font-size: 10px; margin-top: 5px; font-weight: bold;">SCAN VERIFIKASI</p>
</div>

    <div class="ttd">
        <p>Depok, <?= date('d F Y'); ?></p>
        <p>Panitia PPDB,</p>
        <br><br><br>
        <p><strong>( ____________________ )</strong></p>
    </div>
</div>
        
        <div style="margin-top: 20px; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 5px;">
            *Simpan kartu ini sebagai syarat verifikasi berkas di sekolah.
        </div>
    </div>

</body>
</html>