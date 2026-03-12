<?php
include 'config/koneksi.php';

// Ambil ID transaksi dari URL (misal: pembayaran.php?id=1)
$id_transaksi = $_GET['id'];

// Ambil data transaksi untuk ditampilkan
$query = mysqli_query($conn, "SELECT t.*, p.nama FROM transaksi t 
                              JOIN pelanggan p ON t.pelanggan_id = p.id 
                              WHERE t.id = '$id_transaksi'");
$data = mysqli_fetch_assoc($query);
?>

<div style="font-family: Arial, sans-serif; max-width: 400px; border: 1px solid #ddd; padding: 20px;">
    <h2>🍣 Kasir Izakaya Zen</h2>
    <hr>
    <p>ID Transaksi: #<?= $data['id']; ?></p>
    <p>Pelanggan: <?= $data['nama']; ?></p>
    <p>Total Tagihan: <strong>Rp <?= number_format($data['total'], 0, ',', '.'); ?></strong></p>

    <form action="proses_bayar.php" method="POST">
        <input type="hidden" name="transaksi_id" value="<?= $id_transaksi; ?>">
        <input type="hidden" name="total_bayar" value="<?= $data['total']; ?>">

        <label>Metode Pembayaran:</label><br>
        <select name="metode" required style="width: 100%; padding: 10px; margin-top: 10px;">
            <option value="Tunai">Tunai (Cash)</option>
            <option value="Debit">Kartu Debit</option>
            <option value="QRIS">QRIS / E-Wallet</option>
            <option value="Kredit">Kartu Kredit</option>
        </select>

        <button type="submit" style="width: 100%; padding: 10px; background: #d9534f; color: white; border: none; margin-top: 20px; cursor: pointer;">
            KONFIRMASI PEMBAYARAN 🧾
        </button>
    </form>
</div>