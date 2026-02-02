<?php
session_start();

// Cek apakah admin sudah login atau belum
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit();
}
include 'config.php';
// Ambil data calon_siswa
$query = mysqli_query($conn, "SELECT * FROM calon_siswa ORDER BY no_pendaftaran DESC");

// Ambil data statistik tambahan
$total_pendaftar = mysqli_num_rows($query);

$sql_lulus = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE status_seleksi='Lulus'");
$total_lulus = mysqli_num_rows($sql_lulus);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMK TADIKA PERTIWI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
    /* Sembunyikan Sidebar, Header Admin, dan Tombol Tindakan saat diprint */
    aside, .btn-print, .btn-add, .flex.justify-center.gap-2, header div:last-child {
        display: none !important;
    }
    
    /* Atur margin halaman */
    .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    
    body {
        background-color: white !important;
    }

    .card-custom {
        box-shadow: none !important;
        border: 1px solid #e2e8f0 !important;
    }
}
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex">

    <aside class="w-72 bg-slate-900 text-slate-300 hidden md:flex flex-col sticky top-0 h-screen shadow-xl">
        <div class="p-8">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-lg">
                    <i class="fas fa-user-shield text-white text-xl"></i>
                </div>
                <h1 class="text-white font-bold text-xl tracking-tight">Admin Portal</h1>
            </div>
        </div>
        
        <nav class="mt-4 flex-1 px-4 space-y-2">
    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-2">Menu Utama</p>
    
    <a href="admin-dashboard.php" class="flex items-center gap-4 py-3 px-4 <?= !isset($_GET['page']) ? 'bg-blue-600/10 text-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' ?> rounded-xl transition">
        <i class="fas fa-home w-5"></i> Beranda
    </a>

   

    <button onclick="window.print()" class="w-full flex items-center gap-4 py-3 px-4 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl font-medium transition group">
        <i class="fas fa-file-pdf w-5 group-hover:text-red-500"></i> Cetak Laporan (PDF)
    </button>
    
    <a href="logout.php" class="flex items-center gap-4 py-3 px-4 hover:bg-red-500/10 hover:text-red-500 rounded-xl font-medium transition mt-10">
        <i class="fas fa-sign-out-alt w-5"></i> Keluar Sistem
    </a>
</nav>
        
        <div class="p-6 text-center border-t border-slate-800">
            <p class="text-[10px] text-slate-500">© 2026 SMK Tadika Pertiwi</p>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10">
        
        <?php 
    // 1. Ambil parameter 'page' dari URL (contoh: admin-dashboard.php?page=pendaftar)
    $page = isset($_GET['page']) ? $_GET['page'] : 'beranda';

    // 2. Logika Pemilihan Konten
    if ($page == 'pendaftar') {
        // Jika ?page=pendaftar, maka tampilkan file tabel
        include "tabel-pendaftar.php"; 
    } else {
        // Jika tidak ada parameter (Default), tampilkan ringkasan/statistik
        include "konten-ringkasan.php"; 
    }
    ?>
        
    </main>

</body>
</html>