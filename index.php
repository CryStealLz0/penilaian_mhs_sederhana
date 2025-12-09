<?php
// index.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cek Nilai Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Cek Nilai Mahasiswa</h1>
    <p>Silakan isi salah satu atau beberapa kolom di bawah untuk mencari nilai.</p>

    <form action="hasil_nilai.php" method="get">
        <label for="npm">NPM</label>
        <input type="text" name="npm" id="npm" placeholder="Contoh: 20123456">

        <label for="nama">Nama Mahasiswa</label>
        <input type="text" name="nama" id="nama" placeholder="Contoh: Budi">

        <label for="mk">Mata Kuliah</label>
        <input type="text" name="mk" id="mk" placeholder="Contoh: Pemrograman Web">

        <input type="submit" value="Cari Nilai">
    </form>

    <hr>

    <p><a href="admin/login.php">Login Admin</a></p>
</div>
</body>
</html>
