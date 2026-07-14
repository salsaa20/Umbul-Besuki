<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];

$data = $conn->query("
SELECT * FROM booking
WHERE id='$id'
");

$row = $data->fetch_assoc();

if(!$row){
    die("Tiket tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tiket Masuk Umbul Besuki</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f5f5f5;
    padding:30px;
}

.tiket{
    width:500px;
    margin:auto;
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 4px 10px rgba(0,0,0,.2);
}

.header{
    text-align:center;
    border-bottom:2px dashed #0077b6;
    padding-bottom:15px;
    margin-bottom:15px;
}

.header h1{
    color:#0077b6;
}

.info{
    margin:10px 0;
}

.info b{
    display:inline-block;
    width:120px;
}

.status{
    color:green;
    font-weight:bold;
}

.print{
    text-align:center;
    margin-top:20px;
}

button{
    background:#0077b6;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
}

@media print{
    .print{
        display:none;
    }
}

</style>
</head>
<body>

<div class="tiket">

<div class="header">
    <h1>UMBUL BESUKI</h1>
    <p>Tiket Masuk Wisata</p>
</div>

<div class="info">
    <b>Nama User</b> :
    <?= $row['username'] ?>
</div>

<div class="info">
    <b>Nama Tiket</b> :
    <?= $row['nama_tiket'] ?>
</div>

<div class="info">
    <b>Jumlah</b> :
    <?= $row['qty'] ?>
</div>

<div class="info">
    <b>Total Bayar</b> :
    Rp <?= number_format($row['total']) ?>
</div>

<div class="info">
    <b>Status</b> :
    <span class="status">
        <?= $row['status'] ?>
    </span>
</div>

<hr>

<p style="text-align:center">
Terima kasih telah berkunjung ke Umbul Besuki
</p>

<div class="print">
    <button onclick="window.print()">
        Cetak Tiket
    </button>
</div>

</div>

</body>
</html>