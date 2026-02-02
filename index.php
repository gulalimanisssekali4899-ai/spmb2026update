<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - Selamat Datang Calon Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
    html {
        scroll-behavior: smooth;
    }

    html {
        scroll-behavior: smooth;
    }
</style>
</head>
<body class="bg-gray-50 font-sans leading-normal tracking-normal">

<nav class="bg-white shadow-sm border-b border-gray-100 fixed w-full z-[100] top-0 left-0">
    <div class="container mx-auto px-4 md:px-6">
        <div class="flex justify-between items-center h-16 md:h-20">
            
            <div class="flex items-center gap-3">
    <img src="assets/img/logoSMK.png" alt="Logo" class="w-12 h-12 object-contain">
    
    <div class="flex flex-col">
    <span class="text-xl md:text-base font-bold text-slate-900 tracking-tight leading-none antialiased">
        SMK TADIKA PERTIWI
    </span>
    
    <span class="text-[11px] md:text-[11px] font-semibold text-blue-600 uppercase tracking-[0.15em] mt-0.5 opacity-90">
        SPMB Online 2026/2027
    </span>
</div>
</div>

            <button onclick="toggleMobileMenu()" class="md:hidden w-10 h-10 flex items-center justify-center text-slate-600">
                <i id="navIcon" class="fas fa-bars text-xl"></i>
            </button>

            <div class="hidden md:flex items-center space-x-5">
                <a href="index.php" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-home mr-1.5 text-xs text-slate-400"></i> Beranda
                </a>
                <a href="#layanan-mandiri" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-concierge-bell mr-1.5 text-xs text-slate-400"></i> Layanan
                </a>
                <a href="cek-status.php" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-search mr-1.5 text-xs text-slate-400"></i> Cek Status
                </a>
                <a href="edit-data.php" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-edit mr-1.5 text-xs text-slate-400"></i> Edit Data
                </a>
                <a href="#alur" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-project-diagram mr-1.5 text-xs text-slate-400"></i> Alur
                </a>
                <a href="#faq" class="text-slate-600 hover:text-blue-600 text-sm font-semibold flex items-center transition">
                    <i class="fas fa-question-circle mr-1.5 text-xs text-slate-400"></i> FAQ
                </a>
                
                <button onclick="toggleLoginModal()" class="flex items-center bg-slate-50 text-slate-700 px-3 py-1.5 rounded-lg hover:bg-slate-200 transition border border-slate-200 shadow-sm">
                    <i class="fas fa-lock text-blue-600 text-xs mr-2"></i>
                    <span class="text-xs font-bold uppercase tracking-tight">Admin</span>
                </button>

                <a href="#kontak" title="Hubungi Kami" class="w-9 h-9 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all border border-slate-200 shadow-sm">
                    <i class="fas fa-phone-alt text-xs"></i>
                </a>
            </div>
        </div>

        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-100 py-4 space-y-1 animate__animated animate__fadeIn">
            <a href="index.php" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-home w-8 text-blue-500"></i> Beranda
            </a>
            <a href="#layanan-mandiri" onclick="toggleMobileMenu()" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-concierge-bell w-8 text-blue-500"></i> Layanan Mandiri
            </a>
            <a href="cek-status.php" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-search w-8 text-blue-500"></i> Cek Status
            </a>
            <a href="edit-data.php" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-edit w-8 text-blue-500"></i> Edit Data
            </a>
            <a href="#alur" onclick="toggleMobileMenu()" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-project-diagram w-8 text-blue-500"></i> Alur
            </a>
            <a href="#faq" onclick="toggleMobileMenu()" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-question-circle w-8 text-blue-500"></i> FAQ
            </a>
            <a href="#kontak" onclick="toggleMobileMenu()" class="block px-4 py-3 text-slate-600 font-bold text-sm hover:bg-blue-50 rounded-xl transition">
                <i class="fas fa-phone-alt w-8 text-blue-500"></i> Kontak
            </a>
            <hr class="border-slate-100 my-2">
            <button onclick="toggleLoginModal(); toggleMobileMenu();" class="w-full flex items-center justify-center bg-slate-900 text-white py-3 rounded-xl font-bold">
                <i class="fas fa-lock mr-2"></i> Login Admin
            </button>
        </div>
    </div>
