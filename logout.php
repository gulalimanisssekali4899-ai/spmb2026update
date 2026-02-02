<?php
session_start();

// Menghapus semua session
session_destroy();

// Mengarahkan kembali ke halaman login dengan pesan sukses
header("Location: index.php");
exit();
?>