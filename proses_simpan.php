<?php
include 'config/koneksi.php';

// 1. Tangkap data dari form
$pelanggan_id = $_POST['pelanggan_id'];
$barang_id    = $_POST['barang_id'];
$qty          = $_POST['qty'];

// 2. Ambil info barang (harga & stok)
$query_barang = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id = '$barang_id'");
$data_barang  = mysqli_fetch_assoc($query_barang);
$harga_satuan = $data_barang['harga'];
$total_harga  = $harga_satuan * $qty;

// 3. Simpan ke tabel TRANSAKSI (Header)
$sql_transaksi = "INSERT INTO transaksi (waktu_transaksi, total, pelanggan_id) 
                  VALUES (NOW(), '$total_harga', '$pelanggan_id')";
mysqli_query($conn, $sql_transaksi);
$transaksi_id = mysqli_insert_id($conn); // Ambil ID transaksi yang baru saja dibuat

// 4. Simpan ke tabel TRANSAKSI_DETAIL
$sql_detail = "INSERT INTO transaksi_detail (transaksi_id, barang_id, harga, qty) 
               VALUES ('$transaksi_id', '$barang_id', '$harga_satuan', '$qty')";
mysqli_query($conn, $sql_detail);

// 5. UPDATE STOK BARANG (Mengurangi stok)
$sql_update_stok = "UPDATE barang SET stok = stok - $qty WHERE id = '$barang_id'";
mysqli_query($conn, $sql_update_stok);

echo "<script>alert('Pesanan Berhasil! Total: Rp " . number_format($total_harga) . "'); window.location='index.php';</script>";
?>