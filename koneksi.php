<?php
$conn = new mysqli("localhost", "root", "", "umbul_besuki");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>