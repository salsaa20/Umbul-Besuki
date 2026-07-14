<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!isset($_SESSION['user'])) {
    header("Location: login.php?id=$id");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM tiket WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Tiket tidak ditemukan");
}

$tiket = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#e3f2fd;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .box{
            background:white;
            padding:25px;
            width:360px;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
            text-align:center;
        }

        .box img.tiket{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:10px;
        }

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
    box-sizing:border-box;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#0077b6;
    color:white;
    cursor:pointer;
    font-family:'Poppins',sans-serif;
    font-size:15px;
    font-weight:500;
    transition:0.3s;
}

button:hover{
    background:#023e8a;
}

.harga{
    color:#0077b6;
    font-weight:bold;
    margin:10px 0;
    font-size:20px;
}

.total{
    color:green;
    font-size:18px;
    font-weight:bold;
    margin-top:15px;
}

.qris img{
    width:220px;
    margin-top:10px;
}
</style>
</head>
<body>

<div class="box">

    <h2>Checkout Tiket</h2>

    <img src="assets/img/<?= $tiket['gambar'] ?>" class="tiket">

    <h3><?= $tiket['nama_tiket'] ?></h3>

    <div class="harga">
        Rp <?= number_format($tiket['harga']) ?>
    </div>

<?php if(!isset($_POST['hitung'])) { ?>

<!-- HITUNG TOTAL -->
<form method="POST">

    <input type="date"
           name="tanggal_kunjungan"
           min="<?= date('Y-m-d') ?>"
           required>

    <input type="number"
           name="qty"
           min="1"
           value="1"
           required>

    <button name="hitung" class="btn">
        Hitung Total
    </button>

</form>

<?php } ?>

<?php
if(isset($_POST['hitung'])) {

    $tanggal = $_POST['tanggal_kunjungan'];
    $qty = intval($_POST['qty']);

    $total = $qty * $tiket['harga'];
?>

    <div class="total">
        Total Bayar:
        Rp <?= number_format($total) ?>
    </div>

    <div class="qris">
        <p>Scan QRIS berikut:</p>

        <img src="assets/img/qris.png">
    </div>

    <!-- FORM PESAN -->
    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="qty" value="<?= $qty ?>">
        <input type="hidden" name="total" value="<?= $total ?>">
        <input type="hidden"
            name="tanggal_kunjungan"
            value="<?= $tanggal ?>">

        <input type="file"
               name="bukti"
               required>

        <button name="pesan" class="btn">
            Pesan
        </button>

    </form>

<?php } ?>

<?php
if(isset($_POST['pesan'])) {

    $qty = $_POST['qty'];
    $total = $_POST['total'];

    // upload bukti
    $bukti = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file($tmp, "assets/img/" . $bukti);

    // simpan booking
    $user_id = $_SESSION['user_id'];
    $tiket_id = $tiket['id'];
    $tanggal = $_POST['tanggal_kunjungan'];

    $conn->query("
    INSERT INTO booking
    (user_id, tiket_id, tanggal_kunjungan, qty, total, bukti)
    VALUES
    ('$user_id','$tiket_id','$tanggal','$qty','$total','$bukti')
    ");

    header("Location: booking.php");
    exit();

}
?>

</div>

</body>
</html>