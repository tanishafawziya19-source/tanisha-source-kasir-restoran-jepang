<?php
session_start();
include 'config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['status']) || $_SESSION['level'] != 'admin') { 
    header("location:index.php?pesan=denied"); exit(); 
}

// 1. Ambil Statistik Global
$q_stats = mysqli_query($conn, "SELECT 
    COUNT(id) as total_trx, 
    IFNULL(SUM(total_harga), 0) as total_omzet,
    IFNULL(AVG(total_harga), 0) as rata_rata
    FROM penjualan");
$s = mysqli_fetch_assoc($q_stats);

// 2. Ambil Data Untuk Grafik (7 Hari Terakhir)
$label_grafik = [];
$data_omzet = [];
for($i=6; $i>=0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $name = date('d M', strtotime($tgl));
    $q_harian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM penjualan WHERE DATE(tanggal)='$tgl'"));
    
    $label_grafik[] = $name;
    $data_omzet[] = $q_harian['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zen Analytics | Laporan Omzet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --primary: #E63946; --bg: #F9FAFB; --dark: #111827; }
        body { background-color: var(--bg); font-family: 'Inter', sans-serif; color: var(--dark); }
        
        .sidebar { width: 260px; height: 100vh; position: fixed; background: white; padding: 40px 20px; border-right: 1px solid #E5E7EB; }
        .main-content { margin-left: 260px; padding: 40px; }
        
        .nav-link { color: #6B7280; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; text-decoration: none; display: block; font-weight: 600; transition: 0.2s; }
        .nav-link:hover { background: #F3F4F6; color: var(--dark); }
        .nav-link.active { background: var(--primary); color: white !important; }

        .card-custom { background: white; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-label { font-size: 12px; color: #6B7280; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
        .stat-value { font-size: 24px; font-weight: 800; display: block; margin-top: 4px; }

        .table thead th { background: #F9FAFB; color: #6B7280; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #E5E7EB; padding: 15px 20px; }
        .table tbody td { padding: 15px 20px; border-bottom: 1px solid #F3F4F6; }
        
        @media print { .sidebar, .btn-print { display: none; } .main-content { margin-left: 0; padding: 0; } }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 class="fw-800 mb-5 px-3">ZEN<span class="text-danger">.</span></h3>
    <nav>
        <a href="index.php" class="nav-link">Dashboard</a>
        <a href="kasir_pos.php" class="nav-link">Kasir POS</a>
        <a href="barang.php" class="nav-link">Stok Menu</a>
        <a href="laporan.php" class="nav-link active">Laporan Omzet</a>
        <a href="logout.php" class="nav-link text-danger mt-5">Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 m-0 text-dark">Laporan Analitik</h2>
            <p class="text-muted small">Memantau pertumbuhan omzet Zen Izakaya.</p>
        </div>
        <button onclick="window.print()" class="btn btn-dark btn-print fw-bold px-4 rounded-pill">Cetak Laporan</button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card-custom h-100">
                <h6 class="fw-bold mb-4">Tren Omzet 7 Hari Terakhir</h6>
                <canvas id="omzetChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="d-grid gap-3 h-100">
                <div class="card-custom">
                    <span class="stat-label">Total Omzet</span>
                    <span class="stat-value text-danger">Rp <?= number_format($s['total_omzet']) ?></span>
                </div>
                <div class="card-custom">
                    <span class="stat-label">Transaksi</span>
                    <span class="stat-value"><?= $s['total_trx'] ?> <small class="fs-6 fw-normal text-muted">Nota</small></span>
                </div>
                <div class="card-custom">
                    <span class="stat-label">Rata-rata / Nota</span>
                    <span class="stat-value text-secondary">Rp <?= number_format($s['rata_rata']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card-custom p-0 overflow-hidden shadow-sm">
        <div class="p-4 border-bottom">
            <h6 class="m-0 fw-bold">Riwayat Transaksi Terbaru</h6>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nota</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id DESC LIMIT 20");
                    while($d = mysqli_fetch_assoc($res)): 
                        $tgl = isset($d['tanggal']) ? date('d/m/Y', strtotime($d['tanggal'])) : '-';
                    ?>
                    <tr>
                        <td class="fw-bold text-dark">#TRX-<?= $d['id'] ?></td>
                        <td><?= $tgl ?></td>
                        <td><?= htmlspecialchars($d['nama_pelanggan'] ?? 'Umum') ?></td>
                        <td class="text-end fw-bold text-danger">Rp <?= number_format($d['total_harga']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('omzetChart').getContext('2d');
    
    // Gradient Background untuk grafik
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(230, 57, 70, 0.2)');
    gradient.addColorStop(1, 'rgba(230, 57, 70, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_grafik) ?>,
            datasets: [{
                label: 'Omzet',
                data: <?= json_encode($data_omzet) ?>,
                borderColor: '#E63946',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#E63946',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#F3F4F6' }, ticks: { font: { size: 10 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });
</script>

</body>
</html>