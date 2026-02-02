<?php
// Memulai session di baris paling atas
session_start();

// 1. Pastikan file koneksi sudah benar (sesuaikan nama file Anda config.php atau koneksi.php)
include 'config.php'; 

if (isset($_POST['login'])) {
    // Menggunakan mysqli_real_escape_string untuk mencegah SQL Injection (Hacker)
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 2. Query untuk mencari admin
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    // Cek apakah data ditemukan
    if (mysqli_num_rows($result) > 0) {
        // Ambil data admin jika diperlukan
        $data = mysqli_fetch_assoc($result);
        
        // Simpan data ke Session
        $_SESSION['admin_id']   = $data['id_admin']; // Sesuaikan nama kolom di tabel Anda
        $_SESSION['username']   = $data['username'];
        $_SESSION['status']     = "login";

        // Login Berhasil, arahkan ke dashboard
        header("Location: admin-dashboard.php");
        exit(); // Selalu gunakan exit setelah header location
    } else {
        // Login Gagal
        echo "<script>
                alert('Username atau Password Salah!'); 
                window.location.href='login.php';
              </script>";
    }
} else {
    // Jika mencoba akses langsung tanpa klik tombol login
    header("Location: login.php");
    exit();
}
?>