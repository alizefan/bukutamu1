<?php
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Isi Buku Tamu</h1>
<form action="submit.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Nama" required><br>
    <textarea name="message" placeholder="Pesan"></textarea><br>
    <input type="file" name="media" accept="image/*,video/*,audio/*"><br>
    <button type="submit">Kirim</button>
</form>
</body>
</html>
