<?php
include 'config/koneksi.php';

$transaksi_id = $_POST['transaksi_id'];
$total        = $_POST['total_bayar'];
$metode       = $_POST['metode'];

// Simpan ke tabel pembayaran
$sql = "INSERT INTO pembayaran (waktu_bayar, total, metode, transaksi_id) 
        VALUES (NOW(), '$total', '$metode', '$transaksi_id')";

if(mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Pembayaran Berhasil! Arigato Gozaimasu!');
            window.location='cetak_struk.php?id=$transaksi_id'; 
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>