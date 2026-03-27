<?php
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $nama_belakang = $_POST['nama_belakang'];
    $phone = $_POST['phone'];
    $alamat = $_POST['alamat'];

    $user = new User($nama, $nama_belakang, $phone, $alamat);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <?php
        echo $user->tampilData();
    ?>
</div>

</body>
</html>