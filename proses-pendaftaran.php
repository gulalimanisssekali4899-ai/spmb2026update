<?php
include 'config.php';

if (isset($_POST['daftar'])) {
    // Mengambil data dari form dengan proteksi anti-injection
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $nisn          = mysqli_real_escape_string($conn, $_POST['nisn']);
    $tempat_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir     = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    $agama         = mysqli_real_escape_string($conn, $_POST['agama']);
    $jurusan       = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $jk            = mysqli_real_escape_string($conn, $_POST['jk']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp          = mysqli_real_escape_string($conn, $_POST['telp']);
    $sekolah_asal  = mysqli_real_escape_string($conn, $_POST['sekolah_asal']);
    
    // 1. Membuat nomor pendaftaran otomatis
    // Pastikan kolom primary key Anda bernama 'id_calon_siswa' (sesuaikan jika namanya hanya 'id')
    $query_limit = mysqli_query($conn, "SELECT id_pendaftar FROM calon_siswa ORDER BY id_pendaftar DESC LIMIT 1");
    
    if (mysqli_num_rows($query_limit) > 0) {
        $last_data = mysqli_fetch_array($query_limit);
        $next_id   = $last_data['id_pendaftar'] + 1;
    } else {
        $next_id   = 1;
    }
    
    $no_pendaftaran = "REG-2026-" . str_pad($next_id, 3, "0", STR_PAD_LEFT);

    // 2. Query simpan ke tabel calon_siswa
    // Pastikan urutan variabel di VALUES sama dengan urutan kolom di INSERT INTO
$sql = "INSERT INTO calon_siswa (no_pendaftaran, nama, nisn, tempat_lahir, tgl_lahir, agama, jurusan, jk, alamat, telp, sekolah_asal, status_seleksi) 
        VALUES ('$no_pendaftaran', '$nama', '$nisn', '$tempat_lahir', '$tgl_lahir', '$agama', '$jurusan', '$jk', '$alamat', '$telp', '$sekolah_asal', 'Proses')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pendaftaran Berhasil!\\n\\nSimpan No Pendaftaran Anda: $no_pendaftaran');
                window.location.href='index.php';
              </script>";
    } else {
        // Memberikan pesan error yang lebih jelas jika gagal
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
} else {
    // Jika diakses tanpa submit form
    header("Location: index.php");
}
?>