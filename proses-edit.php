<?php
include 'config.php';

if (isset($_POST['update'])) {
    // Tangkap data dari form
    $no_daftar    = $_POST['no_pendaftaran']; // Sebagai kunci utama update
    $nama         = mysqli_real_escape_string($conn, $_POST['nama']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir    = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    $agama        = mysqli_real_escape_string($conn, $_POST['agama']);
    $jurusan      = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $jk           = mysqli_real_escape_string($conn, $_POST['jk']);
    $alamat       = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp         = mysqli_real_escape_string($conn, $_POST['telp']);
    $sekolah_asal = mysqli_real_escape_string($conn, $_POST['sekolah_asal']);

    // Query Update berdasarkan no_pendaftaran
    $sql = "UPDATE calon_siswa SET 
            nama = '$nama',
            tempat_lahir = '$tempat_lahir',
            tgl_lahir = '$tgl_lahir',
            agama = '$agama',
            jurusan = '$jurusan',
            jk = '$jk',
            alamat = '$alamat',
            telp = '$telp',
            sekolah_asal = '$sekolah_asal'
            WHERE no_pendaftaran = '$no_daftar'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
} else {
    header("Location: edit-data.php");
}
?>