</nav>

<div class="h-16 md:h-20"></div>
   <section class="relative bg-slate-900 py-32 px-6 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="assets/img/komputer.jpg" 
             alt="Gedung Sekolah" 
             class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-900/60 via-slate-900/80 to-slate-900"></div>
    </div>

    <div class="container mx-auto text-center relative z-10">
        <span class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold tracking-wider text-blue-400 uppercase bg-blue-400/10 border border-blue-400/20 rounded-full">
            Tahun Ajaran 2026/2027
        </span>
        
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 text-white leading-tight">
            Your Future <span class="text-yellow-400">Starts</span> Here !
        </h1>
        
        <p class="text-lg md:text-xl mb-12 text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Selamat datang di portal SPMB Online. Kami mengundang putra-putri terbaik bangsa untuk bergabung dan bertumbuh bersama komunitas akademik yang inovatif.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-5">
            <a href="form-daftar.php" class="group bg-blue-600 hover:bg-blue-500 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-2xl shadow-blue-500/20 flex items-center">
                <i class="fas fa-edit mr-3 group-hover:rotate-12 transition-transform"></i>
                Daftar Sekarang
            </a>
            
            <button onclick="toggleModal()" class="bg-white/10 backdrop-blur-md text-white border border-white/20 px-10 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all flex items-center">
    <i class="fas fa-play-circle mr-3"></i>
    Info SPMB 2026/2027
</button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-20 pt-10 border-t border-white/10 max-w-4xl mx-auto">
            <div>
                <p class="text-3xl font-bold text-white">300+</p>
                <p class="text-sm text-slate-400 uppercase tracking-widest">Siswa Aktif</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-white">45+</p>
                <p class="text-sm text-slate-400 uppercase tracking-widest">Guru Ahli</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-white">A</p>
                <p class="text-sm text-slate-400 uppercase tracking-widest">Akreditasi</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-white">24</p>
                <p class="text-sm text-slate-400 uppercase tracking-widest">Ekstrakurikuler</p>
            </div>
        </div>
    </div>
</section>

    <section id="layanan-mandiri" class="py-28 bg-white relative -mt-10 z-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-extrabold text-slate-800">Layanan Mandiri Siswa</h2>
            <p class="text-slate-500 mt-2">Akses cepat seluruh keperluan pendaftaran Anda dalam satu tempat.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <a href="form-daftar.php" class="group p-8 bg-blue-600 rounded-3xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all transform hover:-translate-y-2 text-white">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Daftar Sekarang</h3>
                <p class="text-blue-100 text-sm leading-relaxed">Isi formulir pendaftaran siswa baru untuk tahun ajaran 2026/2027.</p>
                <div class="mt-6 flex items-center font-bold text-sm">
                    Mulai Pendaftaran <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </a>

            <a href="cek-status.php" class="group p-8 bg-white border border-slate-100 rounded-3xl shadow-xl shadow-slate-200/50 hover:border-blue-500 transition-all transform hover:-translate-y-2">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-search-location text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Cek Status Seleksi</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Lihat hasil seleksi atau pantau status pendaftaran Anda secara berkala.</p>
                <div class="mt-6 flex items-center font-bold text-sm text-blue-600">
                    Lihat Hasil <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </a>

            <a href="cek-status.php" class="group p-8 bg-white border border-slate-100 rounded-3xl shadow-xl shadow-slate-200/50 hover:border-orange-500 transition-all transform hover:-translate-y-2">
                <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-print text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Cetak Ulang Kartu</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Kehilangan kartu pendaftaran? Masukkan nomor pendaftaran untuk cetak kembali.</p>
                <div class="mt-6 flex items-center font-bold text-sm text-orange-600">
                    Cetak Kartu <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </a>

        </div>
    </div>
