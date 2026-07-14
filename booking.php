<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT
    booking.*,
    tiket.nama_tiket
FROM booking
JOIN tiket ON booking.tiket_id = tiket.id
WHERE booking.user_id = ?
ORDER BY booking.id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Saya</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
*{
    margin:0;
    padding:0;
    font-family:'Poppins',sans-serif;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#e3f2fd;
}

/* NAVBAR */
nav {
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    background: rgba(0,0,0,0.3);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s;
    z-index: 999;
    box-sizing: border-box;
}

nav.scrolled {
    background: rgba(0,0,0,0.9);
}

.logo h2 {
    color: white;
}

.menu {
    display: flex;
    align-items: center;
}

nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

nav a:hover {
    color: #00b4d8;
}

.login {
    background: #00b4d8;
    padding: 8px 16px;
    border-radius: 8px;
}

.logout {
    background: red;
    padding: 8px 16px;
    border-radius: 8px;
}

.user {
    color: white;
    margin-left: 20px;
}

/* CONTENT */
.container{
    padding:120px 40px 40px;
}

h2{
    margin-bottom:20px;
    color:#023e8a;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

th,td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th{
    background:#0077b6;
    color:white;
}

tr:hover{
    background:#f5f5f5;
}

img{
    width:100px;
    border-radius:8px;
}

.status{
    padding:6px 12px;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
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

.cetak{
    display:inline-block;
    background:#0077b6;
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    white-space:nowrap;
    transition:0.3s;
}

.cetak:hover{
    background:#023e8a;
}

.kosong{
    background:white;
    padding:30px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav id="navbar">

    <div class="logo">
        <h2>Umbul Besuki</h2>
    </div>

    <div class="menu">
        <a href="index.php">Home</a>
        <a href="tiket.php">Tiket</a>
        <a href="galeri.php">Galeri</a>
        <a href="booking.php">Booking</a>

        <span class="user">
            👋 <?= $_SESSION['user']; ?>
        </span>

        <a href="logout.php" class="logout">Logout</a>
    </div>

</nav>

<div class="container">

<h2>Booking Saya</h2>

<?php if($data->num_rows > 0){ ?>

<table>

<tr>
    <th>No</th>
    <th>Nama Tiket</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Bukti</th>
    <th>Status</th>
    <th>Tiket</th>
</tr>

<?php
$no = 1;

while($row = $data->fetch_assoc()) {
?>

<tr>

    <td><?= $no++ ?></td>

    <td><?= $row['nama_tiket'] ?></td>

    <td><?= $row['qty'] ?></td>

    <td>Rp <?= number_format($row['total']) ?></td>

    <td>
        <?php if(!empty($row['bukti'])){ ?>
            <img src="assets/img/<?= $row['bukti'] ?>">
        <?php } else { ?>
            Tidak ada bukti
        <?php } ?>
    </td>

    <td>

        <?php
        if($row['status'] == 'Menunggu'){
            echo "<span class='status menunggu'>Menunggu Verifikasi</span>";
        }
        elseif($row['status'] == 'Diterima'){
            echo "<span class='status diterima'>Diterima</span>";
        }
        elseif($row['status'] == 'Ditolak'){
            echo "<span class='status ditolak'>Ditolak</span>";
        }
        else{
            echo "<span class='status menunggu'>Menunggu</span>";
        }
        ?>

    </td>

    <td>

        <?php if($row['status'] == 'Diterima'){ ?>

            <a href="cetak_tiket.php?id=<?= $row['id'] ?>"
               target="_blank"
               class="cetak">
                Cetak Tiket
            </a>

        <?php } else { ?>

            -

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

<?php } else { ?>

<div class="kosong">
    <h3>Belum ada booking tiket</h3>
</div>

<?php } ?>

</div>
<script>
window.addEventListener("scroll", function() {
    var navbar = document.getElementById("navbar");
    navbar.classList.toggle("scrolled", window.scrollY > 50);
});
</script>
</body>
</html>