<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
header('Location: ../index.php');
exit;
}

// ================= SIMPAN PEMINJAMAN =================
if (isset($_POST['simpan'])) {

$id_anggota = $_POST['id_anggota'];
$buku = $_POST['buku']; // array buku

$tanggal_pinjam = date('Y-m-d');
$batas_kembali = date('Y-m-d', strtotime('+7 days'));

// Insert peminjaman
$conn->query("INSERT INTO peminjaman
(id_anggota, tanggal_pinjam, batas_kembali, status)
VALUES
('$id_anggota', '$tanggal_pinjam', '$batas_kembali', 'dipinjam')");

$id_peminjaman = $conn->insert_id;

// Insert detail
foreach ($buku as $id_buku) {
$conn->query("INSERT INTO detail_peminjaman
(id_peminjaman, id_buku, jumlah)
VALUES
('$id_peminjaman', '$id_buku', 1)");
}
}

// ================= DATA =================
$anggota = $conn->query("SELECT * FROM anggota ORDER BY nama");
$buku = $conn->query("SELECT * FROM buku WHERE stok > 0");

$peminjaman = $conn->query("SELECT p.*, a.nama
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
WHERE p.status='dipinjam'
ORDER BY p.id_peminjaman DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Peminjaman Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Peminjaman Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<div class="card mb-3">
<div class="card-body">

<form method="post">

<div class="mb-2">
<label>Anggota</label>
<select name="id_anggota" class="form-control" required>
<option value="">-- Pilih Anggota --</option>
<?php while($a = $anggota->fetch_assoc()): ?>
<option value="<?= $a['id_anggota'] ?>"><?= $a['nama'] ?> (<?= $a['nis'] ?>)</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-2">
<label>Pilih Buku</label>
<?php while($b = $buku->fetch_assoc()): ?>
<div class="form-check">
<input type="checkbox" name="buku[]" value="<?= $b['id_buku'] ?>" class="form-check-input">
<label class="form-check-label">
<?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)
</label>
</div>
<?php endwhile; ?>
</div>

<button name="simpan" class="btn btn-primary">Simpan Peminjaman</button>

</form>
</div>
</div>

<table class="table table-bordered">
<tr>
<th>Nama</th>
<th>Tanggal Pinjam</th>
<th>Batas Kembali</th>
<th>Status</th>
</tr>

<?php while($p = $peminjaman->fetch_assoc()): ?>
<tr>
<td><?= $p['nama'] ?></td>
<td><?= $p['tanggal_pinjam'] ?></td>
<td><?= $p['batas_kembali'] ?></td>
<td><?= $p['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>