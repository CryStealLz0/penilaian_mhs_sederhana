<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}
require '../config/db.php';

$message = '';

if (isset($_POST['simpan'])) {
    $id_mk   = isset($_POST['id_mk']) ? $_POST['id_mk'] : '';
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks     = $_POST['sks'];

    if ($id_mk == '') {
        $sql = "INSERT INTO tb_matakuliah (kode_mk, nama_mk, sks)
                VALUES ('{$kode_mk}', '{$nama_mk}', {$sks})";
        $message = mysqli_query($conn, $sql) ? 'Data mata kuliah ditambahkan.' : 'Gagal menambah data.';
    } else {
        $sql = "UPDATE tb_matakuliah 
                SET kode_mk='{$kode_mk}', nama_mk='{$nama_mk}', sks={$sks}
                WHERE id_mk={$id_mk}";
        $message = mysqli_query($conn, $sql) ? 'Data mata kuliah diupdate.' : 'Gagal mengupdate data.';
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_matakuliah WHERE id_mk={$id_hapus}");
    header('Location: matakuliah.php');
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM tb_matakuliah WHERE id_mk={$id_edit}");
    $edit_data = mysqli_fetch_assoc($res);
}

$result = mysqli_query($conn, "SELECT * FROM tb_matakuliah ORDER BY id_mk DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kelola Mata Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Kelola Mata Kuliah</h1>
    <p><a href="dashboard.php">&laquo; Kembali ke Dashboard</a></p>

    <?php if ($message != ''): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3><?php echo $edit_data ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah'; ?></h3>
    <form method="post">
        <input type="hidden" name="id_mk" value="<?php echo $edit_data ? $edit_data['id_mk'] : ''; ?>">

        <label>Kode MK</label>
        <input type="text" name="kode_mk" required
               value="<?php echo $edit_data ? $edit_data['kode_mk'] : ''; ?>">

        <label>Nama Mata Kuliah</label>
        <input type="text" name="nama_mk" required
               value="<?php echo $edit_data ? $edit_data['nama_mk'] : ''; ?>">

        <label>SKS</label>
        <input type="number" name="sks" required
               value="<?php echo $edit_data ? $edit_data['sks'] : ''; ?>">

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <h3>Daftar Mata Kuliah</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id_mk']; ?></td>
                <td><?php echo htmlspecialchars($row['kode_mk']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_mk']); ?></td>
                <td><?php echo $row['sks']; ?></td>
                <td>
                    <a href="matakuliah.php?edit=<?php echo $row['id_mk']; ?>">Edit</a> |
                    <a href="matakuliah.php?hapus=<?php echo $row['id_mk']; ?>"
                       onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