</section>

    <section id="alur" class="py-24 bg-white px-6">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">Prosedur SPMB 2026/2027</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Alur Pendaftaran Online</h2>
            <div class="w-20 h-1.5 bg-yellow-400 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-slate-100 -translate-y-8 z-0"></div>

            <div class="relative z-10 group text-center">
                <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-200 group-hover:scale-110 transition-transform">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">1. Isi Formulir</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Klik tombol daftar dan lengkapi data diri dengan benar sesuai dokumen aslinya.
                </p>
            </div>

            <div class="relative z-10 group text-center">
                <div class="w-16 h-16 bg-white text-blue-600 border-2 border-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-print text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">2. Cetak Bukti</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Simpan nomor pendaftaran dan cetak kartu sebagai bukti sah pendaftaran Anda.
                </p>
            </div>

            <div class="relative z-10 group text-center">
                <div class="w-16 h-16 bg-white text-blue-600 border-2 border-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-tasks text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">3. Verifikasi</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Panitia akan melakukan verifikasi berkas secara online atau tatap muka sesuai jadwal.
                </p>
            </div>

            <div class="relative z-10 group text-center">
                <div class="w-16 h-16 bg-green-500 text-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-green-200 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">4. Hasil Seleksi</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Cek status kelulusan Anda secara berkala melalui menu "Cek Status" di website ini.
                </p>
            </div>
        </div>
    </div>
</section>

    <section id="faq" class="py-24 bg-slate-50 px-6">
    <div class="container mx-auto">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <div class="lg:w-2/3">
                <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">FAQ</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-8">Pertanyaan Sering Diajukan</h2>
                
                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 flex justify-between items-center cursor-pointer">
                            Kapan batas akhir pendaftaran online?
                            <i class="fas fa-chevron-down text-blue-500 text-sm"></i>
                        </h3>
                        <p class="text-slate-500 mt-3 text-sm leading-relaxed">
                            Pendaftaran online dibuka hingga tanggal 30 Juni 2026. Kami menyarankan untuk mendaftar lebih awal guna menghindari kepadatan sistem di hari terakhir.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 flex justify-between items-center cursor-pointer">
                            Bagaimana jika saya salah memasukkan data?
                            <i class="fas fa-chevron-down text-blue-500 text-sm"></i>
                        </h3>
                        <p class="text-slate-500 mt-3 text-sm leading-relaxed">
                            Anda dapat memperbaiki data melalui menu <strong>"Edit Data"</strong> di halaman utama selama status pendaftaran Anda masih dalam tahap "Proses".
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 flex justify-between items-center cursor-pointer">
                            Apa saja dokumen yang harus disiapkan?
                            <i class="fas fa-chevron-down text-blue-500 text-sm"></i>
                        </h3>
                        <p class="text-slate-500 mt-3 text-sm leading-relaxed">
                            Secara umum Anda memerlukan NISN, Ijazah/SKL, Kartu Keluarga, dan Akta Kelahiran untuk pengisian data yang akurat.
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-2xl shadow-blue-200">
                    <h3 class="text-2xl font-bold mb-6">Butuh Bantuan Cepat?</h3>
                    <p class="text-blue-100 mb-8">Jika Anda mengalami kendala teknis atau memiliki pertanyaan khusus, jangan ragu untuk menghubungi kami.</p>
                    
                    <div class="space-y-6">
                        <a href="https://wa.me/628123456789" class="flex items-center group">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4 group-hover:bg-white/30 transition">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">WhatsApp Helpdesk</p>
                                <p class="font-bold">0812-3456-7890</p>
                            </div>
                        </a>

                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">Email Panitia</p>
                                <p class="font-bold">ppdb@sekolah.sch.id</p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">Jam Operasional</p>
                                <p class="font-bold">Senin - Jumat, 08:00 - 15:00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <footer id="kontak" class="bg-slate-900 text-white pt-28 pb-10 px-6">
    <div class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <div class="space-y-6">
                <div class="flex items-center gap-4">
    <div class="relative">
        <div class="absolute -inset-1 bg-blue-500 rounded-full blur opacity-25"></div>
        <img src="assets/img//logoSMK.png" alt="Logo SMK Tadika Pertiwi" 
             class="relative w-14 h-14 object-contain">
    </div>

    <div class="flex flex-col">
        <span class="text-xs font-bold text-blue-500 uppercase tracking-[0.2em] leading-tight">
            Portal PPDB
        </span>
        <span class="text-xl font-extrabold text-white tracking-tight leading-none">
            SMK <span class="text-blue-500">TADIKA PERTIWI</span>
        </span>
        <span class="text-[10px] text-slate-400 font-medium uppercase mt-1">
            Unggul · Religius · Kompeten
        </span>
    </div>
