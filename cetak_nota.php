<?php
include 'config/koneksi.php';
$id = $_GET['id'];

// Query Fix: Pakai 'nama' sesuai database kamu
$sql = "SELECT p.*, pel.nama, pel.telp 
        FROM penjualan p 
        JOIN pelanggan pel ON p.id_pelanggan = pel.id 
        WHERE p.id = '$id'";
$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

if(!$data) die("Data Nota Tidak Ditemukan!");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk #<?= $id ?></title>
    <style>
        body { font-family: 'Courier New', monospace; width: 300px; font-size: 12px; }
        .center { text-align: center; }
        hr { border: 0; border-top: 1px dashed #000; }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <strong>ZEN CORE RESTO</strong><br>
        Terminal Sector 7, Neo-Tokyo
    </div>
    <hr>
    Nota : #<?= $id ?><br>
    Tgl  : <?= $data['tanggal'] ?><br>
    Pel  : <?= $data['nama'] ?><br>
    Metode: <?= $data['metode_pembayaran'] ?>
    <hr>
    <table width="100%">
        <tr>
            <td>TOTAL BAYAR</td>
            <td align="right">Rp <?= number_format($data['total_harga']) ?></td>
        </tr>
    </table>
    <hr>
    <div class="center">TERIMA KASIH - ARIGATO</div>
</body>
</html>