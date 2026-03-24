<?php
require_once 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $nohp = trim($_POST['nohp']);
    $alamat = trim($_POST['alamat']);

    // VALIDASI
    $errors = [];

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi";
    }

    if (!preg_match('/^[0-9]{10,15}$/', $nohp)) {
        $errors[] = "No HP harus angka (10-15 digit)";
    }

    if (strlen($alamat) < 5) {
        $errors[] = "Alamat minimal 5 karakter";
    }

    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
        echo "<a href='index.php'>Kembali</a>";
    } else {
        $user = new User($nama, $nohp, $alamat);
        echo $user->tampilkan();
    }
}
?>