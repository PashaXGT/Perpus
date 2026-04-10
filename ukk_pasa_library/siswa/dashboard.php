<?php include 'layout.php'; ?>

<?php
$id_anggota = $anggota['id_anggota'];

// Hitung total peminjaman
$total_pinjam = $conn->query("SELECT COUNT(*) total FROM peminjaman WHERE id_anggota='$id_anggota'")->fetch_assoc()['total'];

// Hitung yang sedang dipinjam
$aktif = $conn->query("SELECT COUNT(*) total FROM peminjaman WHERE id_anggota='$id_anggota' AND status='dipinjam'")->fetch_assoc()['total'];

// Hitung total denda
$total_denda = $conn->query("SELECT SUM(denda) total FROM pengembalian g JOIN peminjaman p ON g.id_peminjaman=p.id_peminjaman WHERE p.id_anggota='$id_anggota'")->fetch_assoc()['total'];
?>

<style>
/* Tema biru & putih */
body {
    background: #e6f0ff;
    font-family: 'Segoe UI', sans-serif;
    padding-bottom: 50px; /* biar ga ketutup running text */
}

/* Card dashboard */
.card {
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h2 {
    font-weight: bold;
}

.text-bg-primary {
    background-color: #007BFF !important;
    color: #fff !important;
}

.text-bg-warning {
    background-color: #00BFFF !important;
    color: #fff !important;
}

.text-bg-danger {
    background-color: #1E90FF !important;
    color: #fff !important;
}

/* Tabel modern */
.table {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.table th {
    background-color: #007BFF;
    color: #fff;
}

.table td, .table th {
    vertical-align: middle;
    text-align: center;
}

/* Cover buku */
.book-cover {
    width: 60px;
    height: 90px;
    object-fit: cover;
    border-radius: 5px;
    transition: transform 0.3s;
}

.book-cover:hover {
    transform: scale(1.2);
}

/* Badge status */
.badge-status {
    padding: 0.5em 0.75em;
    font-size: 0.9em;
    border-radius: 10px;
    color: #fff;
}

.badge-dipinjam { background-color: #007BFF; }
.badge-dikembalikan { background-color: #00BFFF; }
.badge-terlambat { background-color: #1E90FF; }

/* RUNNING TEXT */
.running-text {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #007BFF;
    color: #fff;
    overflow: hidden;
    white-space: nowrap;
    padding: 8px 0;
    font-weight: bold;
    z-index: 9999;
    text-align: center;
}

.running-text span {
    display: inline-block;
    padding-left: 100%;
    animation: berjalan 18s linear infinite;
}

@keyframes berjalan {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}

.running-text a {
    color: #fff;
    text-decoration: none;
}

.running-text a:hover {
    text-decoration: underline;
}
</style>

<div class="container mt-4">

<!-- Dashboard Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-bg-primary text-center p-3">
            <h5>Total Peminjaman</h5>
            <h2><?= $total_pinjam ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-warning text-center p-3">
            <h5>Sedang Dipinjam</h5>
            <h2><?= $aktif ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-danger text-center p-3">
            <h5>Total Denda</h5>
            <h2>Rp<?= number_format($total_denda ?? 0,0,',','.') ?></h2>
        </div>
    </div>
</div>

<!-- Tabel Pinjaman Aktif -->
<h5 class="mb-3">📚 Pinjaman Aktif</h5>
<table class="table table-hover">
<tr>
<th>Cover</th>
<th>Buku</th>
<th>Pinjam</th>
<th>Tempo</th>
<th>Status</th>
</tr>

<?php
$data = $conn->query("SELECT b.judul, b.cover, p.tanggal_pinjam, p.batas_kembali, p.status
FROM peminjaman p
JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
JOIN buku b ON d.id_buku=b.id_buku
WHERE p.id_anggota='$id_anggota' AND p.status='dipinjam'");

while($r = $data->fetch_assoc()): ?>
<tr>
<td>
<?php if(!empty($r['cover'])): ?>
<img src="../uploads/covers/<?= $r['cover'] ?>" class="book-cover" alt="Cover Buku">
<?php else: ?>
<span class="text-muted">No Cover</span>
<?php endif; ?>
</td>
<td><?= $r['judul'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['batas_kembali'] ?></td>
<td>
<span class="badge-status badge-dipinjam"><?= ucfirst($r['status']) ?></span>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>

<!-- RUNNING TEXT BOTTOM -->
<div class="running-text">
    <span>
        🌐 <a href="https://www.smkn1lemahsugih.sch.id" target="_blank">https://www.smkn1lemahsugih.sch.id</a>
        &nbsp;&nbsp; | &nbsp;&nbsp;
        💟 <a href="https://www.instagram.com/mpasha1945" target="_blank">https://www.instagram.com/mpasha1945</a>
    </span>
</div>
