<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM calon_siswa WHERE id_pendaftar = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin-dashboard.php");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}
?>