<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}
require '../config/db.php';

$message = '';

// ambil data mahasiswa & mk untuk dropdown
$mhs_res = mysqli_query($conn, "SELECT * FROM tb_mahasiswa ORDER BY nama ASC");
$mk_res  = mysqli_query($conn, "SELECT * FROM tb_matakuliah ORDER BY nama_mk ASC");

// proses simpan nilai
if (isset($_POST['simpan'])) {
    $id_nilai      = isset($_POST['id_nilai']) ? $_POST['id_nilai'] : '';
    $id_mhs        = $_POST['id_mhs'];
    $id_mk         = $_POST['id_mk'];
    $jumlah_hadir  = $_POST['jumlah_hadir'];
    $nilai_tugas   = $_POST['nilai_tugas'];
    $nilai_uts     = $_POST['nilai_uts'];
    $nilai_uas     = $_POST['nilai_uas'];

    // aturan penilaian
    $grade = 'E';
    $nilai_akhir = 0;

    // cek kosong
    if (
        $jumlah_hadir === '' || $nilai_tugas === '' ||
        $nilai_uts === ''    || $nilai_uas === ''
    ) {
        $grade = 'E';
        $nilai_akhir = 0;
    } elseif ($jumlah_hadir < 10) {
        // kurang dari 10 pertemuan dari 12 -> E
        $grade = 'E';
        $nilai_akhir = 0;
    } else {
        // hitung nilai kehadiran (0-100)
        $nilai_kehadiran = ($jumlah_hadir / 12) * 100;

        // hitung nilai akhir
        $nilai_akhir =
            (0.1 * $nilai_kehadiran) +
            (0.2 * $nilai_tugas) +
            (0.3 * $nilai_uts) +
            (0.4 * $nilai_uas);

        // tentukan grade
        if ($nilai_akhir >= 80) {
            $grade = 'A';
        } elseif ($nilai_akhir >= 70) {
            $grade = 'B';
        } elseif ($nilai_akhir >= 60) {
            $grade = 'C';
        } elseif ($nilai_akhir >= 50) {
            $grade = 'D';
        } else {
            $grade = 'E';
        }
    }

    if ($id_nilai == '') {
        // insert
        $sql = "INSERT INTO tb_nilai 
            (id_mhs, id_mk, jumlah_hadir, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, grade)
            VALUES
            ({$id_mhs}, {$id_mk}, {$jumlah_hadir}, {$nilai_tugas}, {$nilai_uts}, {$nilai_uas}, {$nilai_akhir}, '{$grade}')";
        $message = mysqli_query($conn, $sql) ? 'Data nilai ditambahkan.' : 'Gagal menambah data.';
    } else {
        // update
        $sql = "UPDATE tb_nilai SET
                id_mhs={$id_mhs},
                id_mk={$id_mk},
                jumlah_hadir={$jumlah_hadir},
                nilai_tugas={$nilai_tugas},
                nilai_uts={$nilai_uts},
                nilai_uas={$nilai_uas},
                nilai_akhir={$nilai_akhir},
                grade='{$grade}'
                WHERE id_nilai={$id_nilai}";
        $message = mysqli_query($conn, $sql) ? 'Data nilai diupdate.' : 'Gagal mengupdate data.';
    }
}

// hapus
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_nilai WHERE id_nilai={$id_hapus}");
    header('Location: nilai.php');
    exit;
}

// edit (ambil data)
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM tb_nilai WHERE id_nilai={$id_edit}");
    $edit_data = mysqli_fetch_assoc($res);
}

// list nilai
$sql_list = "
SELECT n.*, m.npm, m.nama, k.nama_mk
FROM tb_nilai n
JOIN tb_mahasiswa m ON n.id_mhs = m.id_mhs
JOIN tb_matakuliah k ON n.id_mk = k.id_mk
ORDER BY n.id_nilai DESC
";
$list_res = mysqli_query($conn, $sql_list);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Input & Kelola Nilai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Input & Kelola Nilai</h1>
    <p><a href="dashboard.php">&laquo; Kembali ke Dashboard</a></p>

    <?php if ($message != ''): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3><?php echo $edit_data ? 'Edit Nilai' : 'Input Nilai Baru'; ?></h3>
    <form method="post">
        <input type="hidden" name="id_nilai" value="<?php echo $edit_data ? $edit_data['id_nilai'] : ''; ?>">

        <label>Mahasiswa</label>
        <select name="id_mhs" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php
            // ulangi query mahasiswa (karena sebelumnya sudah dibaca)
            $mhs_res2 = mysqli_query($conn, "SELECT * FROM tb_mahasiswa ORDER BY nama ASC");
            while ($m = mysqli_fetch_assoc($mhs_res2)):
                $selected = $edit_data && $edit_data['id_mhs'] == $m['id_mhs'] ? 'selected' : '';
            ?>
                <option value="<?php echo $m['id_mhs']; ?>" <?php echo $selected; ?>>
                    <?php echo $m['npm'] . ' - ' . $m['nama']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Mata Kuliah</label>
        <select name="id_mk" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <?php
            $mk_res2 = mysqli_query($conn, "SELECT * FROM tb_matakuliah ORDER BY nama_mk ASC");
            while ($k = mysqli_fetch_assoc($mk_res2)):
                $selected = $edit_data && $edit_data['id_mk'] == $k['id_mk'] ? 'selected' : '';
            ?>
                <option value="<?php echo $k['id_mk']; ?>" <?php echo $selected; ?>>
                    <?php echo $k['kode_mk'] . ' - ' . $k['nama_mk']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Jumlah Hadir (0 - 12)</label>
        <input type="number" name="jumlah_hadir" min="0" max="12" required
               value="<?php echo $edit_data ? $edit_data['jumlah_hadir'] : ''; ?>">

        <label>Nilai Tugas (0 - 100)</label>
        <input type="number" name="nilai_tugas" min="0" max="100" required
               value="<?php echo $edit_data ? $edit_data['nilai_tugas'] : ''; ?>">

        <label>Nilai UTS (0 - 100)</label>
        <input type="number" name="nilai_uts" min="0" max="100" required
               value="<?php echo $edit_data ? $edit_data['nilai_uts'] : ''; ?>">

        <label>Nilai UAS (0 - 100)</label>
        <input type="number" name="nilai_uas" min="0" max="100" required
               value="<?php echo $edit_data ? $edit_data['nilai_uas'] : ''; ?>">

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <h3>Daftar Nilai</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Mahasiswa</th>
            <th>Mata Kuliah</th>
            <th>Hadir</th>
            <th>Tugas</th>
            <th>UTS</th>
            <th>UAS</th>
            <th>Nilai Akhir</th>
            <th>Grade</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($list_res)): ?>
            <tr>
                <td><?php echo $row['id_nilai']; ?></td>
                <td><?php echo $row['npm'] . ' - ' . $row['nama']; ?></td>
                <td><?php echo $row['nama_mk']; ?></td>
                <td><?php echo $row['jumlah_hadir']; ?>/12</td>
                <td><?php echo $row['nilai_tugas']; ?></td>
                <td><?php echo $row['nilai_uts']; ?></td>
                <td><?php echo $row['nilai_uas']; ?></td>
                <td><?php echo $row['nilai_akhir']; ?></td>
                <td><?php echo $row['grade']; ?></td>
                <td>
                    <a href="nilai.php?edit=<?php echo $row['id_nilai']; ?>">Edit</a> |
                    <a href="nilai.php?hapus=<?php echo $row['id_nilai']; ?>"
                       onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
