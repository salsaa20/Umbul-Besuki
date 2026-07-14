<?php

include '../koneksi.php';

$id = $_GET['id'];

$conn->query("
UPDATE booking
SET status='Ditolak'
WHERE id='$id'
");

header("Location: booking.php");