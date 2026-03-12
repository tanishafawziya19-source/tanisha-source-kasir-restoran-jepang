<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['tambah'])) {
    $id_barang = $_POST['id_barang'];
    $qty = $_POST['qty'];

    $query = mysqli_query($conn, "SELECT * FROM barang WHERE id = '$id_barang'");
    $b = mysqli_fetch_assoc($query);

    if ($b) {
        // Cek kalau barang sudah ada, tinggal update qty
        $exists = false;
        if(isset($_SESSION['keranjang'])) {
            foreach ($_SESSION['keranjang'] as $key => $val) {
                if ($val['id'] == $id_barang) {
                    $_SESSION['keranjang'][$key]['qty'] += $qty;
                    $_SESSION['keranjang'][$key]['subtotal'] = $_SESSION['keranjang'][$key]['qty'] * $b['harga'];
                    $exists = true;
                }
            }
        }

        if (!$exists) {
            $_SESSION['keranjang'][] = [
                'id' => $id_barang,
                'nama' => $b['nama_barang'],
                'harga' => $b['harga'],
                'qty' => $qty,
                'subtotal' => $b['harga'] * $qty
            ];
        }
    }
    header("location:kasir_pos.php");
}

// Hapus item
if (isset($_GET['hapus'])) {
    $id_key = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id_key]);
    $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
    header("location:kasir_pos.php");
}
?>