<?php include 'layout.php'; ?>

<h4>Katalog Buku</h4>

<div class="row">
<?php
$buku = $conn->query("SELECT * FROM buku ORDER BY judul");
while($b = $buku->fetch_assoc()): ?>

<div class="col-md-3">
<div class="card mb-3">
<img src="../uploads/covers/<?= $b['cover'] ?>" class="card-img-top" style="height:200px; object-fit:cover;">
<div class="card-body">
<h6><?= $b['judul'] ?></h6>
<p><?= $b['pengarang'] ?></p>
<span class="badge bg-<?= $b['stok'] > 0 ? 'success':'danger' ?>">Stok: <?= $b['stok'] ?></span>
</div>
</div>
</div>

<?php endwhile; ?>
</div>

</div>
</body>
</html>