<?php
// hasil_nilai.php
require 'config/db.php';

$npm  = isset($_GET['npm']) ? $_GET['npm'] : '';
$nama = isset($_GET['nama']) ? $_GET['nama'] : '';
$mk   = isset($_GET['mk']) ? $_GET['mk'] : '';

// Query dasar join 3 tabel
$sql = "
SELECT 
  m.npm,
  m.nama,
  m.prodi,
  k.kode_mk,
  k.nama_mk,
  n.jumlah_hadir,
  n.nilai_tugas,
  n.nilai_uts,
  n.nilai_uas,
  n.nilai_akhir,
  n.grade
FROM tb_nilai n
JOIN tb_mahasiswa m ON n.id_mhs = m.id_mhs
JOIN tb_matakuliah k ON n.id_mk = k.id_mk
WHERE 1=1
";

// Tambahkan filter kalau diisi
if ($npm != '') {
    $sql .= " AND m.npm LIKE '%" . mysqli_real_escape_string($conn, $npm) . "%'";
}
if ($nama != '') {
    $sql .= " AND m.nama LIKE '%" . mysqli_real_escape_string($conn, $nama) . "%'";
}
if ($mk != '') {
    $sql .= " AND k.nama_mk LIKE '%" . mysqli_real_escape_string($conn, $mk) . "%'";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasil Pencarian Nilai</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Hasil Pencarian Nilai</h1>
    <p><a href="index.php">&laquo; Kembali ke Pencarian</a></p>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>NPM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Kode MK</th>
                <th>Mata Kuliah</th>
                <th>Kehadiran</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Nilai Akhir</th>
                <th>Grade</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['npm']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['prodi']); ?></td>
                    <td><?php echo htmlspecialchars($row['kode_mk']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_mk']); ?></td>
                    <td><?php echo (int)$row['jumlah_hadir']; ?>/12</td>
                    <td><?php echo $row['nilai_tugas']; ?></td>
                    <td><?php echo $row['nilai_uts']; ?></td>
                    <td><?php echo $row['nilai_uas']; ?></td>
                    <td><?php echo $row['nilai_akhir']; ?></td>
                    <td><?php echo $row['grade']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada data nilai yang cocok dengan pencarian.</p>
    <?php endif; ?>
</div>
</body>
</html>
