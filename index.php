<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Umbul Besuki</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

/* NAVBAR */
html{
    scroll-behavior:smooth;
}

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

.dropdown{
    position: relative;
    display: inline-block;
}

.dropdown-content{
    display: none;
    position: absolute;
    top: 35px;
    left: 0;
    background: white;
    min-width: 170px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,.2);
    overflow: hidden;
    z-index: 1000;
}

.dropdown-content.show{
    display: block;
}

.dropdown-content a{
    display: block;
    color: #333;
    margin: 0;
    padding: 12px 15px;
    text-decoration: none;
    text-align: left;
}

.dropdown-content a:hover{
    background: #f1f1f1;
    color: #0077b6;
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

        /* HERO */
        .hero {
            height: 100vh;
            background: url('assets/img/umbul.png') center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: 700;
        }

        .hero p {
            font-size: 20px;
        }

        /* ABOUT */
        .about {
            padding: 60px 20px;
            text-align: center;
        }

        .about h2 {
            margin-bottom: 20px;
        }

        /* FASILITAS */
        .fasilitas {
            background: #f5f5f5;
            padding: 60px 20px;
            text-align: center;
        }

        .fasilitas-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            width: 250px;
            margin: 15px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* REVIEW */
.review {
    padding: 60px 20px;
    text-align: center;
}

.review-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
}

.review-card {
    width: 250px;
    margin: 15px;
    padding: 20px;
    background: #f5f5f5;
    border-radius: 10px;
}

/* MAP */
.map {
    padding: 60px 20px;
    text-align: center;
}

        /* FOOTER */
        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 20px;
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

<div class="dropdown">
    <a href="#" id="infoBtn">
        ▼ <span style="font-size:12px;">Informasi</span>
    </a>

    <div class="dropdown-content" id="infoMenu">
        <a href="#tentang">Tentang</a>
        <a href="#fasilitas">Fasilitas</a>
        <a href="#review">Review</a>
        <a href="#lokasi">Lokasi</a>
    </div>
</div>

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

<!-- HERO -->
<div class="hero">
    <div>
        <h1>Umbul Besuki</h1>
        <p>Wisata Air Alami yang Segar & Menenangkan</p>
    </div>
</div>

<!-- ABOUT -->
<div class="about" id="tentang">
    <h2>Tentang Umbul Besuki</h2>
    <p>
        Umbul Besuki merupakan salah satu permata wisata alam di Kabupaten Klaten, Jawa Tengah, yang menawarkan kesegaran mata air alami di tengah nuansa pedesaan yang asri. Berbeda dengan umbul-umbul lain yang mungkin lebih ramai dengan wahana modern, Umbul Besuki mengusung konsep sederhana namun memikat: kolam pemandian alami dikelilingi pepohonan jati belanda rindang, sawah hijau, sungai kecil, dan perbukitan yang menenangkan. Airnya berwarna bening hijau tosca, berasal langsung dari sumber mata air pegunungan yang kaya mineral, memberikan efek relaksasi bagi kulit dan jiwa. Dengan luas kawasan sekitar 1,5 hektar, tempat ini ideal untuk keluarga, pasangan, atau kelompok yang mencari pelarian dari hiruk-pikuk kota. Sejak dibuka untuk umum pada 2019, Umbul Besuki telah menjadi alternatif favorit bagi pengunjung yang ingin menikmati keindahan alam tanpa keramaian berlebih, terutama setelah kesuksesan tetangganya, Umbul Ponggok. Udara sejuk sepanjang tahun, sekitar 24-26°C, membuat kunjungan di sini terasa seperti terapi alam gratis. Tak heran jika wisatawan dari Solo, Yogyakarta, bahkan Jakarta, rela menempuh perjalanan untuk merasakan keajaiban airnya yang konstan mengalir, menjaga kejernihan hingga kedalaman 1,7 meter terlihat jelas.
    </p>
</div>

<!-- FASILITAS -->
<div class="fasilitas" id="fasilitas">
    <h2>Fasilitas</h2>

    <div class="fasilitas-container">
        <div class="card">
            <h3>Kolam Alami</h3>
            <p>Air jernih langsung dari sumber mata air.</p>
        </div>

        <div class="card">
            <h3>Area Santai</h3>
            <p>Tempat duduk nyaman untuk keluarga.</p>
        </div>

        <div class="card">
            <h3>Spot Foto</h3>
            <p>Tempat instagramable dengan pemandangan alam.</p>
        </div>
    </div>
</div>

<!-- REVIEW -->
<div class="review" id="review">
    <h2>Review Pengunjung</h2>

    <div class="review-container">

        <div class="review-card">
            <h3>⭐⭐⭐⭐⭐</h3>
            <p>"Airnya jernih banget, segar! Tempatnya juga bersih."</p>
            <b>- Andi</b>
        </div>

        <div class="review-card">
            <h3>⭐⭐⭐⭐</h3>
            <p>"Cocok buat liburan keluarga, suasananya tenang."</p>
            <b>- Siti</b>
        </div>

        <div class="review-card">
            <h3>⭐⭐⭐⭐⭐</h3>
            <p>"Spot fotonya bagus, airnya dingin alami!"</p>
            <b>- Budi</b>
        </div>

    </div>
</div>

<!-- MAP -->
<div class="map" id="lokasi">
    <h2>Lokasi Umbul Besuki</h2>

    <iframe 
        src="https://www.google.com/maps?q=Umbul%20Besuki%20Klaten&output=embed"
        width="100%" 
        height="400" 
        style="border:0;">
    </iframe>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 Umbul Besuki</p>
</footer>

<!-- SCRIPT SCROLL -->
<script>
window.addEventListener("scroll", function() {
    var navbar = document.getElementById("navbar");
    navbar.classList.toggle("scrolled", window.scrollY > 50);
});

const btn = document.getElementById("infoBtn");
const menu = document.getElementById("infoMenu");

btn.addEventListener("click", function(e){
    e.preventDefault();
    menu.classList.toggle("show");
});

document.addEventListener("click", function(e){
    if (!e.target.closest(".dropdown")) {
        menu.classList.remove("show");
    }
});
</script>

</body>
</html>
