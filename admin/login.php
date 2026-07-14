<?php
session_start();
include '../koneksi.php';

$pesan = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // username dan password admin
    if($username == "admin" && $password == "admin123"){

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit();

    }else{
        $pesan = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#00b4d8,#0077b6);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    width:400px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    color:#0077b6;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#0077b6;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#023e8a;
}

.error{
    background:#f8d7da;
    color:#721c24;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

</style>
</head>
<body>

<div class="box">

    <h2>Login Admin</h2>

    <?php if($pesan!=""){ ?>
        <div class="error"><?= $pesan ?></div>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username Admin"
               required>

        <input type="password"
               name="password"
               placeholder="Password Admin"
               required>

        <button name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>