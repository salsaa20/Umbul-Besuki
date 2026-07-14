<?php
session_start();
include '../koneksi.php';

/* Statistik Booking */
$booking_menunggu = $conn->query("
    SELECT COUNT(*) as total
    FROM booking
    WHERE status='Menunggu'
")->fetch_assoc()['total'];

$booking_diterima = $conn->query("
    SELECT COUNT(*) as total
    FROM booking
    WHERE status='Diterima'
")->fetch_assoc()['total'];

$booking_ditolak = $conn->query("
    SELECT COUNT(*) as total
    FROM booking
    WHERE status='Ditolak'
")->fetch_assoc()['total'];

/* Ambil Data Booking */
$data = $conn->query("
SELECT
    booking.*,
    users.username,
    tiket.nama_tiket
FROM booking
JOIN users
ON booking.user_id = users.id
JOIN tiket
ON booking.tiket_id = tiket.id
ORDER BY booking.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Booking</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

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

nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}

.logout{
    background:red;
    padding:8px 15px;
    border-radius:8px;
}

/* CONTAINER */
.container{
    width:95%;
    margin:30px auto;
}

.judul{
    color:#0077b6;
    margin-bottom:20px;
}

/* STATISTIK */
.stats{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.card{
    flex:1;
    min-width:220px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
    text-align:center;
}

.card h3{
    margin-bottom:10px;
    color:#666;
}

.card h1{
    font-size:32px;
}

.kuning h1{
    color:#f39c12;
}

.hijau h1{
    color:#27ae60;
}

.merah h1{
    color:#e74c3c;
}

/* TABLE */
.table-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
    overflow-x:auto;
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
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f8f9fa;
}

img{
    width:100px;
    border-radius:10px;
}

/* STATUS */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.menunggu{
    background:#fff3cd;
    color:#856404;
}

.diterima{
    background:#d4edda;
    color:#155724;
}

.ditolak{
    background:#f8d7da;
    color:#721c24;
}

/* BUTTON */
.aksi{
    display:flex;
    justify-content:center;
    gap:8px;
}

.terima{
    background:green;
    color:white;
    padding:7px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
}

.tolak{
    background:red;
    color:white;
    padding:7px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
}

.terima:hover{
    background:#0a7a0a;
}

.tolak:hover{
    background:#c40000;
}

select{
    padding:8px 12px;
    border:1px solid #ccc;
    border-radius:8px;
    cursor:pointer;
    background:white;
}
</style>
</head>

<nav>
    <h2>Admin Umbul Besuki</h2>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="tambah.php">Tambah Tiket</a>
        <a href="artikel.php">Artikel</a>
        <a href="booking.php">Booking</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<div class="container">

<h2 class="judul">Data Booking Pengunjung</h2>

<div class="stats">

    <div class="card kuning">
        <h3>Menunggu</h3>
        <h1><?= $booking_menunggu ?></h1>
    </div>

    <div class="card hijau">
        <h3>Diterima</h3>
        <h1><?= $booking_diterima ?></h1>
    </div>

    <div class="card merah">
        <h3>Ditolak</h3>
        <h1><?= $booking_ditolak ?></h1>
    </div>

</div>

<div class="table-box">

<div class="table-box">

<table>

<tr>
    <th>No</th>
    <th>Username</th>
    <th>Nama Tiket</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Bukti</th>
    <th>Tanggal Kunjungan</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while($row = $data->fetch_assoc()){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['username'] ?></td>

<td><?= $row['nama_tiket'] ?></td>

<td><?= $row['qty'] ?></td>

<td>
Rp <?= number_format($row['total'],0,',','.') ?>
</td>

<td>

<a href="../assets/img/<?= $row['bukti'] ?>" target="_blank">

<img src="../assets/img/<?= $row['bukti'] ?>"
width="80">

</a>

</td>

<td><?= $row['tanggal_kunjungan'] ?></td>

<td>

<?php

if($row['status']=="Menunggu"){
    echo "<span class='status menunggu'>Menunggu</span>";
}
elseif($row['status']=="Diterima"){
    echo "<span class='status diterima'>Diterima</span>";
}
else{
    echo "<span class='status ditolak'>Ditolak</span>";
}

?>

</td>

<td>

<form action="update_status.php" method="POST">

    <input type="hidden"
           name="id"
           value="<?= $row['id'] ?>">

    <select name="status"
            onchange="this.form.submit()">

        <option value="Menunggu"
            <?= $row['status']=='Menunggu'?'selected':'' ?>>
            Menunggu
        </option>

        <option value="Diterima"
            <?= $row['status']=='Diterima'?'selected':'' ?>>
            Diterima
        </option>

        <option value="Ditolak"
            <?= $row['status']=='Ditolak'?'selected':'' ?>>
            Ditolak
        </option>

    </select>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>