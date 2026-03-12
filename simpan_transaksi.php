<?php
session_start();
include 'config/koneksi.php';

// Cek apakah ada data yang dikirim
if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['keranjang'])){
    // Ambil data dari form dengan proteksi
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pelanggan'] ?? '');
    $telp   = mysqli_real_escape_string($conn, $_POST['telepon'] ?? ''); // Nama di form
    $jk     = $_POST['jenis_kelamin'] ?? '';
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $metode = $_POST['metode_pembayaran'] ?? '';
    $total  = $_POST['total_bayar'] ?? 0;

    // FIX: Gunakan kolom 'telp' sesuai database kamu
    $q_pel = "INSERT INTO pelanggan (nama, jenis_kelamin, telp, alamat) 
              VALUES ('$nama', '$jk', '$telp', '$alamat')";
    
    if(mysqli_query($conn, $q_pel)){
        $id_pel = mysqli_insert_id($conn);
        $q_pen = "INSERT INTO penjualan (id_pelanggan, tanggal, total_harga, metode_pembayaran) 
                  VALUES ('$id_pel', NOW(), '$total', '$metode')";
        
        if(mysqli_query($conn, $q_pen)){
            $id_nota = mysqli_insert_id($conn);
            unset($_SESSION['keranjang']); // Kosongkan keranjang
            echo "<script>alert('Transaksi Sukses!'); window.location.href='cetak_nota.php?id=$id_nota';</script>";
        }
    } else {
        echo "Error Pelanggan: " . mysqli_error($conn);
    }
} else {
    header("location:kasir_pos.php");
}
?>