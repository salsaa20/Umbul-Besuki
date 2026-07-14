<?php
session_start();

// hapus semua session
session_destroy();

// kembali ke halaman beranda
header("Location: index.php");
exit();
?>