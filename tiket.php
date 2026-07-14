<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Tiket</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #e3f2fd;
        }

/* NAVBAR */
nav{
    position: fixed;
    width:100%;
    top:0;
    left:0;
    background: rgba(0,0,0,0.3);
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:0.3s;
    z-index:999;
    box-sizing:border-box;
}

nav.scrolled{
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

        /* CONTAINER */
        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 20px;
        }

        /* CARD */
        .card {
            background: white;
            width: 280px;
            margin: 15px;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .card h3 {
            margin: 10px 0;
        }

        .harga {
            font-size: 18px;
            font-weight: bold;
            color: #0077b6;
            margin: 8px 0;
        }

        .desc {
            font-size: 14px;
            color: #555;
            min-height: 40px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 15px;
            background: #0077b6;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn:hover {
            background: #023e8a;
        }

        /* PESAN KOSONG */
        .kosong {
            text-align: center;
            margin-top: 50px;
            color: #555;
        }

        .judul-tiket{
        text-align:center;
        color:#0077b6;
        margin-top:120px;
        margin-bottom:30px;
        font-size:38px;
        font-weight:700;
        }

</style>

</head>
<body>

<!-- NAVBAR -->
<nav>

    <div class="logo">
        <h2>Umbul Besuki</h2>
    </div>

    <div class="menu">

        <a href="index.php">Home</a>
        <a href="tiket.php">Tiket</a>
        <a href="galeri.php">Galeri</a>

        <?php if(isset($_SESSION['user'])) { ?>

            <a href="booking.php">Booking</a>

            <span class="user">
                👋 <?= $_SESSION['user']; ?>
            </span>

            <a href="logout.php" class="logout">Logout</a>

        <?php } else { ?>

            <a href="login.php" class="login">Login</a>

        <?php } ?>

    </div>

</nav>

<h2 class="judul-tiket">
    🎫 Daftar Tiket
</h2>

<div class="container">

<?php
$data = $conn->query("SELECT * FROM tiket");

if ($data && $data->num_rows > 0) {
    while ($row = $data->fetch_assoc()) {

        $gambar = !empty($row['gambar'])
                    ? $row['gambar']
                    : 'default.jpg';
?>

<div class="card">

    <img src="assets/img/<?= $gambar ?>" alt="gambar tiket">

    <h3><?= htmlspecialchars($row['nama_tiket']) ?></h3>

    <div class="harga">
        Rp <?= number_format($row['harga']) ?>
    </div>

    <div class="desc">
        <?= htmlspecialchars($row['deskripsi']) ?>
    </div>

    <a href="checkout.php?id=<?= $row['id'] ?>" class="btn">
    Pesan Tiket
    </a>

</div>

<?php
    }
} else {
    echo "<p class='kosong'>Data tiket belum tersedia</p>";
}
?>

<script>
window.addEventListener("scroll", function() {
    var navbar = document.querySelector("nav");
    navbar.classList.toggle("scrolled", window.scrollY > 50);
});
</script>

</body>
</html>