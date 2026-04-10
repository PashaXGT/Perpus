<?php
// =============================
// SESSION & KONEKSI
// =============================
session_start();
include '../config/database.php';

// CEK ROLE ADMIN
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// =============================
// SIMPAN BUKU
// =============================
if (isset($_POST['simpan'])) {

    $coverName = '';

    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            die('Format cover tidak diizinkan!');
        }

        $coverName = uniqid() . '.' . $ext;
        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            '../uploads/covers/' . $coverName
        );
    }

    $conn->query("
        INSERT INTO buku (isbn, judul, pengarang, penerbit, tahun, stok, cover)
        VALUES (
            '$_POST[isbn]',
            '$_POST[judul]',
            '$_POST[pengarang]',
            '$_POST[penerbit]',
            '$_POST[tahun]',
            '$_POST[stok]',
            '$coverName'
        )
    ");

    header("Location: buku.php");
    exit;
}

// =============================
// UPDATE BUKU
// =============================
if (isset($_POST['update'])) {

    $id = $_POST['id_buku'];

    $old = $conn->query("
        SELECT cover FROM buku WHERE id_buku='$id'
    ")->fetch_assoc();

    $coverName = $old['cover'];

    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            die('Format cover tidak diizinkan!');
        }

        if ($coverName && file_exists('../uploads/covers/' . $coverName)) {
            unlink('../uploads/covers/' . $coverName);
        }

        $coverName = uniqid() . '.' . $ext;
        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            '../uploads/covers/' . $coverName
        );
    }

    $conn->query("
        UPDATE buku SET
            isbn='$_POST[isbn]',
            judul='$_POST[judul]',
            pengarang='$_POST[pengarang]',
            penerbit='$_POST[penerbit]',
            tahun='$_POST[tahun]',
            stok='$_POST[stok]',
            cover='$coverName'
        WHERE id_buku='$id'
    ");

    header("Location: buku.php");
    exit;
}

// =============================
// HAPUS BUKU
// =============================
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    // CEK RIWAYAT PEMINJAMAN
    $cek = $conn->query("
        SELECT d.id_buku
        FROM detail_peminjaman d
        JOIN peminjaman p ON d.id_peminjaman = p.id_peminjaman
        WHERE d.id_buku = '$id'
    ");

    if ($cek->num_rows > 0) {
        echo "<script>
            alert('Buku tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
            window.location='buku.php';
        </script>";
        exit;
    }

    // HAPUS COVER
    $old = $conn->query("
        SELECT cover FROM buku WHERE id_buku='$id'
    ")->fetch_assoc();

    if ($old['cover'] && file_exists('../uploads/covers/' . $old['cover'])) {
        unlink('../uploads/covers/' . $old['cover']);
    }

    // HAPUS DATA
    $conn->query("DELETE FROM buku WHERE id_buku='$id'");

    echo "<script>
        alert('Buku berhasil dihapus');
        window.location='buku.php';
    </script>";
}

// =============================
// DATA EDIT & LIST
// =============================
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("
        SELECT * FROM buku WHERE id_buku='$id'
    ")->fetch_assoc();
}

$data = $conn->query("
    SELECT 
        b.*,

        -- Cek apakah buku sedang dipinjam
        IF (
            EXISTS (
                SELECT 1
                FROM detail_peminjaman dp
                JOIN peminjaman p 
                    ON p.id_peminjaman = dp.id_peminjaman
                WHERE dp.id_buku = b.id_buku
                AND p.status = 'dipinjam'
            ),
            'Dipinjam',
            'Tersedia'
        ) AS status_buku,

        -- Ambil nama peminjam (jika ada)
        (
            SELECT a.nama
            FROM detail_peminjaman dp
            JOIN peminjaman p 
                ON p.id_peminjaman = dp.id_peminjaman
            JOIN anggota a 
                ON a.id_anggota = p.id_anggota
            WHERE dp.id_buku = b.id_buku
            AND p.status = 'dipinjam'
            LIMIT 1
        ) AS nama_peminjam

    FROM buku b
    ORDER BY b.id_buku DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .img-thumb { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; }
        table th, table td { vertical-align: middle; }
        .btn-sm { padding: 0.25rem 0.5rem; }
    </style>
</head>
<body class="container mt-4">

<h3 class="mb-3">📚 Kelola Buku</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali</a>

<!-- FORM -->
<div class="card mb-4">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="id_buku" value="<?= $edit['id_buku'] ?? '' ?>">

            <div class="col-md-3">
                <input name="isbn" class="form-control" placeholder="ISBN" required value="<?= $edit['isbn'] ?? '' ?>">
            </div>

            <div class="col-md-3">
                <input name="judul" class="form-control" placeholder="Judul" required value="<?= $edit['judul'] ?? '' ?>">
            </div>

            <div class="col-md-3">
                <input name="pengarang" class="form-control" placeholder="Pengarang" value="<?= $edit['pengarang'] ?? '' ?>">
            </div>

            <div class="col-md-3">
                <input name="penerbit" class="form-control" placeholder="Penerbit" value="<?= $edit['penerbit'] ?? '' ?>">
            </div>

            <div class="col-md-2">
                <input name="tahun" class="form-control" placeholder="Tahun" value="<?= $edit['tahun'] ?? '' ?>">
            </div>

            <div class="col-md-2">
                <input name="stok" class="form-control" placeholder="Stok" required value="<?= $edit['stok'] ?? '' ?>">
            </div>

            <div class="col-md-3">
                <input type="file" name="cover" class="form-control" accept="image/*">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button name="<?= $edit ? 'update' : 'simpan' ?>"
                        class="btn btn-<?= $edit ? 'warning' : 'primary' ?> flex-fill">
                    <?= $edit ? 'Update' : 'Tambah' ?>
                </button>

                <?php if ($edit): ?>
                    <a href="buku.php" class="btn btn-secondary flex-fill">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- TABEL -->
<table class="table table-bordered">
<tr>
    <th>Cover</th>
    <th>ISBN</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Stok</th>
    <th>Aksi</th>
    <th>Status</th>
</tr>

<?php while($b = $data->fetch_assoc()): ?>
<tr>
    
<td>
        <?php if($b['cover']): ?>
            <img src="../uploads/covers/<?= $b['cover'] ?>" class="img-thumbnail" style="width:60px">
        <?php else: ?>
            <span class="text-muted">No Cover</span>
        <?php endif; ?>
    </td>
<td><?= $b['isbn'] ?></td>
<td><?= $b['judul'] ?></td>
<td><?= $b['pengarang'] ?></td>
<td><?= $b['stok'] ?></td>
<td>
<a href="buku.php?edit=<?= $b['id_buku'] ?>" class="btn btn-warning btn-sm">Edit</a>
<?php if ($b['status_buku'] == 'Dipinjam'): ?>
    <button class="btn btn-danger btn-sm" disabled>
        Hapus
    </button>
<?php else: ?>
    <a href="buku.php?hapus=<?= $b['id_buku'] ?>"
       onclick="return confirm('Yakin hapus buku ini?')"
       class="btn btn-danger btn-sm">
       Hapus
    </a>
<?php endif; ?>
</td>
<td>
    <?php if ($b['status_buku'] == 'Dipinjam'): ?>
        <span class="badge bg-danger">Dipinjam</span>
        <br>
        <small class="text-muted">
            oleh <?= $b['nama_peminjam'] ?? '-' ?>
        </small>
    <?php else: ?>
        <span class="badge bg-success">Tersedia</span>
    <?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>