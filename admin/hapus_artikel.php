<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("
DELETE FROM artikel
WHERE id='$id'
");

header("Location: artikel.php");
exit();
?>