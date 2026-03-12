<?php
$conn = mysqli_connect("localhost", "root", "", "db_kasir_restoran_jepang");

// 1. DATA DASAR
$hari_ini = date('d');
$bulan_ini = date('m');
$tahun_ini = date('Y');
$jumlah_hari_bulan_ini = cal_days_in_month(CAL_GREGORIAN, $bulan_ini, $tahun_ini);

// 2. HITUNG TOTAL & RATA-RATA
$query_total = mysqli_query($conn, "SELECT SUM(jumlah) as total, COUNT(DISTINCT tanggal) as jml_hari FROM pengeluaran WHERE MONTH(tanggal) = '$bulan_ini'");
$data = mysqli_fetch_assoc($query_total);

$total_sekarang = $data['total'] ?? 0;
$hari_tercatat = $data['jml_hari'] ?? 1; // Minimal 1 agar tidak pembagian nol
$rata_rata = $total_sekarang / $hari_tercatat;

// 3. LOGIKA PREDIKSI (FORECASTING)
$sisa_hari = $jumlah_hari_bulan_ini - $hari_ini;
$prediksi_akhir_bulan = $total_sekarang + ($rata_rata * $sisa_hari);

// 4. DATA GRAFIK (10 Transaksi Terakhir)
$query_tren = mysqli_query($conn, "SELECT tanggal, SUM(jumlah) as harian FROM pengeluaran GROUP BY tanggal ORDER BY tanggal ASC LIMIT 10");
$labels = []; $values = [];
while($row = mysqli_fetch_assoc($query_tren)) {
    $labels[] = date('d M', strtotime($row['tanggal']));
    $values[] = $row['harian'];
}

