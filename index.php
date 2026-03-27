<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Sederhana</title>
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
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #3498db;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            display: block;
            margin: 10px auto;
        }
    </style>
</head>
<body>

<div class="container">
    <form method="POST" action="proses.php">
        <input type="text" name="nama" placeholder="Nama Depan" required>
        <input type="text" name="nama_belakang" placeholder="Nama Belakang" required>
        <input type="text" name="phone" placeholder="No HP" required>
        <textarea name="alamat" placeholder="Alamat" required></textarea>
        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>