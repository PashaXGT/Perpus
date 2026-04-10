<?php 
include 'layout.php';
?>

<?php
$id_anggota = $anggota['id_anggota'];
?>

<!-- Style tema biru-putih -->
<style>
body {
    background-color: #f0f4ff; /* putih kebiruan */
    font-family: Arial, sans-serif;
}

.container-pinjaman {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background-color: #ffffff; /* putih */
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-top: 5px solid #007bff; /* garis biru */
}

h4 {
    color: #007bff;
    margin-bottom: 20px;
    text-align: center;
}

.btn-success {
    background-color: #007bff;
    border-color: #007bff;
}

.btn-success:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}

.table th {
    background-color: #007bff;
    color: white;
    text-align: center;
}

.table td {
    vertical-align: middle;
    text-align: center;
}
</style>

<div class="container-pinjaman">
<h4>Pinjaman Saya</h4>
<a href="request_pinjam.php" class="btn btn-success mb-3">Ajukan Peminjaman</a>

<table class="table table-bordered table-striped">
<tr>
<th>Buku</th>
<th>Pinjam</th>
<th>Tempo</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$data = $conn->query("SELECT p.id_peminjaman, b.judul, p.tanggal_pinjam, p.batas_kembali, p.status
FROM peminjaman p
JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
JOIN buku b ON d.id_buku=b.id_buku
WHERE p.id_anggota='$id_anggota'");

while($r = $data->fetch_assoc()): ?>
<tr>
<td><?= $r['judul'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['batas_kembali'] ?></td>
<td><?= $r['status'] ?></td>
<td>
<?php if($r['status'] == 'dipinjam'): ?>
<a href="request_kembali.php?id=<?= $r['id_peminjaman'] ?>"
class="btn btn-warning btn-sm"
onclick="return confirm('Ajukan pengembalian?')">Request Kembali</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
