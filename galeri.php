<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Galeri Umbul Besuki</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#e3f2fd;
        }

        /* NAVBAR */
        nav{
            position:fixed;
            width:100%;
            top:0;
            left:0;
            background:rgba(0,0,0,0.3);
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            transition:0.3s;
            z-index:999;
        }

        nav.scrolled{
            background:rgba(0,0,0,0.9);
        }

        .logo h2{
            color:white;
        }

        .menu{
            display:flex;
            align-items:center;
        }

        nav a{
            color:white;
            margin-left:20px;
            text-decoration:none;
            font-weight:500;
        }

        nav a:hover{
            color:#00b4d8;
        }

        .login{
            background:#00b4d8;
            padding:8px 16px;
            border-radius:8px;
        }

        .logout{
            background:red;
            padding:8px 16px;
            border-radius:8px;
        }

        .user{
            color:white;
            margin-left:20px;
        }

        h1{
            text-align:center;
            margin-top:100px;
            margin-bottom:30px;
            color:#0077b6;
        }

        .container{
            display:flex;
            justify-content:center;
            flex-wrap:wrap;
            padding:20px;
        }

        .card{
            background:white;
            margin:15px;
            padding:10px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card img{
            width:280px;
            height:200px;
            object-fit:cover;
            border-radius:10px;
        }

.judul-galeri{
    text-align:center;
    color:#0077b6;
    margin-top:20px;
    margin-bottom:20px;
    font-size:32px;
    font-weight:700;
}

.artikel{
    width:90%;
    max-width:1200px;
    margin:30px auto 50px;
}

.artikel h2{
    text-align:center;
    color:#0077b6;
    margin-bottom:25px;
}

.artikel-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}

.artikel-card{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;
}

.artikel-card:hover{
    transform:translateY(-5px);
}

.artikel-card h3{
    color:#023e8a;
    margin-bottom:15px;
    line-height:1.5;
}

.artikel-card a{
    display:inline-block;
    margin-top:10px;
    color:#0077b6;
    text-decoration:none;
    font-weight:600;
}

.artikel-card a:hover{
    color:#023e8a;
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

<h1>Wisata Umbul Besuki</h1>

<section class="artikel">

<h2>📰 Artikel Wisata Umbul Besuki</h2>

<div class="artikel-list">

<?php
$artikel = $conn->query("
SELECT * FROM artikel
ORDER BY id DESC
");

while($a = $artikel->fetch_assoc()){
?>

<div class="artikel-card">

    <h3><?= $a['judul'] ?></h3>

    <a href="<?= $a['link'] ?>" target="_blank">
        Baca Selengkapnya →
    </a>

</div>

<?php } ?>

</div>

</section>

<h2 class="judul-galeri">
📸 Galeri Umbul Besuki
</h2>

<!-- GALERI -->
<div class="container">

<?php
$data = $conn->query("SELECT * FROM galeri");

while($row = $data->fetch_assoc()){
?>

<div class="card">
    <img src="assets/img/<?= $row['file'] ?>">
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