<?php 
session_start();
include 'config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$login = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);
    $_SESSION['nama']   = $data['nama'];
    $_SESSION['level']  = $data['level']; // Penting agar Dashboard tahu role kamu
    $_SESSION['status'] = "login";
    header("location:index.php"); 
} else {
    header("location:login.php?pesan=gagal");
}
?>