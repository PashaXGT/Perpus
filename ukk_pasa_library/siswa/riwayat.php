<?php include 'layout.php'; ?>

<?php
$id_anggota = $anggota['id_anggota'];
?>

<style>
body {
    background-color: #f0f4ff;
    font-family: Arial, sans-serif;
}

.container-riwayat {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-top: 5px solid #0d6efd;
}

h4 {
    color: #0d6efd;
    text-align: center;
    margin-bottom: 25px;
}

.table th {
    background-color: #0d6efd;
    color: white;
    text-align: center;
}

.table td {
    text-align: center;
    vertical-align: middle;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: #f5f8ff;
}

.badge-denda {
    background-color: #dc3545;
}

.badge-nodenda {
    background-color: #198754;
}
</style>

<div class="container-riwayat">

<h4>Riwayat Pengembalian</h4>

<table class="table table-bordered table-striped">
<tr>
<th>Buku</th>
<th>Tanggal Kembali</th>
<th>Denda</th>
</tr>

<?php
$data = $conn->query("SELECT b.judul, g.tanggal_kembali, g.denda
FROM pengembalian g
JOIN peminjaman p ON g.id_peminjaman=p.id_peminjaman
JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
JOIN buku b ON d.id_buku=b.id_buku
WHERE p.id_anggota='$id_anggota'");

while($r = $data->fetch_assoc()):
?>
<tr>
<td><?= $r['judul'] ?></td>
<td><?= $r['tanggal_kembali'] ?></td>
<td>
    <?php if($r['denda'] > 0): ?>
        <span class="badge badge-denda">
            Rp<?= number_format($r['denda']) ?>
        </span>
    <?php else: ?>
        <span class="badge badge-nodenda">
            Rp0
        </span>
    <?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
