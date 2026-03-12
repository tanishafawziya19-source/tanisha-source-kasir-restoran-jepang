<?php 
session_start();
include 'config/koneksi.php';

// Proteksi halaman: Jika belum login, tendang ke login.php
if (!isset($_SESSION['status'])) {
    header("location:login.php");
    exit();
}

// Ambil data ringkasan untuk Dashboard
$query_barang = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$row_barang = mysqli_fetch_assoc($query_barang);

$query_terjual = mysqli_query($conn, "SELECT SUM(total_harga) as total_duit FROM penjualan");
$row_duit = mysqli_fetch_assoc($query_terjual);

$query_pelanggan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
$row_pelanggan = mysqli_fetch_assoc($query_pelanggan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Izakaya Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFCF0; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #1a1a1a; color: white; position: fixed; width: 220px; border-right: 5px solid #BC002D; padding: 20px; }
        .main-content { margin-left: 220px; padding: 40px; }
        .card-stat { border: none; border-radius: 0; border-left: 5px solid #BC002D; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .welcome-banner { background: #1a1a1a; color: white; padding: 40px; border-radius: 0; margin-bottom: 30px; position: relative; overflow: hidden; }
        .welcome-banner::after { content: "ZEN"; position: absolute; right: -20px; bottom: -20px; font-size: 100px; font-weight: bold; opacity: 0.1; color: #BC002D; }
        .btn-zen { background: #BC002D; color: white; border-radius: 0; font-weight: bold; padding: 10px 25px; border: none; text-decoration: none; }
        .btn-zen:hover { background: #8a0021; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="fw-bold text-center mt-3">ZEN</h2>
    <p class="small text-muted text-center mb-5">RESTAURANT</p>
    <div class="nav flex-column gap-2">
        <a class="nav-link text-white bg-danger p-2 px-3" href="dashboard.php">🏠 DASHBOARD</a>
        <a class="nav-link text-white-50 p-2 px-3" href="index.php">🍱 KASIR POS</a>
        <a class="nav-link text-white-50 p-2 px-3" href="tambah_barang.php">＋ TAMBAH MENU</a>
        <a class="nav-link text-white-50 p-2 px-3" href="laporan_penjualan.php">📈 LAPORAN</a>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary mt-5">Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="welcome-banner">
        <h1 class="fw-bold">Selamat Datang, <?= $_SESSION['nama']; ?>!</h1>
        <p class="text-white-50">Sistem Manajemen Restoran Izakaya Zen siap digunakan hari ini.</p>
        <a href="index.php" class="btn btn-zen mt-3">BUKA KASIR SEKARANG →</a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-stat p-4">
                <h6 class="text-muted small fw-bold">TOTAL MENU</h6>
                <h2 class="fw-bold"><?= $row_barang['total']; ?> <span class="fs-6 text-muted">Item</span></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat p-4">
                <h6 class="text-muted small fw-bold">TOTAL PENDAPATAN</h6>
                <h2 class="fw-bold text-danger">Rp <?= number_format($row_duit['total_duit'] ?? 0); ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat p-4">
                <h6 class="text-muted small fw-bold">PELANGGAN TERDAFTAR</h6>
                <h2 class="fw-bold"><?= $row_pelanggan['total']; ?> <span class="fs-6 text-muted">Orang</span></h2>
            </div>
        </div>
    </div>

    <div class="mt-5 border-top pt-4">
        <h5 class="fw-bold mb-3">AKSI CEPAT</h5>
        <div class="d-flex gap-2">
            <a href="tambah_barang.php" class="btn btn-outline-dark rounded-0">Tambah Stok Barang</a>
            <a href="laporan_penjualan.php" class="btn btn-outline-dark rounded-0">Cetak Laporan Hari Ini</a>
        </div>
    </div>
</div>

</body>
</html>