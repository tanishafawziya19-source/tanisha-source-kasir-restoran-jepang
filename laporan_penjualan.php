<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['status'])) { header("location:login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ZEN | Laporan Penjualan Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFCF0; padding: 40px; }
        .report-card { background: white; padding: 30px; border-top: 5px solid #BC002D; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .table thead { background-color: #1a1a1a; color: #D4AF37; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="container report-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">📈 LAPORAN PENJUALAN</h2>
            <p class="text-muted">Rekapitulasi transaksi Izakaya Zen</p>
        </div>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-danger">Print Laporan</button>
            <a href="index.php" class="btn btn-dark">Kembali</a>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Tanggal & Waktu</th>
                <th>No. Nota</th>
                <th>Nama Pelanggan</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $grand_total = 0;
            // JOIN tabel penjualan dan pelanggan menggunakan kolom 'nama'
            $query = "SELECT penjualan.*, pelanggan.nama 
                      FROM penjualan 
                      JOIN pelanggan ON penjualan.pelanggan_id = pelanggan.id 
                      ORDER BY penjualan.id DESC";
            $sql = mysqli_query($conn, $query);

            while($data = mysqli_fetch_assoc($sql)) :
                $grand_total += $data['total_harga'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/Y H:i', strtotime($data['tanggal_jual'])); ?></td>
                <td class="text-center fw-bold">#ZEN-<?= $data['id']; ?></td>
                <td><?= strtoupper($data['nama']); ?></td>
                <td class="text-end fw-bold">Rp <?= number_format($data['total_harga']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot class="table-dark">
            <tr>
                <td colspan="4" class="text-end fw-bold">TOTAL PENDAPATAN :</td>
                <td class="text-end fw-bold text-warning">Rp <?= number_format($grand_total); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>