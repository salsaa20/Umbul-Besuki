<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$data = $conn->query("SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
<title>Kelola Artikel</title>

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

.container{
    width:95%;
    margin:30px auto;
}

.judul{
    margin-bottom:20px;
    color:#023e8a;
}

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

.edit,
.hapus{
    display:inline-block;
    padding:8px 14px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    margin:3px;
    font-size:14px;
}

.edit{
    background:#f39c12;
}

.hapus{
    background:#e74c3c;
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

<h2 class="judul">Kelola Artikel</h2>

<a href="tambah_artikel.php" class="btn">
+ Tambah Artikel
</a>

<div class="table-box">

<table>

<tr>
    <th>No</th>
    <th>Judul Artikel</th>
    <th>Link Artikel</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
while($row=$data->fetch_assoc()){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['judul'] ?></td>

<td>
<a href="<?= $row['link'] ?>" target="_blank">
Lihat Artikel
</a>
</td>

<td>

<a href="edit_artikel.php?id=<?= $row['id'] ?>"
class="edit">
Edit </a>

<a href="hapus_artikel.php?id=<?= $row['id'] ?>"
class="hapus"
onclick="return confirm('Yakin ingin menghapus artikel ini?')">
Hapus </a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
