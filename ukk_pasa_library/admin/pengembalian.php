<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
header('Location: ../index.php');
exit;
}

// ================= PROSES KEMBALI =================
if (isset($_GET['kembali'])) {

$id = $_GET['kembali'];
$tanggal_kembali = date('Y-m-d');

// Insert pengembalian (trigger hitung denda & tambah stok berjalan)
$conn->query("INSERT INTO pengembalian
(id_peminjaman, tanggal_kembali)
VALUES
('$id', '$tanggal_kembali')");

// Update status peminjaman
$conn->query("UPDATE peminjaman
SET status='dikembalikan'
WHERE id_peminjaman='$id'");
}

// ================= DATA =================
$data = $conn->query("SELECT p.*, a.nama
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
WHERE p.status='dipinjam'
ORDER BY p.batas_kembali ASC");

$riwayat = $conn->query("SELECT g.*, a.nama
FROM pengembalian g
JOIN peminjaman p ON g.id_peminjaman=p.id_peminjaman
JOIN anggota a ON p.id_anggota=a.id_anggota
ORDER BY g.id_pengembalian DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pengembalian Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Pengembalian Buku</h3>

<h5>Daftar Dipinjam</h5>
<table class="table table-bordered">
<tr>
<th>Nama</th>
<th>Pinjam</th>
<th>Tempo</th>
<th>Aksi</th>
</tr>

<?php while($p = $data->fetch_assoc()): ?>
<tr>
<td><?= $p['nama'] ?></td>
<td><?= $p['tanggal_pinjam'] ?></td>
<td><?= $p['batas_kembali'] ?></td>
<td>
<a href="pengembalian.php?kembali=<?= $p['id_peminjaman'] ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Konfirmasi pengembalian?')">Kembalikan</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<h5>Riwayat Pengembalian</h5>
<table class="table table-bordered">
<tr>
<th>Nama</th>
<th>Tanggal Kembali</th>
<th>Denda</th>
</tr>

<?php while($r = $riwayat->fetch_assoc()): ?>
<tr>
<td><?= $r['nama'] ?></td>
<td><?= $r['tanggal_kembali'] ?></td>
<td>Rp<?= number_format($r['denda']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>
</body>
</html>