<?php
include '../config/database.php';

$mulai = $_GET['mulai'];
$akhir = $_GET['akhir'];

$data = $conn->query("SELECT a.nama, p.tanggal_pinjam, p.status
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
WHERE p.tanggal_pinjam BETWEEN '$mulai' AND '$akhir'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Cetak Laporan</title>
</head>
<body onload="window.print()">

<h3>Laporan Transaksi Perpustakaan</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>
<p>Periode: <?= $mulai ?> s/d <?= $akhir ?></p>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>Nama</th>
<th>Tanggal</th>
<th>Status</th>
</tr>

<?php while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= $r['nama'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>