</div>
                <p class="text-slate-400 leading-relaxed text-sm">
                    Mencetak generasi unggul, religius, dan kompeten di bidang teknologi digital untuk menghadapi tantangan masa depan.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-b-2 border-blue-600 w-12 pb-2">Navigasi</h4>
                <ul class="space-y-4 text-slate-400 text-sm">
                    <li><a href="index.php" class="hover:text-blue-400 transition">Beranda</a></li>
                    <li><a href="form-daftar.php" class="hover:text-blue-400 transition">Pendaftaran Baru</a></li>
                    <li><a href="cek-status.php" class="hover:text-blue-400 transition">Cek Status Lulus</a></li>
                    <li><a href="edit-data.php" class="hover:text-blue-400 transition">Perbaiki Data</a></li>
                    <li><a href="login.php" class="hover:text-blue-400 transition">Login Admin</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-b-2 border-blue-600 w-12 pb-2">Kontak</h4>
                <ul class="space-y-4 text-slate-400 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-blue-500 mt-1"></i>
                        <span>Jl. H. Jaeran No. 1, Cinere - Depok, Jawa Barat 16411</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone text-blue-500"></i>
                        <span>(021) 753-1622</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope text-blue-500"></i>
                        <span>info@sekolah.sch.id</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-b-2 border-blue-600 w-12 pb-2">Lokasi</h4>
                <div class="rounded-xl overflow-hidden grayscale hover:grayscale-0 transition duration-500 h-40">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15860.00!2d106.82!3d-6.40!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMjQnMDAuMCJTIDEwNiw0OScwMC4wIkU!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-8 flex flex-col md:row justify-between items-center gap-4">
            <p class="text-slate-500 text-xs">
                &copy; 2026 PPDB Digital System - SMK Tadika Pertiwi. Seluruh Hak Cipta Dilindungi.
            </p>
            <div class="flex gap-6 text-xs text-slate-500">
                <a href="#" class="hover:text-blue-400">Kebijakan Privasi</a>
                <a href="#" class="hover:text-blue-400">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>
<div id="loginModal" class="fixed inset-0 z-[200] hidden flex items-center justify-center p-4">
    <div onclick="toggleLoginModal()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-md"></div>

    <div class="relative w-full max-w-[360px] bg-white/80 backdrop-blur-2xl rounded-[2rem] shadow-2xl border border-white/50 overflow-hidden animate__animated animate__fadeInUp animate__faster">
        
        <div class="p-8">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-3">
    <img src="assets/img/logoSMK.png" alt="Logo" class="w-10 h-10 object-contain">
    
    <div>
        <h2 class="text-xl font-black text-slate-800 tracking-tight leading-tight">Login Admin</h2>
        <p class="text-[10px] text-blue-600 font-bold uppercase tracking-widest">SPMB Portal</p>
    </div>
</div>
                <button onclick="toggleLoginModal()" class="text-slate-400 hover:text-red-500 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="proses-login.php" method="POST" class="space-y-4">
                <div class="relative">
                    <input type="text" name="username" placeholder="Username" required
                        class="w-full pl-4 pr-4 py-3.5 bg-white/50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm font-medium">
                </div>

                <div class="relative">
                    <input type="password" name="password" placeholder="Password" required
                        class="w-full pl-4 pr-4 py-3.5 bg-white/50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm font-medium">
                </div>

                <button type="submit" name="login" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <span class="text-sm">Masuk</span>
                    <i class="fas fa-sign-in-alt text-xs"></i>
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-[9px] text-slate-400 font-medium">SMK TADIKA PERTIWI &copy; 2026</p>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleLoginModal() {
        const modal = document.getElementById('loginModal');
        modal.classList.toggle('hidden');
        
        if (!modal.classList.contains('hidden')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }

    // Escape Key to Close
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modal = document.getElementById('loginModal');
            if (!modal.classList.contains('hidden')) toggleLoginModal();
        }
    });
