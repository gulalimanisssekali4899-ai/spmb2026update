<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE no_pendaftaran = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - <?= $data['nama'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="p-6 lg:p-12">

    <div class="max-w-4xl mx-auto">
        <a href="admin-dashboard.php" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-semibold mb-8 transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-slate-200 shadow-sm mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8">
                <?php 
                    $statusColor = "bg-orange-100 text-orange-600";
                    if($data['status_seleksi'] == 'Lulus') $statusColor = "bg-green-100 text-green-600";
                    if($data['status_seleksi'] == 'Tidak Lulus') $statusColor = "bg-red-100 text-red-600";
                ?>
                <span class="px-6 py-2 rounded-full text-xs font-extrabold uppercase tracking-widest <?= $statusColor ?>">
                    <?= $data['status_seleksi'] ?>
                </span>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="w-32 h-32 md:w-40 md:h-40 bg-slate-100 rounded-[2rem] flex items-center justify-center border-4 border-white shadow-lg">
                    <i class="fa-solid fa-user text-slate-300 text-5xl"></i>
                </div>
                
                <div class="text-center md:text-left">
                    <p class="text-blue-600 font-bold text-sm uppercase tracking-[0.2em] mb-2">Calon Siswa Baru</p>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-2"><?= $data['nama'] ?></h1>
                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <span class="text-slate-500 font-medium"><i class="fa-solid fa-fingerprint mr-2 text-blue-500"></i> NISN: <?= $data['nisn'] ?></span>
                        <span class="text-slate-500 font-medium"><i class="fa-solid fa-calendar-day mr-2 text-blue-500"></i> Daftar: <?= date('d M Y', strtotime($data['tgl_daftar'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white rounded-[2rem] p-8 border border-slate-200 shadow-sm">
                <h3 class="text-lg font-extrabold text-slate-900 mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center text-sm">
                        <i class="fa-solid fa-address-card"></i>
                    </span>
                    Data Pribadi
                </h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">Jenis Kelamin</span>
                        <span class="text-slate-700 font-bold"><?= $data['jk'] ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">Tempat, Tgl Lahir</span>
                        <span class="text-slate-700 font-bold"><?= $data['tempat_lahir'] ?>, <?= $data['tgl_lahir'] ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">Agama</span>
                        <span class="text-slate-700 font-bold"><?= $data['agama'] ?></span>
                    </div>
                    <div class="pt-2">
                        <span class="text-slate-400 font-medium block mb-2">Alamat Lengkap</span>
                        <p class="text-slate-700 font-bold leading-relaxed italic"><?= $data['alamat'] ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200 shadow-sm">
                <h3 class="text-lg font-extrabold text-slate-900 mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center text-sm">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </span>
                    Akademik & Kontak
                </h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">Sekolah Asal</span>
                        <span class="text-slate-700 font-bold"><?= $data['sekolah_asal'] ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">No. Telepon</span>
                        <span class="text-blue-600 font-bold underline"><?= $data['telp'] ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-3">
                        <span class="text-slate-400 font-medium">Jurusan Pilihan</span>
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-lg text-[10px] font-bold"><?= $data['jurusan'] ?></span>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="update-status.php?id=<?= $data['id_pendaftar'] ?>&status=Lulus" 
                       class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-2xl text-center transition-all shadow-lg shadow-green-100">
                        Luluskan
                    </a>
                    <a href="cetak-bukti.php?id=<?= $data['no_pendaftaran'] ?>" 
                       class="w-14 h-14 bg-slate-900 text-white rounded-2xl flex items-center justify-center hover:bg-slate-800 transition-all">
                        <i class="fa-solid fa-print"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>