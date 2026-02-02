<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftaran - PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen pb-10">
    <div class="bg-white shadow-sm py-4 border-b">
        <div class="container mx-auto px-6 flex items-center">
            <a href="index.php" class="text-orange-600 hover:text-orange-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <div class="max-w-3xl mx-auto pt-10 px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-orange-500 p-6 text-white text-center">
                <h2 class="text-2xl font-bold">Perbaikan Data Calon Siswa</h2>
                <p class="opacity-90">Pastikan data yang Anda masukkan kali ini sudah benar.</p>
            </div>

            <div class="p-8">
                <?php
                if (!isset($_POST['verifikasi'])): ?>
                    <div class="max-w-md mx-auto text-center">
                        <i class="fas fa-user-check text-5xl text-orange-500 mb-4"></i>
                        <form action="" method="POST" class="space-y-4">
                            <input type="text" name="no_daftar" placeholder="Nomor Pendaftaran (Contoh: REG-2026-001)" required 
                                   class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                            <input type="text" name="nisn" placeholder="NISN Siswa" required 
                                   class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                            <button name="verifikasi" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition shadow-lg">
                                Buka Formulir Edit
                            </button>
                        </form>
                    </div>

                <?php else: 
                    $no_daftar = mysqli_real_escape_string($conn, $_POST['no_daftar']);
                    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
                    $query = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE no_pendaftaran='$no_daftar' AND nisn='$nisn'");
                    $d = mysqli_fetch_assoc($query);

                    if ($d): ?>
                        <form action="proses-edit.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="hidden" name="no_pendaftaran" value="<?= $d['no_pendaftaran'] ?>">

                            <div class="md:col-span-2">
                                <label class="block font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" value="<?= $d['nama'] ?>" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">NISN</label>
                                <input type="text" name="nisn" value="<?= $d['nisn'] ?>" required class="w-full px-4 py-2 border rounded-lg bg-gray-50" readonly>
                                <p class="text-xs text-red-500 mt-1">*NISN tidak dapat diubah secara mandiri</p>
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Jenis Kelamin</label>
                                <select name="jk" class="w-full px-4 py-2 border rounded-lg">
                                    <option value="L" <?= ($d['jk'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= ($d['jk'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" value="<?= $d['tempat_lahir'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" value="<?= $d['tgl_lahir'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 text-sm mb-1">Agama</label>
                                <select name="agama" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                                    <option value="Islam" <?= ($d['agama'] == 'Islam') ? 'selected' : '' ?>>Islam</option>
                                    <option value="Kristen" <?= ($d['agama'] == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                                    <option value="Katolik" <?= ($d['agama'] == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                                    <option value="Hindu" <?= ($d['agama'] == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                                    <option value="Budha" <?= ($d['agama'] == 'Budha') ? 'selected' : '' ?>>Budha</option>
                                    <option value="Khonghucu" <?= ($d['agama'] == 'Khonghucu') ? 'selected' : '' ?>>Khonghucu</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
    <label class="block font-bold text-slate-700 text-sm mb-1">Jurusan Pilihan</label>
    <select name="jurusan" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
        <?php $jrs = $d['jurusan']; ?>
        <option value="PPLG" <?= ($jrs == 'PPLG') ? 'selected' : '' ?>>PPLG</option>
        <option value="DKV" <?= ($jrs == 'DKV') ? 'selected' : '' ?>>DKV</option>
        <option value="MPLB" <?= ($jrs == 'MPLB') ? 'selected' : '' ?>>MPLB</option>
        <option value="PM" <?= ($jrs == 'PM') ? 'selected' : '' ?>>PM</option>
    </select>
</div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">No. Telp / WA</label>
                                <input type="text" name="telp" value="<?= $d['telp'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Sekolah Asal</label>
                                <input type="text" name="sekolah_asal" value="<?= $d['sekolah_asal'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" rows="3" required class="w-full px-4 py-2 border rounded-lg"><?= $d['alamat'] ?></textarea>
                            </div>

                            <div class="md:col-span-2 flex gap-4 pt-4">
                                <a href="edit-data.php" class="flex-1 bg-gray-200 text-center py-3 rounded-xl font-bold text-gray-700 hover:bg-gray-300 transition">Batal</a>
                                <button type="submit" name="update" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-10">
                            <i class="fas fa-times-circle text-red-500 text-5xl mb-4"></i>
                            <h3 class="text-xl font-bold">Verifikasi Gagal</h3>
                            <p class="text-gray-500 mb-6">Kombinasi Nomor Pendaftaran dan NISN tidak ditemukan.</p>
                            <a href="edit-data.php" class="bg-orange-500 text-white px-6 py-2 rounded-lg">Coba Lagi</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>