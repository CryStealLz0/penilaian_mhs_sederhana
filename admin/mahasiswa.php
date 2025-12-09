<?php
// admin/mahasiswa.php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}
require '../config/db.php';

// Hapus data kalau ada parameter ?hapus=
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_mahasiswa WHERE id_mhs={$id_hapus}");
    header('Location: mahasiswa.php');
    exit;
}

// Ambil semua data mahasiswa
$result = mysqli_query($conn, "SELECT * FROM tb_mahasiswa ORDER BY id_mhs DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Daftar Mahasiswa</h1>
    <p><a href="dashboard.php">&laquo; Kembali ke Dashboard</a></p>

    <p>
        <a href="mahasiswa_form.php">+ Tambah Mahasiswa</a>
    </p>

    <h3>List Mahasiswa</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>NPM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id_mhs']; ?></td>
                <td><?php echo htmlspecialchars($row['npm']); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['prodi']); ?></td>
                <td>
                    <a href="mahasiswa_form.php?id=<?php echo $row['id_mhs']; ?>">Edit</a> |
                    <a href="mahasiswa.php?hapus=<?php echo $row['id_mhs']; ?>"
                       onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
