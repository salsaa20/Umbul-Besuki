<?php
session_start();
include 'koneksi.php';

$pesan = "";
$tipe = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];

            header("Location: index.php");
            exit();

        } else {

            $pesan = "Password salah!";
            $tipe = "error";

        }

    } else {

        $pesan = "Username tidak ditemukan!";
        $tipe = "error";

    }

}

    } else {

        $pesan = "Username tidak ditemukan!";
        $tipe = "error";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Umbul Besuki</title>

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

        .register-link{
            margin-top:18px;
            text-align:center;
            font-size:14px;
        }

        .register-link a{
            color:#0077b6;
            text-decoration:none;
            font-weight:600;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

    </style>

</head>
<body>

<div class="box">

    <div class="logo">
        <h1>Umbul Besuki</h1>
        <p>Silakan login ke akun anda</p>
    </div>

    <?php if(!empty($pesan)) { ?>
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
            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" name="login">
            Login Sekarang
        </button>

    </form>

    <div class="register-link">
        Belum punya akun?
        <a href="register.php">
            Daftar disini
        </a>
    </div>

</div>

</body>
</html>