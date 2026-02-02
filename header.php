<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem PPDB Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); }
        .navbar-brand { font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/img/logoSMK.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2 rounded-circle bg-white p-1">
            <div class="brand-text">
                <span class="d-block lh-1" style="font-size: 1.2rem;">PPDB ONLINE</span>
                <small class="d-block lh-1 text-white-50" style="font-size: 0.7rem;">SMK TADIKA PERTIWI DEPOK</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="list-siswa.php">Data Pendaftar</a>
                <a class="nav-link btn btn-danger btn-sm text-white ms-lg-3 px-3" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
