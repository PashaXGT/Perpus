<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

$mulai = $_GET['mulai'] ?? '';
$akhir = $_GET['akhir'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}
h3 {
    margin-bottom: 20px;
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.nav-tabs .nav-link.active {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 10px 10px 0 0;
}
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #f9f9f9;
}
.table th {
    background-color: #e9ecef;
}
.btn-primary {
    background-color: #0d6efd;
    border: none;
}
.btn-primary:hover {
    background-color: #0b5ed7;
}
.btn-success {
    background-color: #198754;
    border: none;
}
.btn-success:hover {
    background-color: #157347;
}
.form-control:focus {
    box-shadow: none;
    border-color: #0d6efd;
}
</style>
</head>
<body>

<div class="container mt-4">
<h3>📊 Modul Laporan Perpustakaan</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali ke Dashboard</a>

<!-- Filter Tanggal -->
<div class="card p-3 mb-4">
<form method="get" class="row g-3 align-items-center">
<div class="col-md-4">
<input type="date" name="mulai" class="form-control" value="<?= $mulai ?>" required>
</div>
<div class="col-md-4">
<input type="date" name="akhir" class="form-control" value="<?= $akhir ?>" required>
</div>
<div class="col-md-4 d-grid">
<button class="btn btn-primary">Tampilkan</button>
</div>
</form>
<?php if($mulai && $akhir): ?>
  <a href="cetak_laporan.php?mulai=<?= $mulai ?>&akhir=<?= $akhir ?>"
     target="_blank"
     class="btn btn-success mt-3">
    🖨️ Cetak Laporan
  </a>
<?php endif; ?>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-bs-toggle="tab" href="#top">Top Peminjam</a>
</li>
<li class="nav-item">
<a class="nav-link" data-bs-toggle="tab" href="#favorit">Buku Terfavorit</a>
</li>
<li class="nav-item">
<a class="nav-link" data-bs-toggle="tab" href="#denda">Keterlambatan & Denda</a>
</li>
<li class="nav-item">
<a class="nav-link" data-bs-toggle="tab" href="#transaksi">Transaksi</a>
</li>
</ul>

<div class="tab-content">

<!-- TOP PEMINJAM -->
<div class="tab-pane fade show active" id="top">
<?php
$where = "";
if ($mulai && $akhir) {
    $where = "WHERE p.tanggal_pinjam BETWEEN '$mulai' AND '$akhir'";
}

$data = $conn->query("SELECT a.nama, COUNT(p.id_peminjaman) total
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
$where
GROUP BY a.id_anggota
ORDER BY total DESC
LIMIT 10"
);
?>

<div class="card p-3 mb-4">
<canvas id="chartPinjam" height="100"></canvas>
</div>

<div class="card p-3">
<table class="table table-striped table-bordered mb-0">
<thead>
<tr><th>Nama</th><th>Total Pinjam</th></tr>
</thead>
<tbody>
<?php while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['nama']) ?></td>
<td><?= $r['total'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- BUKU FAVORIT -->
<div class="tab-pane fade" id="favorit">
<?php
$data = $conn->query("SELECT b.judul, COUNT(d.id_buku) total
FROM detail_peminjaman d
JOIN buku b ON d.id_buku=b.id_buku
JOIN peminjaman p ON d.id_peminjaman=p.id_peminjaman
$where
GROUP BY b.id_buku
ORDER BY total DESC
LIMIT 10");
?>
<div class="card p-3">
<table class="table table-striped table-bordered mb-0">
<thead>
<tr><th>Judul Buku</th><th>Dipinjam</th></tr>
</thead>
<tbody>
<?php while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['judul']) ?></td>
<td><?= $r['total'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- DENDA -->
<div class="tab-pane fade" id="denda">
<?php
$data = $conn->query("SELECT a.nama, p.batas_kembali, k.tanggal_kembali, k.denda
FROM pengembalian k
JOIN peminjaman p ON k.id_peminjaman=p.id_peminjaman
JOIN anggota a ON p.id_anggota=a.id_anggota
$where
ORDER BY k.denda DESC");
?>
<div class="card p-3">
<table class="table table-striped table-bordered mb-0">
<thead>
<tr>
<th>Nama</th>
<th>Tempo</th>
<th>Kembali</th>
<th>Denda</th>
</tr>
</thead>
<tbody>
<?php while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['nama']) ?></td>
<td><?= $r['batas_kembali'] ?></td>
<td><?= $r['tanggal_kembali'] ?></td>
<td>Rp <?= number_format($r['denda'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- TRANSAKSI -->
<div class="tab-pane fade" id="transaksi">
<?php
$data = $conn->query("SELECT p.id_peminjaman, a.nama, p.tanggal_pinjam, p.status
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
$where
ORDER BY p.tanggal_pinjam DESC");
?>
<div class="card p-3">
<table class="table table-striped table-bordered mb-0">
<thead>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= $r['id_peminjaman'] ?></td>
<td><?= htmlspecialchars($r['nama']) ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const ctx = document.getElementById('chartPinjam');
<?php
// ambil data chart
$chart = $conn->query("SELECT a.nama, COUNT(*) total
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
$where
GROUP BY a.id_anggota
LIMIT 5");
$labels = [];
$totals = [];
while($c = $chart->fetch_assoc()){
    $labels[] = $c['nama'];
    $totals[] = $c['total'];
}
?>
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Total Pinjam',
            data: <?= json_encode($totals) ?>,
            backgroundColor: 'rgba(13,110,253,0.7)',
            borderColor: 'rgba(13,110,253,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive:true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        scales: {
            y: { beginAtZero: true, stepSize: 1 }
        }
    }
});
</script>

</body>
</html>
