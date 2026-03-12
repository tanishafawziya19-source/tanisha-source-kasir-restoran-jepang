<?php
session_start();
include 'config/koneksi.php';

// Proteksi Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
    exit();
}

// --- LOGIKA DATA (AMBIL DARI DATABASE) ---
$query_stok = mysqli_query($conn, "SELECT id FROM barang");
$stok_barang = mysqli_num_rows($query_stok);

$query_transaksi = mysqli_query($conn, "SELECT id FROM penjualan WHERE DATE(tanggal) = CURDATE()");
$transaksi_hari_ini = mysqli_num_rows($query_transaksi);

$query_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM penjualan");
$data_pendapatan = mysqli_fetch_assoc($query_pendapatan);
$pendapatan = $data_pendapatan['total'] ?? 0;

// Data Grafik 7 Hari Terakhir
$label_grafik = []; 
$data_grafik = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $label_grafik[] = date('d M', strtotime($tgl));
    $sql_g = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM penjualan WHERE DATE(tanggal) = '$tgl'");
    $res_g = mysqli_fetch_assoc($sql_g);
    $data_grafik[] = $res_g['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zen Core | Central Command</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root { 
            --neo-red: #FF0032; 
            --charcoal: #1A1A1A; 
            --concrete: #F2F2F2;
            --grid-color: rgba(0,0,0,0.03);
        }
        
        body { 
            background-color: var(--concrete); 
            color: var(--charcoal); 
            font-family: 'Space Grotesk', sans-serif;
            background-image: linear-gradient(var(--grid-color) 1px, transparent 1px), 
                              linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 40px 40px;
            margin: 0;
            overflow-x: hidden;
        }

        /* Kanji Melayang di Background */
        body::before {
            content: "居酒屋";
            position: fixed;
            bottom: -50px;
            right: -20px;
            font-size: 250px;
            font-weight: 900;
            color: rgba(0,0,0,0.02);
            z-index: -1;
            pointer-events: none;
        }

        /* Sidebar Neo-Japan dengan Animasi Lebar */
        .sidebar { 
            width: 80px; 
            height: 100vh; 
            position: fixed; 
            background: var(--charcoal); 
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 0;
            z-index: 1000;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar:hover { width: 260px; }

        .sidebar-brand {
            font-weight: 700;
            color: var(--neo-red);
            font-size: 28px;
            margin-bottom: 50px;
        }

        .nav-link { 
            color: #777; 
            width: 100%;
            padding: 22px;
            text-decoration: none; 
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-left: 4px solid transparent;
        }
        .nav-link span { 
            display: none; 
            margin-left: 20px; 
            font-size: 11px; 
            text-transform: uppercase; 
            font-weight: 700; 
            letter-spacing: 2px;
            white-space: nowrap;
        }
        .sidebar:hover .nav-link span { display: inline; }
        .sidebar:hover .nav-link { justify-content: flex-start; padding-left: 30px; }

        .nav-link:hover, .nav-link.active { 
            color: white;
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid var(--neo-red);
        }

        /* Main Content Area */
        .main-content { 
            margin-left: 80px; 
            padding: 60px; 
            transition: margin-left 0.4s; 
        }
        .sidebar:hover + .main-content { margin-left: 260px; }

        /* Card System (Neo-Tokyo Style) */
        .card-neo { 
            background: white; 
            border: none;
            padding: 40px; 
            position: relative;
            box-shadow: 15px 15px 40px rgba(0,0,0,0.03);
            height: 100%;
        }
        .card-neo::after {
            content: "";
            position: absolute;
            top: 10px; right: 10px;
            width: 20px; height: 20px;
            border-top: 2px solid #ddd; border-right: 2px solid #ddd;
        }

        .card-neo h2 { 
            font-weight: 700; 
            font-size: 52px; 
            margin: 10px 0; 
            letter-spacing: -2px; 
        }
        
        .label-tech { 
            font-size: 10px; 
            font-weight: 800; 
            color: #BBB; 
            text-transform: uppercase; 
            letter-spacing: 4px; 
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .label-tech::before { 
            content: ""; 
            width: 8px; 
            height: 8px; 
            background: var(--neo-red); 
            border-radius: 50%; 
        }

        /* Button System */
        .btn-zen { 
            background: var(--charcoal); 
            color: white; 
            border: none; 
            padding: 20px; 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 3px;
            transition: 0.4s;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 15px;
            font-size: 11px;
        }
        .btn-zen:hover { 
            background: var(--neo-red); 
            transform: translateX(10px);
            color: white;
        }

        #clock { font-size: 60px; font-weight: 300; line-height: 1; color: var(--charcoal); }
        .border-red { border-top: 5px solid var(--neo-red); }

        /* Music Floating Control */
        #music-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--charcoal);
            color: var(--neo-red);
            border: 1px solid var(--neo-red);
            padding: 10px 15px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
            z-index: 2000;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">Z</div>
    <nav class="w-100">
        <a href="index.php" class="nav-link active">🏠 <span>Terminal Dashboard</span></a>
        <a href="kasir_pos.php" class="nav-link">🍱 <span>Service POS</span></a>
        <a href="barang.php" class="nav-link">📦 <span>Master Inventory</span></a>
        <a href="pengeluaran.php" class="nav-link">📉 <span>Cost Structure</span></a>
        <a href="analytics.php" class="nav-link">📊 <span>System Analytics</span></a>
        <div style="margin-top: 50px; width: 100%; height: 1px; background: rgba(255,255,255,0.05);"></div>
        <a href="logout.php" class="nav-link text-danger">🚪 <span>Logout System</span></a>
    </nav>
</div>

<div class="main-content">
    <header class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <div class="label-tech" style="color: var(--neo-red);">CORE_ENGINE.ACTIVE</div>
            <h1 class="fw-700 m-0" style="font-size: 80px; line-height: 0.9;">ZEN<br>CORE<span style="color:#CCC">_</span></h1>
        </div>
        <div class="text-end border-start ps-4" style="border-color: #ddd !important;">
            <div id="clock">00:00:00</div>
            <p class="text-muted fw-bold m-0" style="letter-spacing: 3px;"><?= date('D . M . Y'); ?></p>
        </div>
    </header>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card-neo">
                <span class="label-tech">Stock Inventory</span>
                <h2><?= $stok_barang ?></h2>
                <small class="text-muted">Units available in DB</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-neo" style="background: var(--charcoal); color: white;">
                <span class="label-tech" style="color: #666;">Daily Operations</span>
                <h2 style="color: white;"><?= $transaksi_hari_ini ?></h2>
                <small style="color: var(--neo-red);">Transactions Today</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-neo">
                <span class="label-tech">Total Revenue</span>
                <h2 style="color: var(--neo-red)">Rp <?= number_format($pendapatan/1000, 0) ?>K</h2>
                <small class="text-muted">Sync with Cloud Success</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-neo">
                <span class="label-tech mb-4">Revenue Analytics (Last 7 Days)</span>
                <canvas id="salesChart" height="140"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-neo border-red">
                <span class="label-tech mb-4">Command Center</span>
                <a href="kasir_pos.php" class="btn-zen">🚀 Buka Mesin Kasir (POS)</a>
                <a href="barang.php" class="btn-zen" style="background: #333;">📝 Kelola Data Barang</a>
                <a href="pengeluaran.php" class="btn-zen" style="background: #333;">💸 Input Pengeluaran</a>
                <a href="analytics.php" class="btn-zen" style="background: #333;">📊 Laporan Lengkap</a>
                
                <div class="mt-4 p-3 border-start border-danger bg-light">
                    <small class="text-muted d-block" style="font-size: 9px; letter-spacing: 1px;">SYSTEM_STATUS</small>
                    <small class="fw-bold" style="font-size: 11px;">All Modules Operational</small>
                </div>
            </div>
        </div>
    </div>
</div>

<audio id="bgMusic" loop>
    <source src="lagu.mp3" type="audio/mpeg">
</audio>
<button id="music-btn" onclick="toggleMusic()">MUSIC_OFF</button>

<script>
    // Script Music Player
    var audio = document.getElementById("bgMusic");
    var btn = document.getElementById("music-btn");
    function toggleMusic() {
        if (audio.paused) {
            audio.play();
            btn.innerHTML = "MUSIC_ON";
            btn.style.color = "#00FF88";
        } else {
            audio.pause();
            btn.innerHTML = "MUSIC_OFF";
            btn.style.color = "#FF0032";
        }
    }

    // Script Jam Real-time
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-GB', { hour12: false });
        document.getElementById('clock').innerText = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Script Grafik Chart.js
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_grafik) ?>,
            datasets: [{
                label: 'Revenue',
                data: <?= json_encode($data_grafik) ?>,
                borderColor: '#FF0032',
                backgroundColor: 'rgba(255, 0, 50, 0.05)',
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#FF0032'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.03)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
</body>
</html>