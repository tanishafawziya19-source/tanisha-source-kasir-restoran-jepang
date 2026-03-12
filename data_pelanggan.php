<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['status'])) { header("location:login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>ZEN | Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #FDFCF0; padding: 40px; }</style>
</head>
<body>
    <div class="container bg-white p-4 shadow-sm border-top border-5 border-dark">
        <div class="d-flex justify-content-between mb-4">
            <h3 class="fw-bold">👥 DATA PELANGGAN LENGKAP</h3>
            <a href="index.php" class="btn btn-outline-dark">Kembali ke POS</a>
        </div>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr class="text-center">
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Gender</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id DESC");
                while($p = mysqli_fetch_assoc($sql)) : ?>
                <tr>
                    <td class="text-center"><?= $p['id'] ?></td>
                    <td class="fw-bold"><?= strtoupper($p['nama']) ?></td>
                    <td class="text-center"><?= ($p['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?></td>
                    <td><?= $p['telp'] ?></td>
                    <td><?= $p['alamat'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>