<?php 
session_start(); // Menghidupkan mesin session

// Cek apakah user sudah login atau belum
if($_SESSION['status'] != "login"){
    // Jika tidak ada status login, tendang ke halaman login
    header("location:login.php?pesan=belum_login");
    exit(); // Hentikan script agar kode di bawahnya tidak dijalankan
}
?>
<!DOCTYPE html>
<html>
...

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izakaya Zen | Sistem Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans JP', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #d9534f !important; }
        .bg-japan { background-color: #d9534f !important; } /* Merah Khas Jepang */
        .card-menu:hover { transform: scale(1.02); transition: 0.3s; cursor: pointer; }
        .sidebar { min-height: 100vh; background: #212529; color: white; }
        .nav-link { color: #adb5bd; }
        .nav-link.active { color: white; background: #d9534f; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar shadow-sm pt-3">
            <h4 class="text-center mb-4">🏮 Izakaya Zen</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link active" href="index.php">🍱 Kasir (POS)</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="barang.php">🍣 Daftar Menu</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="pelanggan.php">👥 Pelanggan</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="laporan.php">📈 Laporan</a>
                </li>
            </ul>
        </nav>