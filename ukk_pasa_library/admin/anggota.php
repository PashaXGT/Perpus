<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// =====================
// SIMPAN
// =====================
if (isset($_POST['simpan'])) {
    $conn->query("INSERT INTO anggota
    (id_user, nis, nama, kelas, alamat, no_hp)
    VALUES (
    '$_POST[id_user]',
    '$_POST[nis]',
    '$_POST[nama]',
    '$_POST[kelas]',
    '$_POST[alamat]',
    '$_POST[no_hp]'
    )");
    header("Location: anggota.php");
    exit;
}

// =====================
// UPDATE
// =====================
if (isset($_POST['update'])) {
    $conn->query("UPDATE anggota SET
    id_user='$_POST[id_user]',
    nis='$_POST[nis]',
    nama='$_POST[nama]',
    kelas='$_POST[kelas]',
    alamat='$_POST[alamat]',
    no_hp='$_POST[no_hp]'
    WHERE id_anggota='$_POST[id_anggota]'");
    header("Location: anggota.php");
    exit;
}

// =====================
// HAPUS
// =====================
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $cek = $conn->query("SELECT id_anggota FROM peminjaman WHERE id_anggota=$id");

    if ($cek->num_rows > 0) {
        echo "<script>alert('Data anggota tidak bisa dihapus karena masih memiliki peminjaman!'); window.location='anggota.php';</script>";
    } else {
        $conn->query("DELETE FROM anggota WHERE id_anggota=$id");
        echo "<script>alert('Data anggota berhasil dihapus'); window.location='anggota.php';</script>";
    }
}

// =====================
// EDIT DATA
// =====================
$edit = null;
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM anggota WHERE id_anggota='$_GET[edit]'")->fetch_assoc();
}

// =====================
// DATA UNTUK TABEL
// =====================
$data = $conn->query("SELECT a.*, u.username
FROM anggota a
JOIN users u ON a.id_user=u.id_user
ORDER BY a.id_anggota DESC");

$users = $conn->query("SELECT * FROM users WHERE role='siswa'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Anggota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f0f2f5;
}
.card {
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.table th, .table td {
    vertical-align: middle;
}
.btn-sm {
    padding: 0.25rem 0.5rem;
}
.form-control {
    border-radius: 5px;
}
</style>
</head>
<body class="container mt-4">

<h3 class="mb-3">👥 Kelola Anggota</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali ke Dashboard</a>

<!-- FORM TAMBAH / EDIT -->
<div class="card mb-4">
<div class="card-body">
<form method="post" class="row g-3">
    <input type="hidden" name="id_anggota" value="<?= $edit['id_anggota'] ?? '' ?>">

    <div class="col-md-3">
        <label class="form-label">User Siswa</label>
        <select name="id_user" class="form-control" required>
            <option value="">-- Pilih User --</option>
            <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?= $u['id_user'] ?>" <?= ($edit && $edit['id_user']==$u['id_user'])?'selected':'' ?>>
                <?= $u['username'] ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">NIS</label>
        <input name="nis" class="form-control" placeholder="NIS" required value="<?= $edit['nis'] ?? '' ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" placeholder="Nama" required value="<?= $edit['nama'] ?? '' ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Kelas</label>
        <input name="kelas" class="form-control" placeholder="Kelas" value="<?= $edit['kelas'] ?? '' ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">No HP</label>
        <input name="no_hp" class="form-control" placeholder="No HP" value="<?= $edit['no_hp'] ?? '' ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Alamat</label>
        <input name="alamat" class="form-control" placeholder="Alamat" value="<?= $edit['alamat'] ?? '' ?>">
    </div>

    <div class="col-md-6 d-flex gap-2 mt-2">
        <button name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-<?= $edit ? 'warning' : 'primary' ?> flex-fill">
            <?= $edit ? 'Update' : 'Tambah' ?>
        </button>
        <?php if($edit): ?>
        <a href="anggota.php" class="btn btn-secondary flex-fill">Batal</a>
        <?php endif; ?>
    </div>
</form>
</div>
</div>

<!-- TABEL ANGGOTA -->
<div class="card">
<div class="card-body p-0">
<table class="table table-hover table-bordered mb-0">
<thead class="table-light">
<tr>
<th>Username</th>
<th>NIS</th>
<th>Nama</th>
<th>Kelas</th>
<th>No HP</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($a = $data->fetch_assoc()): ?>
<tr>
<td><?= $a['username'] ?></td>
<td><?= $a['nis'] ?></td>
<td><?= $a['nama'] ?></td>
<td><?= $a['kelas'] ?></td>
<td><?= $a['no_hp'] ?></td>
<td><?= $a['alamat'] ?></td>
<td>
<a href="anggota.php?edit=<?= $a['id_anggota'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="anggota.php?hapus=<?= $a['id_anggota'] ?>" onclick="return confirm('Hapus anggota ini?')" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</body>
</html>
