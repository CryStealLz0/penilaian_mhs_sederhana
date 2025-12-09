<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}

require '../config/db.php';

// hitung jumlah data
$jml_mhs = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tb_mahasiswa"))[0];
$jml_mk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tb_matakuliah"))[0];
$jml_nilai = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tb_nilai"))[0];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, Admin.</p>

    <p>
        <strong>Jumlah Mahasiswa:</strong> <?php echo $jml_mhs; ?><br>
        <strong>Jumlah Mata Kuliah:</strong> <?php echo $jml_mk; ?><br>
        <strong>Jumlah Data Nilai:</strong> <?php echo $jml_nilai; ?>
    </p>

    <hr>

    <h3>Menu</h3>
    <ul>
        <li><a href="mahasiswa.php">Kelola Mahasiswa</a></li>
        <li><a href="matakuliah.php">Kelola Mata Kuliah</a></li>
        <li><a href="nilai.php">Input & Kelola Nilai</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
</body>
</html>
