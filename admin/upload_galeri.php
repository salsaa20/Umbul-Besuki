<?php
include '../koneksi.php';

if(isset($_POST['upload'])){

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../assets/img/".$gambar);

    $conn->query("
        INSERT INTO galeri(file)
        VALUES('$gambar')
    ");

    echo "<script>
            alert('Foto berhasil diupload');
            window.location='upload_galeri.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Galeri</title>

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

.container{
    width:500px;
    margin:60px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#0077b6;
}

input[type=file]{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:20px;
}

button{
    width:100%;
    background:#0077b6;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#023e8a;
}

.kembali{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#0077b6;
    text-decoration:none;
}

</style>
</head>
<body>

<div class="container">

    <div class="card">

        <h2>Upload Foto Galeri</h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="file" name="gambar" required>

            <button type="submit" name="upload">
                Upload Foto
            </button>

        </form>

        <a href="dashboard.php" class="kembali">
            ← Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>