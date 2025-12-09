<?php
// admin/mahasiswa_form.php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}
require '../config/db.php';

$message = '';
$id_mhs = '';
$npm = '';
$nama = '';
$prodi = '';

// Kalau ada ?id= berarti edit
if (isset($_GET['id'])) {
    $id_mhs = (int) $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE id_mhs={$id_mhs}");
    if ($row = mysqli_fetch_assoc($res)) {
        $npm  = $row['npm'];
        $nama = $row['nama'];
        $prodi = $row['prodi'];
    }
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mhs = $_POST['id_mhs'];
    $npm    = $_POST['npm'];
    $nama   = $_POST['nama'];
    $prodi  = $_POST['prodi'];

    if ($id_mhs == '') {
        // INSERT
        $sql = "INSERT INTO tb_mahasiswa (npm, nama, prodi)
                VALUES ('{$npm}', '{$nama}', '{$prodi}')";
        if (mysqli_query($conn, $sql)) {
            // balik ke daftar mahasiswa
            header('Location: mahasiswa.php');
            exit;
        } else {
            $message = 'Gagal menambah data.';
        }
    } else {
        // UPDATE
        $sql = "UPDATE tb_mahasiswa 
                SET npm='{$npm}', nama='{$nama}', prodi='{$prodi}'
                WHERE id_mhs={$id_mhs}";
        if (mysqli_query($conn, $sql)) {
            header('Location: mahasiswa.php');
            exit;
        } else {
            $message = 'Gagal mengupdate data.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $id_mhs ? 'Edit Mahasiswa' : 'Tambah Mahasiswa'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1><?php echo $id_mhs ? 'Edit Mahasiswa' : 'Tambah Mahasiswa'; ?></h1>
    <p><a href="mahasiswa.php">&laquo; Kembali ke Daftar Mahasiswa</a></p>

    <?php if ($message != ''): ?>
        <div class="alert alert-error"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id_mhs" value="<?php echo htmlspecialchars($id_mhs); ?>">

        <label>NPM</label>
        <input type="text" name="npm" required value="<?php echo htmlspecialchars($npm); ?>">

        <label>Nama</label>
        <input type="text" name="nama" required value="<?php echo htmlspecialchars($nama); ?>">

        <label>Prodi</label>
        <input type="text" name="prodi" required value="<?php echo htmlspecialchars($prodi); ?>">

        <input type="submit" value="Simpan">
    </form>
</div>
</body>
</html>
