<!DOCTYPE html>
<html>
<head>
    <title>Form Tailwind</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow-lg w-96">
    <h2 class="text-xl font-bold mb-4 text-center">Form Input</h2>

    <form method="POST" action="proses.php" class="space-y-4">
        <input type="text" name="nama" placeholder="Nama"
            class="w-full p-2 border rounded-lg"
            required minlength="3">

        <input type="text" name="nohp" placeholder="No HP"
            class="w-full p-2 border rounded-lg"
            required pattern="[0-9]{10,15}">

        <textarea name="alamat" placeholder="Alamat"
            class="w-full p-2 border rounded-lg"
            required minlength="5"></textarea>

        <button type="submit"
            class="w-full bg-blue-500 text-white p-2 rounded-lg hover:bg-blue-600">
            Submit
        </button>
    </form>
</div>

</body>
</html>