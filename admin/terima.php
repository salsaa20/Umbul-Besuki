<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = $conn->query("
SELECT *
FROM booking
WHERE id='$id'
")->fetch_assoc();

// Hanya diproses jika masih menunggu
if($data['status'] == 'Menunggu'){

    $qty = $data['qty'];
    $nama_tiket = $data['nama_tiket'];

    $conn->query("
    UPDATE tiket
    SET stok = stok - $qty
    WHERE nama_tiket = '$nama_tiket'
    ");

    $conn->query("
    UPDATE booking
    SET status='Diterima'
    WHERE id='$id'
    ");

    $data = $conn->query("
    SELECT *
    FROM booking
    WHERE id='$id'
    ")->fetch_assoc();

    $qty = $data['qty'];
    $nama_tiket = $data['nama_tiket'];

    $conn->query("
        UPDATE tiket
        SET stok = stok - $qty
        WHERE nama_tiket='$nama_tiket'
    ");
}

header("Location: booking.php");
exit();
?>