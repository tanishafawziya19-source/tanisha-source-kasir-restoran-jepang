<?php
include 'config/koneksi.php';

// Ambil data menu untuk dropdown
$menu = mysqli_query($conn, "SELECT * FROM barang");
// Ambil data pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<h2>🍣 Izakaya Zen - Input Pesanan</h2>
<form action="proses_simpan.php" method="POST">
    <label>Pelanggan:</label>
    <select name="pelanggan_id" required>
        <?php while($p = mysqli_fetch_assoc($pelanggan)) : ?>
            <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
        <?php endwhile; ?>
    </select>

    <br><br>

    <table border="1">
        <tr>
            <th>Menu Jepang</th>
            <th>Harga</th>
            <th>Jumlah (Qty)</th>
        </tr>
        <tr>
            <td>
                <select name="barang_id" required>
                    <?php mysqli_data_seek($menu, 0); // Reset pointer menu ?>
                    <?php while($m = mysqli_fetch_assoc($menu)) : ?>
                        <option value="<?= $m['id']; ?>"><?= $m['nama_barang']; ?> (Stok: <?= $m['stok']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </td>
            <td>Auto (dari DB)</td>
            <td><input type="number" name="qty" min="1" required></td>
        </tr>
    </table>
    
    <br>
    <button type="submit">Simpan & Bayar 🧾</button>
</form>