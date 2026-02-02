<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - PPDB Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen pb-12">

    <header class="bg-white shadow-sm py-4 mb-8">
        <div class="container mx-auto px-6 flex items-center justify-between">
            <a href="index.php" class="flex items-center text-blue-600 font-semibold text-xl">
                <i class="fas fa-arrow-left mr-3 text-sm"></i> Kembali ke Beranda
            </a>
            <span class="text-gray-400 text-sm italic">Tahun Ajaran 2026/2027</span>
        </div>
    </header>

    <main class="container mx-auto px-4 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-blue-600 p-6 text-white">
                <h1 class="text-2xl font-bold">Formulir Pendaftaran Siswa Baru</h1>
                <p class="text-blue-100 text-sm">Lengkapi data di bawah ini dengan informasi yang benar.</p>
            </div>

            <form action="proses-pendaftaran.php" method="POST" class="p-8 space-y-6">
                
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                        <i class="fas fa-user-circle mr-2 text-blue-600"></i>Data Pribadi
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="nama" placeholder="Masukkan nama sesuai ijazah" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-gray-700">NISN</label>
                            <input type="number" name="nisn" placeholder="10 digit NISN" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="space-y-1">
        <label class="text-sm font-medium text-gray-700">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" placeholder="Kota" required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
    </div>
    <div class="space-y-1">
        <label class="text-sm font-medium text-gray-700">Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
    </div>
    <div class="space-y-1">
        <label class="text-sm font-medium text-gray-700">Agama</label>
        <select name="agama" required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition bg-white">
            <option value="" disabled selected>Pilih Agama</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Budha">Budha</option>
            <option value="Khonghucu">Khonghucu</option>
        </select>
    </div>
</div>
<div class="space-y-1 mt-4">
    <label class="text-sm font-medium text-gray-700">Pilih Jurusan</label>
    <select name="jurusan" required
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition bg-white">
        <option value="" disabled selected>-- Pilih Kompetensi Keahlian --</option>
        <option value="PPLG">Pengembangan Perangkat Lunak dan Gimm (PPLG)</option>
        <option value="DKV">Desain Komunikasi Visual (DKV)</option>
        <option value="MPLB">Manajemen Perkantoran dan Layanan Bisnis (MPLB)</option>
        <option value="AKL">Pemasaran (PM)</option>
    </select>
</div>

                    <div class="space-y-1">
                        <label class="text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jk" value="L" class="w-4 h-4 text-blue-600">
                                <span class="ml-2 text-gray-700">Laki-laki</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jk" value="P" class="w-4 h-4 text-blue-600">
                                <span class="ml-2 text-gray-700">Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                        <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>Alamat & Kontak
                    </h3>
                    <div class="space-y-1">
                        <label class="text-sm font-medium text-gray-700">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" placeholder="Nama jalan, RT/RW, Dusun, Desa, Kecamatan" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                            <input type="tel" name="telp" placeholder="0812xxxx" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-gray-700">Asal Sekolah (SMP/MTs)</label>
                            <input type="text" name="sekolah_asal" placeholder="Nama Sekolah Asal" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                    <label class="flex items-start cursor-pointer">
                        <input type="checkbox" required class="mt-1 w-4 h-4 text-blue-600">
                        <span class="ml-3 text-xs text-yellow-800">
                            Saya menyatakan bahwa data yang saya masukkan adalah benar dan dapat dipertanggungjawabkan. Saya setuju untuk mengikuti seluruh prosedur seleksi PPDB Online.
                        </span>
                    </label>
                </div>

                <div class="flex items-center justify-between pt-6">
                    <button type="reset" class="text-gray-500 hover:text-red-500 font-medium transition">
                        Reset Form
                    </button>
                    <button type="submit" name="daftar" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl shadow-lg hover:shadow-blue-200 transition-all transform hover:scale-105">
                        Kirim Pendaftaran <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>