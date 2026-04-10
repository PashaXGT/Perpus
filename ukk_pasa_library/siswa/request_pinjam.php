<?php
include 'layout.php';

$id_anggota = $anggota['id_anggota'];

if (isset($_POST['request'])) {

    if (!isset($_POST['buku'])) {
        echo "<script>alert('Silakan pilih minimal 1 buku!');</script>";
    } else {

        $buku = $_POST['buku'];

        if (count($buku) > 3) {
            echo "<script>alert('Maksimal peminjaman hanya 3 buku!');</script>";
        } else {

            $tanggal_pinjam = date('Y-m-d');
            $batas_kembali = date('Y-m-d', strtotime('+7 days'));

            $conn->query("INSERT INTO peminjaman
            (id_anggota, tanggal_pinjam, batas_kembali, status)
            VALUES
            ('$id_anggota', '$tanggal_pinjam', '$batas_kembali', 'request_pinjam')");

            $id_peminjaman = $conn->insert_id;

            foreach ($buku as $id_buku) {
                $conn->query("INSERT INTO detail_peminjaman
                (id_peminjaman, id_buku, jumlah)
                VALUES
                ('$id_peminjaman', '$id_buku', 1)");
            }

            header('Location: pinjaman.php');
            exit;
        }
    }
}

$q = $_GET['q'] ?? '';

if ($q) {
    $qSafe = $conn->real_escape_string($q);
    $buku = $conn->query("
        SELECT * FROM buku 
        WHERE stok > 0 
        AND (judul LIKE '%$qSafe%' OR pengarang LIKE '%$qSafe%')
    ");
} else {
    $buku = $conn->query("SELECT * FROM buku WHERE stok > 0");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Request Pinjam Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f0f4ff;
    font-family: Arial, sans-serif;
}

.container-request {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-top: 5px solid #0d6efd;
}

.card {
    border: 1px solid #e0e7ff;
    transition: 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(13,110,253,0.25);
}

/* 🔵 Sticky Button */
.sticky-submit {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: white;
    padding: 15px;
    box-shadow: 0 -4px 10px rgba(0,0,0,0.1);
    text-align: center;
    z-index: 999;
}
</style>
</head>

<body class="container mt-4">

<div class="container-request">

<h4 class="text-center text-primary mb-4">
Request Peminjaman Buku (Maksimal 3 Buku)
</h4>

<form method="get" class="mb-4">
  <div class="input-group">
    <input 
      type="text" 
      name="q" 
      class="form-control" 
      placeholder="Cari judul buku atau penulis..."
      value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
    >
    <button class="btn btn-outline-primary">Cari</button>
  </div>
</form>

<form method="post" id="formPinjam">

<div class="row">
<?php if($buku->num_rows == 0): ?>
  <div class="col-12">
    <div class="alert alert-warning text-center">
      Buku tidak ditemukan
    </div>
  </div>
<?php endif; ?>

<?php while($b = $buku->fetch_assoc()): 
  $cover = $b['cover'] ? "../uploads/covers/".$b['cover'] : "../assets/no-book.png";
?>
  <div class="col-md-3 mb-4">
    <div class="card h-100">
      <img src="<?= $cover ?>" class="card-img-top" style="height:200px; object-fit:cover;">
      <div class="card-body text-center">
        <h6 class="fw-bold text-primary">
          <?= htmlspecialchars($b['judul']) ?>
        </h6>
        <p>Stok: <strong><?= $b['stok'] ?></strong></p>

        <div class="form-check d-flex justify-content-center">
          <input class="form-check-input buku-checkbox me-2" 
                 type="checkbox" 
                 name="buku[]" 
                 value="<?= $b['id_buku'] ?>">
          <label class="form-check-label">Pilih</label>
        </div>

      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>

<!-- 🔵 Sticky Button -->
<div class="sticky-submit">
    <button name="request" class="btn btn-primary px-5">
        Ajukan Pinjaman
    </button>
</div>

</form>
</div>

<!-- 🔵 Script Batas 3 Checkbox -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll('.buku-checkbox');
    const max = 3;

    checkboxes.forEach(chk => {
        chk.addEventListener('change', function() {
            const checked = document.querySelectorAll('.buku-checkbox:checked');

            if (checked.length >= max) {
                checkboxes.forEach(box => {
                    if (!box.checked) {
                        box.disabled = true;
                    }
                });
            } else {
                checkboxes.forEach(box => {
                    box.disabled = false;
                });
            }
        });
    });
});
</script>

</body>
</html>
