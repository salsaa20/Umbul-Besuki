<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$total_tiket = $conn->query("SELECT * FROM tiket")->num_rows;
$total_booking = $conn->query("SELECT * FROM booking")->num_rows;

$tiket_terjual = $conn->query("
SELECT SUM(qty) AS total
FROM booking
WHERE status='Diterima'
")->fetch_assoc();

$total_terjual = $tiket_terjual['total'] ?? 0;

$pendapatan = $conn->query("
SELECT SUM(total) AS total_pendapatan
FROM booking
WHERE status='Diterima'
")->fetch_assoc();

$total_pendapatan = $pendapatan['total_pendapatan'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f8fb;
}

/* NAVBAR */
nav{
    background:#0077b6;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

nav h2{
    color:white;
}

nav .menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:500;
}

.logout{
    background:#e74c3c;
    padding:8px 15px;
    border-radius:8px;
}

/* CONTAINER */
.container{
    width:95%;
    margin:30px auto;
}

/* CARD STATISTIK */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    text-align:center;
}

.card h3{
    color:#666;
    margin-bottom:10px;
}

.card h1{
    color:#0077b6;
    font-size:32px;
}

/* BUTTON */
.btn{
    background:#0077b6;
    color:white;
    padding:12px 18px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
    margin-bottom:20px;
    font-weight:500;
}

.btn:hover{
    background:#023e8a;
}

/* TABLE */
.table-box{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0077b6;
    color:white;
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f9f9f9;
}

img{
    border-radius:10px;
}

/* BUTTON AKSI */
.aksi{
    min-width:180px;
}

.edit,
.hapus{
    display:inline-block;
    padding:8px 14px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    margin:3px;
    font-size:14px;
    font-weight:500;
}

.edit{
    background:#f39c12;
}

.edit:hover{
    background:#d68910;
}

.hapus{
    background:#e74c3c;
}

.hapus:hover{
    background:#c0392b;
}

.judul{
    margin-bottom:20px;
    color:#023e8a;
}

</style>
</head>
<body>

<nav>

    <h2>Admin Umbul Besuki</h2>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="upload_galeri.php">Upload Galeri</a>
        <a href="artikel.php">Artikel</a>
        <a href="booking.php">Booking</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

</nav>

<div class="container">

<h2 class="judul">Dashboard Admin</h2>

<div class="stats">

    <div class="card">
        <h3>Total Tiket</h3>
        <h1><?= $total_tiket ?></h1>
    </div>

    <div class="card">
        <h3>Total Booking</h3>
        <h1><?= $total_booking ?></h1>
    </div>

    <div class="card">
        <h3>Tiket Terjual</h3>
        <h1><?= $total_terjual ?></h1>
    </div>

    <div class="card">
        <h3>Pendapatan</h3>
        <h1>
            Rp <?= number_format($total_pendapatan,0,',','.') ?>
        </h1>
    </div>

</div>

<a href="tambah.php" class="btn">
    + Tambah Tiket
</a>

<div class="table-box">

<table>

<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Nama Tiket</th>
    <th>Harga</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = $conn->query("SELECT * FROM tiket");

while($row = $data->fetch_assoc()){
?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <img src="../assets/img/<?= $row['gambar'] ?>" width="90">
    </td>

    <td><?= $row['nama_tiket'] ?></td>

    <td>
    Rp <?= number_format($row['harga'],0,',','.') ?>
    </td>

    <td><?= $row['deskripsi'] ?></td>

    <td class="aksi">

        <a href="edit.php?id=<?= $row['id'] ?>"
           class="edit">
           Edit
        </a>

        <a href="hapus.php?id=<?= $row['id'] ?>"
           class="hapus"
           onclick="return confirm('Yakin ingin menghapus tiket ini?')">
           Hapus
        </a>

    </td>

</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>