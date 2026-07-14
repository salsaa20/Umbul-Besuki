<?php
session_start();
include 'koneksi.php';

$pesan = "";
$tipe = "";

if (isset($_POST['daftar'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // validasi password
    if ($password != $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama!";
        $tipe = "error";

    } else {

        // cek username
        $stmt = $conn->prepare("
        SELECT *
        FROM users
        WHERE username=? OR email=?
        ");

$stmt->bind_param("ss", $username, $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $pesan = "Username atau email sudah digunakan!";
            $tipe = "error";

        } else {

            // hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // simpan user
           $stmt = $conn->prepare("
           INSERT INTO users(username,email,password)
           VALUES(?,?,?)
           ");

           $stmt->bind_param(
           "sss",
           $username,
           $email,
           $hash
           );
            $stmt->execute();

            $pesan = "Pendaftaran berhasil!";
            $tipe = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Umbul Besuki</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background: linear-gradient(135deg,#00b4d8,#0077b6);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            width:380px;
            background:white;
            padding:35px;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .logo{
            text-align:center;
            margin-bottom:25px;
        }

        .logo h1{
            color:#0077b6;
            font-size:30px;
        }

        .logo p{
            color:#777;
            font-size:14px;
        }

        .pesan{
            padding:12px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
        }

        .success{
            background:#d4edda;
            color:#155724;
        }

        .error{
            background:#ffd6d6;
            color:#c00000;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-group label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            color:#444;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            outline:none;
            transition:0.3s;
            font-size:14px;
        }

        .input-group input:focus{
            border-color:#0077b6;
            box-shadow:0 0 5px rgba(0,119,182,0.4);
        }

        button{
            width:100%;
            padding:13px;
            border:none;
            border-radius:10px;
            background:#0077b6;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
            font-weight:500;
        }

        button:hover{
            background:#023e8a;
        }

        .login-link{
            margin-top:18px;
            text-align:center;
            font-size:14px;
        }

        .login-link a{
            color:#0077b6;
            text-decoration:none;
            font-weight:600;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

    </style>

</head>
<body>

<div class="box">

    <div class="logo">
        <h1>Umbul Besuki</h1>
        <p>Buat akun terlebih dahulu</p>
    </div>

    <?php if($pesan != "") { ?>
        <div class="pesan <?= $tipe ?>">
            <?= $pesan ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >
        </div>

        <div class="input-group">

        <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Masukkan email"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="input-group">
            <label>Konfirmasi Password</label>

            <input
                type="password"
                name="konfirmasi"
                placeholder="Ulangi password"
                required
            >
        </div>

        <button name="daftar">
            Daftar Sekarang
        </button>

    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="login.php">
            Login disini
        </a>
    </div>

</div>

</body>
</html>