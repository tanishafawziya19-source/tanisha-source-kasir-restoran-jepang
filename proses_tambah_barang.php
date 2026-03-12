<?php
session_start();
include 'config/koneksi.php';

// Pastikan hanya admin yang bisa akses
if ($_SESSION['level'] != 'admin') { exit("Akses Ditolak"); }

$nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

$query = mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) 
                              VALUES ('$nama_barang', '$harga', '$stok')");

if($query) {
    header("location:index.php?pesan=barang_tambah");
} else {
    echo "Gagal tambah barang: " . mysqli_error($conn);
}
?>