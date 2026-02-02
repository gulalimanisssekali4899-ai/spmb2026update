<?php
// Cek koneksi jika file ini diakses langsung
if (!isset($conn)) { include 'config.php'; }

// Ambil data untuk statistik
$q_total = mysqli_query($conn, "SELECT * FROM calon_siswa");
$total = mysqli_num_rows($q_total);

$q_lulus = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE status_seleksi='Lulus'");
$lulus = mysqli_num_rows($q_lulus);

$q_proses = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE status_seleksi='Proses'");
$proses = mysqli_num_rows($q_proses);
?>

<div class="mb-10">
    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Pendaftaran</h2>
    <p class="text-slate-500 font-medium">Selamat datang kembali! Berikut adalah ikhtisar data pendaftaran hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-5">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Total Pendaftar</p>
            <h3 class="text-3xl font-black text-slate-800"><?php echo $total; ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-5">
        <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
            <i class="fas fa-user-check"></i>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Siswa Lulus</p>
            <h3 class="text-3xl font-black text-slate-800"><?php echo $lulus; ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-5">
        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
            <i class="fas fa-clock"></i>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Dalam Proses</p>
            <h3 class="text-3xl font-black text-slate-800"><?php echo $proses; ?></h3>
        </div>
    </div>
</div>

<div class="bg-gradient-to-r from-slate-900 to-slate-800 p-8 rounded-[2rem] text-white shadow-xl relative overflow-hidden">
    <div class="relative z-10">
        <h4 class="text-xl font-bold mb-2">Butuh Bantuan Mengelola Data?</h4>
        <p class="text-slate-400 text-sm mb-6 max-w-md">Anda dapat mengekspor seluruh data pendaftar ke format Excel atau mencetak laporan langsung melalui menu di samping.</p>
        <a href="admin-dashboard.php?page=pendaftar" class="inline-block bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-xl font-bold text-xs transition-all uppercase tracking-wider">
            Lihat Tabel Lengkap
        </a>
    </div>
    <i class="fas fa-chart-line absolute -right-10 -bottom-10 text-[12rem] text-white/5 rotate-12"></i>
</div>