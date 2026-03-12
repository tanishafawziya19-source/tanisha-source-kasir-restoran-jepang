<?php
// Panggil koneksi
include 'koneksi.php';

// Ambil data dari form
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah data tidak kosong
if(!empty($nama) && !empty($username) && !empty($password)) {
    
    // Query input ke tabel user
    $sql = "INSERT INTO user (nama, username, password) VALUES ('$nama', '$username', '$password')";
    $query = mysqli_query($conn, $sql);

    if($query){
        // Jika berhasil, balik ke login.php dengan pesan sukses
        header("location:login.php?pesan=sukses");
        exit();
    } else {
        echo "Error Database: " . mysqli_error($conn);
    }
} else {
    echo "Data tidak boleh kosong!";
}
?>