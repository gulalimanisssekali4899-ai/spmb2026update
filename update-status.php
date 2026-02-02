<?php
include 'config.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE calon_siswa SET status_seleksi = '$status' WHERE id_pendaftar = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin-dashboard.php");
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($conn);
    }
}
?>