// --- TAMBAHAN: AMBIL DATA PELANGGAN & TOTAL BELANJA ---
$query_pelanggan = mysqli_query($conn, "SELECT p.nama, SUM(j.total_harga) as total_belanja 
                                        FROM pelanggan p 
                                        JOIN penjualan j ON p.id = j.id_pelanggan 
                                        GROUP BY p.id 
                                        ORDER BY total_belanja DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Advanced Analytics | Zen Core</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --classic-navy: #0A1931; 
            --modern-gray: #E8E8E8; 
            --pure-white: #FFFFFF; 
            --dark-charcoal: #333333;
            --muted-blue: #B0C4DE;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--modern-gray); 
            margin: 0; 
            padding: 80px 50px; 
            color: var(--dark-charcoal);
        }

        .btn-back-dashboard {
            position: fixed; top: 20px; left: 20px; 
            background: transparent; color: var(--classic-navy); 
            text-decoration: none; font-size: 11px; 
            font-weight: 600; letter-spacing: 1px; z-index: 1001; 
            padding: 8px 15px; border: 1px solid var(--classic-navy);
            transition: 0.3s;
        }
        .btn-back-dashboard:hover {
            background: var(--classic-navy); color: white;
        }

        .title { 
            font-family: 'Playfair Display', serif;
            font-size: 42px; 
            font-weight: 800; 
            color: var(--classic-navy);
            margin-bottom: 5px; 
        }
        .subtitle {
            font-size: 12px;
            letter-spacing: 2px;
            color: #888;
            margin-bottom: 40px;
            text-transform: uppercase;
        }
        
        .stats-grid { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { 
            background: var(--pure-white); 
            padding: 30px; 
            flex: 1; 
            border-radius: 4px;
            border-bottom: 4px solid var(--muted-blue);
            box-shadow: 5px 5px 15px rgba(0,0,0,0.02);
            transition: 0.3s;
        }
        .stat-card:hover { border-bottom: 4px solid var(--classic-navy); transform: translateY(-5px); }
        .stat-card h4 { 
            color: #888; font-size: 10px; margin: 0 0 15px 0; 
            letter-spacing: 2px; text-transform: uppercase; font-weight: 600;
        }
        .stat-card p { font-size: 24px; font-weight: 700; margin: 0; color: var(--classic-navy); }
        .stat-card .prediction { color: #888; font-size: 11px; margin-top: 8px; display: block; font-style: italic; }

        .chart-section { 
            background: var(--pure-white); 
            padding: 40px; 
            border-radius: 4px; 
            border: 1px solid #eee;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }
        .chart-container { height: 350px; position: relative; }
        h3 { 
            font-family: 'Playfair Display', serif;
            font-size: 20px; 
            color: var(--classic-navy); 
            margin-top: 0;
            margin-bottom: 30px; 
        }
        
        .alert-box { 
            background: rgba(176, 196, 222, 0.1); 
            border-left: 4px solid var(--classic-navy); 
            padding: 20px; 
            margin-top: 30px; 
            font-size: 13px; 
            color: var(--dark-charcoal);
            line-height: 1.6;
        }

        /* --- STYLE TAMBAHAN: TABEL PELANGGAN --- */
        .customer-section {
            background: var(--pure-white);
            padding: 40px;
            border-radius: 4px;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.02);
        }
        .modern-table { width: 100%; border-collapse: collapse; }
        .modern-table th { 
            text-align: left; font-size: 11px; color: #888; 
            text-transform: uppercase; letter-spacing: 1px;
            padding: 15px; border-bottom: 2px solid var(--muted-blue);
        }
        .modern-table td { padding: 15px; font-size: 14px; border-bottom: 1px solid #f5f5f5; }
        .modern-table tr:hover { background: rgba(10, 25, 49, 0.02); }
        .badge-navy {
            background: var(--classic-navy); color: white;
            padding: 4px 10px; border-radius: 20px; font-size: 11px;
        }
    </style>
</head>
<body>

    <a href="pengeluaran.php" class="btn-back-dashboard">← RETURN_TO_STRUCTURE</a>

    <div class="title">System Analytics</div>
    <div class="subtitle">Predictive_Financial_Insight</div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Current_Month_Total</h4>
            <p>Rp <?php echo number_format($total_sekarang, 0, ',', '.'); ?></p>
        </div>
        <div class="stat-card">
            <h4>Daily_Avg_Spending</h4>
            <p>Rp <?php echo number_format($rata_rata, 0, ',', '.'); ?></p>
        </div>
        <div class="stat-card">
            <h4>End_Month_Forecast</h4>
            <p>Rp <?php echo number_format($prediksi_akhir_bulan, 0, ',', '.'); ?></p>
            <span class="prediction">Estimated Final Cost Projection</span>
        </div>
    </div>

    <div class="chart-section">
        <h3>Expense Flow Index (Visual Analysis)</h3>
        <div class="chart-container">
            <canvas id="forecastChart"></canvas>
        </div>
        
        <div class="alert-box">
            <strong>FORECAST_NOTE:</strong> Berdasarkan pola pengeluaran harian Anda, sistem memprediksi akumulasi biaya sebesar 
            <strong style="color:var(--classic-navy);">Rp <?php echo number_format($prediksi_akhir_bulan, 0, ',', '.'); ?></strong> pada penutupan bulan ini. 
        </div>
    </div>

    <div class="customer-section">
        <h3>Top Customer Spending</h3>
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Total Contribution</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($c = mysqli_fetch_assoc($query_pelanggan)): ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo $c['nama']; ?></td>
                    <td>Rp <?php echo number_format($c['total_belanja'], 0, ',', '.'); ?></td>
                    <td><span class="badge-navy">Verified Buyer</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<script>
    const ctx = document.getElementById('forecastChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Spending',
                data: <?php echo json_encode($values); ?>,
                borderColor: '#0A1931',
                backgroundColor: 'rgba(176, 196, 222, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#FFFFFF',
                pointBorderColor: '#0A1931',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    grid: { color: '#f0f0f0' }, 
                    ticks: { 
                        color: '#888',
                        font: { size: 10 },
                        callback: function(value) { return 'Rp ' + value.toLocaleString(); }
                    } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { color: '#888', font: { size: 10 } } 
                }
            }
        }
    });
</script>
</body>
</html>