<?php
// 1. KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "db_kasir_restoran_jepang");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. LOGIKA INPUT
if (isset($_POST['log_expense'])) {
    $tgl = $_POST['tanggal'];
    $ket = $_POST['keterangan'];
    $jml = $_POST['jumlah'];
    
    $query_input = "INSERT INTO pengeluaran (tanggal, keterangan, jumlah) VALUES ('$tgl', '$ket', '$jml')";
    mysqli_query($conn, $query_input);
    header("Location: pengeluaran.php"); 
}

// 3. AMBIL DATA UNTUK GRAFIK (7 Hari Terakhir)
$data_grafik = mysqli_query($conn, "SELECT tanggal, SUM(jumlah) as total FROM pengeluaran GROUP BY tanggal ORDER BY tanggal ASC LIMIT 7");
$labels = [];
$values = [];
while($row = mysqli_fetch_assoc($data_grafik)) {
    $labels[] = date('d M', strtotime($row['tanggal']));
    $values[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Costs | Zen Core</title>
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
            padding: 60px 50px; 
            color: var(--dark-charcoal);
        }

        /* Tombol Kembali Minimalis */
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

        .main-container { display: flex; gap: 30px; align-items: flex-start; }
        
        /* Card Styles */
        .card { 
            background: var(--pure-white); 
            padding: 35px; 
            border-radius: 4px; 
            border: 1px solid #eee;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.02); 
        }
        .input-box { width: 350px; }
        .history-box { flex-grow: 1; }
        
        h4 { 
            font-family: 'Playfair Display', serif;
            color: var(--classic-navy); 
            font-size: 18px; 
            margin-top: 0;
            margin-bottom: 25px; 
        }

        .label-tech { 
            font-size: 10px; color: #888; letter-spacing: 1px; 
            font-weight: 600; text-transform: uppercase; 
            margin-bottom: 8px; display: block; 
        }

        input { 
            width: 100%; padding: 12px; margin-bottom: 20px; 
            border: 1px solid #ddd; border-radius: 2px;
            box-sizing: border-box; font-size: 14px; 
        }
        input:focus { outline: none; border-color: var(--muted-blue); }

        button { 
            width: 100%; background: var(--classic-navy); 
            color: white; border: none; padding: 15px; 
            font-weight: 600; letter-spacing: 1px;
            cursor: pointer; transition: 0.3s; 
            text-transform: uppercase; font-size: 12px;
        }
        button:hover { background: var(--muted-blue); color: var(--classic-navy); }
        
        /* Table Styles */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { 
            text-align: left; font-size: 11px; color: #888; 
            letter-spacing: 1px; border-bottom: 2px solid var(--muted-blue); 
            padding: 15px 10px; 
        }
        td { padding: 15px 10px; font-size: 13px; border-bottom: 1px solid #eee; color: #444; }
        tr:hover { background: rgba(176, 196, 222, 0.05); }
        
        /* Chart Size */
        .chart-wrapper { width: 100%; height: 220px; margin-bottom: 30px; }
    </style>
</head>
<body>

<a href="index.php" class="btn-back-dashboard">← CORE_SYSTEM</a>

<div class="title">Cost Structure</div>
<div class="subtitle">Expense_Analysis_Report</div>

<div class="main-container">
    <div class="card input-box">
        <h4>Log Expenditure</h4>
        <form method="POST">
            <label class="label-tech">Transaction Date</label>
            <input type="date" name="tanggal" required>
            
            <label class="label-tech">Description</label>
            <input type="text" name="keterangan" placeholder="e.g. Pembelian Bahan Baku" required>
            
            <label class="label-tech">Amount (IDR)</label>
            <input type="number" name="jumlah" placeholder="0" required>
            
            <button type="submit" name="log_expense">LOG_EXPENSE</button>
        </form>
    </div>

    <div class="card history-box">
        <h4>Expense Visualizer & History</h4>
        
        <div class="chart-wrapper">
            <canvas id="myChart"></canvas>
        </div>

        <table>
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>DESCRIPTION</th>
                    <th>TOTAL AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM pengeluaran ORDER BY tanggal DESC LIMIT 10");
                if (mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>".date('d M Y', strtotime($row['tanggal']))."</td>
                                <td>{$row['keterangan']}</td>
                                <td style='color:var(--classic-navy); font-weight:600;'>Rp ".number_format($row['jumlah'], 0, ',', '.')."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center; color:#ccc; padding:40px;'>No records found in database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('myChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Daily Cost',
            data: <?php echo json_encode($values); ?>,
            borderColor: '#0A1931',
            backgroundColor: 'rgba(10, 25, 49, 0.05)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointBackgroundColor: '#B0C4DE',
            pointBorderColor: '#0A1931'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { 
                beginAtZero: true,
                grid: { color: '#f0f0f0' },
                ticks: { font: { size: 10 } }
            },
            x: { 
                grid: { display: false },
                ticks: { font: { size: 10 } }
            }
        }
    }
});
</script>

</body>
</html>