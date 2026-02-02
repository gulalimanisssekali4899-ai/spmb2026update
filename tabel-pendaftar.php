<?php
if (!isset($conn)) { include 'config.php'; }

// Ambil semua data dari database
$query = mysqli_query($conn, "SELECT * FROM calon_siswa ORDER BY no_pendaftaran DESC");
?>

<div class="mb-8 no-print">
    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Data Seluruh Pendaftar</h2>
    <p class="text-slate-500 font-medium text-sm">Kelola verifikasi, hubungi calon siswa, dan atur status kelulusan.</p>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-0">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">No.</th>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Informasi Siswa</th>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sekolah Asal</th>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kontak</th>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                    <th class="px-6 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center no-print">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)): 
                    // Ambil ID dengan aman (sesuai file hapus-pendaftar.php Anda)
                    $id = $row['id_pendaftar'];
                    
                    // Format Nomor WhatsApp (Ubah 08 ke 62)
                    $nomor_hp = isset($row['telp']) ? $row['telp'] : (isset($row['telepon']) ? $row['telepon'] : '');
                    $wa_link = preg_replace('/^0/', '62', $nomor_hp);
                ?>
                <tr class="hover:bg-slate-50/80 transition group">
                    <td class="px-6 py-6 text-sm font-bold text-slate-400 text-center">
                        <?= $no++; ?>
                    </td>
                    <td class="px-6 py-6">
                        <div class="text-[10px] font-black text-blue-500 uppercase italic mb-1">#<?= $row['no_pendaftaran']; ?></div>
                        <div class="font-bold text-slate-800 uppercase leading-tight"><?= $row['nama']; ?></div>
                        <div class="text-[10px] text-slate-400 font-medium mt-1">NISN: <?= $row['nisn']; ?></div>
                    </td>
                    <td class="px-6 py-6 text-sm text-slate-600">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-school text-slate-300"></i>
                            <span class="font-medium"><?= $row['sekolah_asal']; ?></span>
                        </div>
                    </td>
                    <td class="px-6 py-6 text-sm text-slate-600">
                        <?php if($nomor_hp): ?>
                        <a href="https://wa.me/<?= $wa_link; ?>" target="_blank" class="flex items-center gap-2 text-green-600 font-bold hover:underline">
                            <i class="fab fa-whatsapp text-base"></i>
                            <span><?= $nomor_hp; ?></span>
                        </a>
                        <?php else: ?>
                        <span class="text-slate-300 italic text-xs">Tidak ada kontak</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-6 text-center">
                        <?php 
                            $st = $row['status_seleksi'];
                            $color = ($st == 'Lulus') ? 'bg-green-100 text-green-700' : (($st == 'Tidak Lulus') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700');
                        ?>
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider <?= $color; ?>">
                            <?= $st; ?>
                        </span>
                    </td>
                    <td class="px-6 py-6 no-print">
                        <div class="flex justify-center gap-2">
                            <a href="update-status.php?id=<?= $id; ?>&status=Lulus" 
                               onclick="return confirm('Luluskan siswa ini?')"
                               class="w-8 h-8 flex items-center justify-center bg-green-50 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-check text-xs"></i>
                            </a>
                            <a href="update-status.php?id=<?= $id; ?>&status=Tidak Lulus" 
                               onclick="return confirm('Siswa ini tidak lulus?')"
                               class="w-8 h-8 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-times text-xs"></i>
                            </a>
                            <a href="hapus-pendaftar.php?id=<?= $id; ?>" 
                               onclick="return confirm('Hapus data pendaftar?')"
                               class="w-8 h-8 flex items-center justify-center bg-slate-100 text-slate-400 rounded-lg hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-trash text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <?php if(mysqli_num_rows($query) == 0): ?>
    <div class="p-20 text-center">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users-slash text-slate-200 text-2xl"></i>
        </div>
        <p class="text-slate-400 font-medium italic">Belum ada siswa yang mendaftar di sistem.</p>
    </div>
    <?php endif; ?>
</div>