<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $link = $_POST['link'];

    $conn->query("
    INSERT INTO artikel(judul,link)
    VALUES('$judul','$link')
    ");

    header("Location: artikel.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
<title>Tambah Artikel</title>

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

.container{
width:90%;
max-width:700px;
margin:40px auto;
}

.card{
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
}

h2{
color:#023e8a;
margin-bottom:20px;
}

label{
display:block;
margin-bottom:8px;
font-weight:500;
}

input{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
margin-bottom:20px;
}

button{
background:#0077b6;
color:white;
border:none;
padding:12px 20px;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#023e8a;
}

</style>

</head>
<body>

<nav>
<h2>Admin Umbul Besuki</h2>
</nav>

<div class="container">

<div class="card">

<h2>Tambah Artikel</h2>

<form method="POST">

<label>Judul Artikel</label> <input type="text" name="judul" required>

<label>Link Artikel</label> <input type="url" name="link" required>

<button type="submit" name="simpan">
Simpan Artikel
</button>

</form>

</div>

</div>

</body>
</html>
