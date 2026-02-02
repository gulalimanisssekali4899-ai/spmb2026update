<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status Pendaftaran - PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="bg-white shadow-sm py-4 border-b">
        <div class="container mx-auto px-6 flex items-center">
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
        
    </div>
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Cek Status Kelulusan</h1>
            <p class="text-gray-600 mt-2">Masukkan nomor pendaftaran Anda untuk melihat hasil seleksi.</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <form action="" method="GET" class="flex flex-col md:flex-row gap-4 mb-8">
                <input type="text" name="no_daftar" placeholder="Contoh: REG-2026-001" required
                    class="flex-1 px-5 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition">
                    <i class="fas fa-search mr-2"></i> Cari Data
                </button>
            </form>

            <?php
            if (isset($_GET['no_daftar'])) {
                $no_daftar = mysqli_real_escape_string($conn, $_GET['no_daftar']);
                $query = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE no_pendaftaran = '$no_daftar'");
                $data = mysqli_fetch_assoc($query);

                if ($data) {
                    $status = $data['status_seleksi'];
                    $color = "yellow";
                    $icon = "clock";
                    $pesan = "Pendaftaran Anda sedang dalam proses peninjauan oleh panitia.";

                    if($status == 'Lulus') {
                        $color = "green"; $icon = "check-circle";
                        $pesan = "Selamat! Anda dinyatakan LULUS seleksi. Silakan lakukan daftar ulang.";
                    } elseif($status == 'Tidak Lulus') {
                        $color = "red"; $icon = "times-circle";
                        $pesan = "Mohon maaf, Anda dinyatakan TIDAK LULUS seleksi tahun ini.";
                    }
                    ?>
                    <div class="border-2 border-<?= $color ?>-100 bg-<?= $color ?>-50 p-6 rounded-2xl text-center">
    <i class="fas fa-<?= $icon ?> text-<?= $color ?>-500 text-5xl mb-4"></i>
    <h2 class="text-2xl font-bold text-gray-800"><?= $data['nama'] ?></h2>
    <p class="text-gray-600 mb-4">Nomor: <?= $data['no_pendaftaran'] ?></p>
    
    <div class="inline-block px-6 py-2 rounded-full bg-<?= $color ?>-500 text-white font-bold text-lg mb-4">
        Status: <?= $status ?>
    </div>
    
    <p class="text-gray-700 leading-relaxed mb-8"><?= $pesan ?></p>

    <div class="flex flex-col sm:flex-row justify-center gap-4 border-t border-<?= $color ?>-200 pt-6">
        <a href="cetak-bukti.php?id=<?= $data['no_pendaftaran']; ?>" target="_blank" 
           class="bg-slate-800 hover:bg-black text-white px-6 py-3 rounded-xl font-bold transition flex items-center justify-center gap-2 shadow-lg">
            <i class="fas fa-print"></i> Cetak Kartu Pendaftaran
        </a>
        
        <a href="edit-data.php" class="bg-white text-slate-700 border border-slate-300 px-6 py-3 rounded-xl font-bold hover:bg-slate-50 transition flex items-center justify-center gap-2">
            <i class="fas fa-edit"></i> Perbaiki Data
        </a>
    </div>
</div>
                <?php } else { ?>
                    <div class="text-center p-6 bg-red-50 text-red-600 rounded-xl border border-red-100">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Nomor pendaftaran tidak ditemukan.
                    </div>
                <?php }
            } ?>
        </div>
    </div>
</body>
</html>