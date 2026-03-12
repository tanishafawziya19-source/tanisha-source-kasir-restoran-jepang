<?php
session_start();
// Hapus semua data login (stempel)
session_destroy();
// Balikin ke halaman login
header("location:login.php?pesan=logout");
exit();
?>