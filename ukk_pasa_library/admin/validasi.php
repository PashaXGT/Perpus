<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// ================= PROSES SETUJUI PINJAM =================
if (isset($_GET['approve_pinjam'])) {
    $id = $_GET['approve_pinjam'];
    $conn->query("UPDATE peminjaman
    SET status='dipinjam'
    WHERE id_peminjaman='$id'");
    header('Location: validasi.php');
    exit;
}

// ================= PROSES SETUJUI KEMBALI =================
if (isset($_GET['approve_kembali'])) {
    $id = $_GET['approve_kembali'];
    $tanggal_kembali = date('Y-m-d');

    $conn->query("INSERT INTO pengembalian
    (id_peminjaman, tanggal_kembali)
    VALUES ('$id', '$tanggal_kembali')");

    $conn->query("UPDATE peminjaman
    SET status='dikembalikan'
    WHERE id_peminjaman='$id'");

    header('Location: validasi.php');
    exit;
}

// ================= DATA REQUEST =================
$request_pinjam = $conn->query("SELECT p.id_peminjaman, a.nama, p.tanggal_pinjam, p.batas_kembali
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
WHERE p.status='request_pinjam'
ORDER BY p.id_peminjaman ASC");

$request_kembali = $conn->query("SELECT p.id_peminjaman, a.nama, p.tanggal_pinjam, p.batas_kembali
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
WHERE p.status='request_kembali'
ORDER BY p.batas_kembali ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Validasi Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #e8f0fe; /* light blue */
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background-color: #007BFF; /* biru */
}
.navbar-brand, .navbar a {
    color: #fff !important;
    font-weight: bold;
}
.card {
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    background-color: #fff;
}
.table th, .table td {
    vertical-align: middle;
}
.btn-primary {
    background-color: #007BFF;
    border-color: #0069d9;
    color: #fff;
}
.btn-primary:hover {
    background-color: #0069d9;
}
.btn-info {
    background-color: #17a2b8;
    border-color: #138496;
    color: #fff;
}
.btn-info:hover {
    background-color: #138496;
}
.card-header {
    font-weight: bold;
}
.card-header.request-pinjam {
    background-color: #007BFF;
    color: #fff;
}
.card-header.request-kembali {
    background-color: #17a2b8;
    color: #fff;
}
a.btn-secondary {
    background-color: #6c757d;
    border-color: #5a6268;
    color: #fff;
}
a.btn-secondary:hover {
    background-color: #5a6268;
    border-color: #4e555b;
}
</style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 p-3">
    <span class="navbar-brand fs-4">Admin Perpustakaan</span>
    <a href="../auth/logout.php" class="btn btn-secondary btn-sm ms-auto">Logout</a>
</nav>

<div class="container">
<h3 class="mb-3">Validasi Transaksi Siswa</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali ke Dashboard</a>

<!-- Request Peminjaman -->
<div class="card">
<div class="card-header request-pinjam">Request Peminjaman</div>
<div class="card-body p-0">
<table class="table table-hover table-bordered mb-0">
<thead class="table-light">
<tr>
<th>Nama</th>
<th>Pinjam</th>
<th>Tempo</th>
<th>Buku</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($r = $request_pinjam->fetch_assoc()): ?>
<tr>
<td><?= $r['nama'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['batas_kembali'] ?></td>
<td>
<?php
$buku = $conn->query("SELECT b.judul
FROM detail_peminjaman d
JOIN buku b ON d.id_buku=b.id_buku
WHERE d.id_peminjaman='{$r['id_peminjaman']}'");
while($b = $buku->fetch_assoc()) {
    echo "- {$b['judul']}<br>";
}
?>
</td>
<td>
<a href="validasi.php?approve_pinjam=<?= $r['id_peminjaman'] ?>"
class="btn btn-primary btn-sm"
onclick="return confirm('Setujui peminjaman ini?')">Setujui</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- Request Pengembalian -->
<div class="card">
<div class="card-header request-kembali">Request Pengembalian</div>
<div class="card-body p-0">
<table class="table table-hover table-bordered mb-0">
<thead class="table-light">
<tr>
<th>Nama</th>
<th>Pinjam</th>
<th>Tempo</th>
<th>Buku</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($r = $request_kembali->fetch_assoc()): ?>
<tr>
<td><?= $r['nama'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['batas_kembali'] ?></td>
<td>
<?php
$buku = $conn->query("SELECT b.judul
FROM detail_peminjaman d
JOIN buku b ON d.id_buku=b.id_buku
WHERE d.id_peminjaman='{$r['id_peminjaman']}'");
while($b = $buku->fetch_assoc()) {
    echo "- {$b['judul']}<br>";
}
?>
</td>
<td>
<a href="validasi.php?approve_kembali=<?= $r['id_peminjaman'] ?>"
class="btn btn-info btn-sm"
onclick="return confirm('Proses pengembalian ini?')">Proses Kembali</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>
</body>
</html>
