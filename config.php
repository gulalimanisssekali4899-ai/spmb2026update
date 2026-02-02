<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ppdbupdate"; // Nama database Anda

// Pastikan variabel $db dimasukkan ke parameter ke-4
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>