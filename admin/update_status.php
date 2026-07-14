<?php
include '../koneksi.php';

$id = $_POST['id'];
$status = $_POST['status'];

// Update status booking
$conn->query("
UPDATE booking
SET status='$status'
WHERE id='$id'
");

header("Location: booking.php");
exit();