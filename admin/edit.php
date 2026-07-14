<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM tiket WHERE id='$id'");
$row = $data->fetch_assoc();

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    
    $conn->query("
        UPDATE tiket SET
        nama_tiket='$nama',
        harga='$harga',
        deskripsi='$deskripsi'
        WHERE id='$id'
    ");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket</title>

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
        width:100%;
        display:flex;
        justify-content:center;
        margin-top:40px;
    }

    .card{
        width:600px;
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 4px 15px rgba(0,0,0,.1);
    }

    .card h2{
        text-align:center;
        margin-bottom:25px;
        color:#0077b6;
    }

    .form-group{
        margin-bottom:18px;
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:500;
        color:#333;
    }

    input,
    textarea{
        width:100%;
        padding:12px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    }

    textarea{
        resize:none;
        height:120px;
    }

    input:focus,
    textarea:focus{
        outline:none;
        border-color:#0077b6;
    }

    .gambar{
        text-align:center;
        margin-bottom:20px;
    }

    .gambar img{
        width:180px;
        border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,.15);
    }

    .btn-group{
        display:flex;
        gap:10px;
        margin-top:20px;
    }

    .btn{
        flex:1;
        padding:12px;
        border:none;
        border-radius:8px;
        cursor:pointer;
        text-decoration:none;
        text-align:center;
        font-size:14px;
        font-weight:500;
    }

    .simpan{
        background:#0077b6;
        color:white;
    }

    .simpan:hover{
        background:#023e8a;
    }

    .kembali{
        background:#6c757d;
        color:white;
    }

    .kembali:hover{
        background:#545b62;
    }

    </style>
</head>
<body>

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

    <div class="card">

        <h2>Edit Tiket</h2>

        <div class="gambar">
            <img src="../assets/img/<?= $row['gambar'] ?>" alt="Gambar Tiket">
        </div>

        <form method="POST">

            <div class="form-group">
                <label>Nama Tiket</label>
                <input type="text"
                       name="nama"
                       value="<?= $row['nama_tiket'] ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Harga Tiket</label>
                <input type="number"
                       name="harga"
                       value="<?= $row['harga'] ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" required><?= $row['deskripsi'] ?></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" name="update" class="btn simpan">
                    💾 Update Data
                </button>

                <a href="dashboard.php" class="btn kembali">
                    ← Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>