</script>
<div id="modalSPMB" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-slate-900/90 backdrop-blur-md flex items-center justify-center p-2 md:p-4">
    
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] overflow-hidden animate__animated animate__zoomIn animate__faster border border-white/20">
        
        <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-slate-900 p-6 md:p-8 flex justify-between items-center text-white relative">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-300">Official Admission</span>
                </div>
                <h3 class="text-xl md:text-2xl font-black uppercase tracking-tight">Info SPMB <span class="text-blue-400">2026/2027</span></h3>
                <p class="text-[10px] text-slate-400 font-bold tracking-widest uppercase">SMK Tadika Pertiwi</p>
            </div>
            <button onclick="toggleModal()" class="relative z-10 w-12 h-12 bg-white/10 hover:bg-red-500 rounded-full flex items-center justify-center transition-all duration-300 group">
                <i class="fas fa-times text-xl group-hover:rotate-90 transition-transform"></i>
            </button>
            
            <div class="absolute top-0 right-0 w-32 h-full bg-blue-600/10 blur-3xl rounded-full"></div>
        </div>

        <div class="p-5 md:p-8 max-h-[75vh] overflow-y-auto space-y-10 custom-scrollbar">
            
            <section>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                        <i class="fas fa-clipboard-check text-lg"></i>
                    </div>
                    <h4 class="font-black text-slate-800 uppercase tracking-tight text-sm md:text-base">Syarat Pendaftaran</h4>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-200 transition-colors">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <p class="text-xs font-bold text-slate-600">Membayar Biaya Pendidikan</p>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-200 transition-colors">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <p class="text-xs font-bold text-slate-600">FC Ijazah & SKHUN (3 lbr)</p>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-200 transition-colors">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <p class="text-xs font-bold text-slate-600">FC Kartu Keluarga (KK)</p>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-200 transition-colors">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <p class="text-xs font-bold text-slate-600">Pas Foto 3x4 & 2x3 (4 lbr)</p>
                    </div>
                </div>
            </section>

            <section class="w-full">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-file-invoice-dollar text-lg"></i>
                        </div>
                        <h4 class="font-black text-slate-800 uppercase tracking-tight text-sm md:text-base">Rincian Biaya 2026/2027</h4>
                    </div>
                    <a href="assets/img/rincian.jpg" download 
                       class="flex items-center justify-center gap-2 bg-slate-900 text-white px-4 py-2.5 rounded-xl text-[10px] font-black hover:bg-blue-600 transition-all shadow-lg w-full sm:w-auto uppercase tracking-tighter">
                        <i class="fas fa-image"></i> Simpan Gambar
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded-[2rem] overflow-hidden shadow-sm">
                    <div class="p-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Summary</span>
                        <span class="text-[10px] bg-amber-100 text-amber-700 px-3 py-1 rounded-full font-black uppercase">Gelombang 1</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[320px] text-xs text-left">
                            <tbody class="text-slate-600 divide-y divide-slate-100">
                                <tr>
                                    <td class="px-5 py-4 font-semibold">Formulir Pendaftaran</td>
                                    <td class="px-5 py-4 text-right font-black text-slate-900 whitespace-nowrap">Rp 100.000</td>
                                </tr>
                                <tr class="bg-slate-50/50">
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800">Sumbangan Pendidikan</div>
                                        <div class="text-[9px] text-slate-400 font-medium italic">MPLB / PM / PPLG / DKV</div>
                                    </td>
                                    <td class="px-5 py-4 text-right font-black text-slate-900 whitespace-nowrap">Rp 3.1M - 3.14M</td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-blue-600">Diskon Gelombang 1</div>
                                        <div class="text-[9px] text-blue-400 font-medium italic italic">S.d 31 Des 2026</div>
                                    </td>
                                    <td class="px-5 py-4 text-right font-black text-blue-600 whitespace-nowrap">- Rp 500.000</td>
                                </tr>
                                <tr class="bg-slate-900">
                                    <td class="px-5 py-5 font-bold text-white uppercase tracking-wider text-[10px]">Estimasi Total Bayar</td>
                                    <td class="px-5 py-5 text-right font-black text-amber-400 text-base italic whitespace-nowrap">Rp 3.000.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-amber-50 text-[10px] text-amber-800 italic leading-relaxed border-t border-amber-100">
                        <p><strong>Note:</strong> Free Atribut Sekolah (Badge, Topi, Dasi, Seragam Olahraga). Harap lampirkan FC KIP/PIP/KIS jika ada.</p>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <div class="bg-slate-50 p-6 rounded-[2rem] border border-slate-100">
                    <div class="flex items-center gap-3 mb-5 text-green-600">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-university text-lg"></i>
                        </div>
                        <h4 class="font-black uppercase tracking-tight text-sm md:text-base text-slate-800">Metode Pembayaran</h4>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
                        <div class="bg-white p-4 rounded-2xl border border-green-100 shadow-sm relative overflow-hidden group">
                            <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-1">Bank BRI (Staff)</p>
                            <p class="text-slate-800 font-black text-sm md:text-base font-mono">0795 0100 2659 537</p>
                            <p class="text-[9px] text-green-600 font-bold mt-1">A.n RAHMA WIDIATI</p>
                            <i class="fas fa-copy absolute top-4 right-4 text-slate-200 group-hover:text-green-500 cursor-pointer"></i>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-green-100 shadow-sm relative overflow-hidden group">
                            <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-1">Bank BRI (Sekolah)</p>
                            <p class="text-slate-800 font-black text-sm md:text-base font-mono">0795 0100 7376 532</p>
                            <p class="text-[9px] text-green-600 font-bold mt-1">A.n SMK TADIKA PERTIWI</p>
                            <i class="fas fa-copy absolute top-4 right-4 text-slate-200 group-hover:text-green-500 cursor-pointer"></i>
                        </div>
                    </div>

                    <div class="bg-blue-600 p-4 rounded-2xl text-white shadow-lg shadow-blue-100">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-school text-xl opacity-50"></i>
                            <div>
                                <p class="text-[10px] font-bold uppercase opacity-80">Pembayaran di Sekolah</p>
                                <p class="text-xs font-black">Setiap Senin | 09.00 - 12.00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="bg-amber-50 p-5 rounded-[2rem] border border-dashed border-amber-300">
                        <p class="text-[10px] text-amber-700 font-bold mb-3 text-center uppercase tracking-widest leading-relaxed">Format Konfirmasi via WA</p>
                        <div class="bg-white/80 p-4 rounded-xl text-[10px] font-mono text-slate-600 border border-amber-200 shadow-inner leading-relaxed">
                            LAPORAN PEMBAYARAN SPMB<br>
                            ───────────────<br>
                            Nama Siswa: (Isi Nama)<br>
                            Asal Sekolah: (Isi Sekolah)<br>
                            Tanggal Bayar: (Isi Tanggal)
                        </div>
                    </div>

                    <a href="https://wa.me/62895385059397?text=Halo%20Admin%20SMK%20Tadika%20Pertiwi,%20saya%20ingin%20melampirkan%20bukti%20pembayaran%20SPMB.%0A%0ANama%20Siswa:%20%0AAsal%20Sekolah:%20%0ATanggal%20Bayar:%20"
                       target="_blank"
                       class="flex items-center justify-center gap-4 bg-[#25D366] hover:bg-[#128C7E] text-white py-5 rounded-[1.5rem] font-black text-sm md:text-base shadow-[0_15px_30px_-5px_rgba(37,211,102,0.4)] transition-all hover:scale-[1.02] active:scale-95 w-full uppercase">
                        <i class="fab fa-whatsapp text-2xl"></i>
                        Konfirmasi Pembayaran
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
/* Mempercantik Scrollbar dalam Modal */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 20px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1;
}
</style>

<script>
function toggleModal() {
    const modal = document.getElementById('modalSPMB');
    modal.classList.toggle('hidden');
    modal.classList.toggle('flex');
}
</script>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const icon = document.getElementById('navIcon');
    
    // Toggle Menu
    menu.classList.toggle('hidden');
    
    // Ganti Ikon Bars ke Times (Silang)
    if (menu.classList.contains('hidden')) {
        icon.classList.replace('fa-times', 'fa-bars');
    } else {
        icon.classList.replace('fa-bars', 'fa-times');
    }
}
</script>
</body>
</html>