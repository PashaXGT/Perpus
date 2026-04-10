<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// =====================
// TAMBAH USER
// =====================
if (isset($_POST['simpan'])) {
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$conn->query("INSERT INTO users (username, password, role)
VALUES ('$username', '$password', '$role')");
}

// =====================
// UPDATE USER
// =====================
if (isset($_POST['update'])) {
$id = $_POST['id_user'];
$username = $_POST['username'];
$role = $_POST['role'];

if (!empty($_POST['password'])) {
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$conn->query("UPDATE users SET
username='$username',
password='$password',
role='$role'
WHERE id_user='$id'");
} else {
$conn->query("UPDATE users SET
username='$username',
role='$role'
WHERE id_user='$id'");
}
}

// =====================
// HAPUS USER
// =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $cek = $conn->query("SELECT * FROM anggota WHERE id_user='$id'");
    if ($cek->num_rows > 0) {
        echo "<script>
            alert('User masih terdaftar sebagai anggota!');
            location='user.php';
        </script>";
    } else {
        $conn->query("DELETE FROM users WHERE id_user='$id'");
        header("location:user.php");
    }
}

// =====================
// AMBIL DATA EDIT
// =====================
$edit = null;
if (isset($_GET['edit'])) {
$edit = $conn->query("SELECT * FROM users WHERE id_user='$_GET[edit]'")->fetch_assoc();
}

$data = $conn->query("SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f0f8ff; /* light blue-ish */
    font-family: 'Segoe UI', sans-serif;
    color: #000;
}

.navbar {
    background-color: #007BFF; /* biru bootstrap */
}

.navbar-brand, .navbar a {
    color: #fff !important;
    font-weight: bold;
}

.card {
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    background-color: #fff;
    color: #000;
}

.table th, .table td {
    vertical-align: middle;
}

.btn-primary {
    background-color: #007BFF;
    border-color: #0069d9;
}

.btn-primary:hover {
    background-color: #0069d9;
}

.btn-warning {
    background-color: #17a2b8; /* cyan-ish */
    border-color: #138496;
    color: #fff;
}

.btn-warning:hover {
    background-color: #138496;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #c82333;
    color: #fff;
}

.badge-role-admin {
    background-color: #007BFF;
    color: #fff;
}

.badge-role-siswa {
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
    <span class="navbar-brand fs-4">Admin Panel</span>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container">

<h3 class="mb-3">👤 Kelola Users</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali ke Dashboard</a>

<!-- FORM TAMBAH / EDIT -->
<div class="card mb-4">
<div class="card-body">
<form method="post" class="row g-3">
    <input type="hidden" name="id_user" value="<?= $edit['id_user'] ?? '' ?>">

    <div class="col-md-4">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Username" required
        value="<?= $edit['username'] ?? '' ?>">
    </div>

    <div class="col-md-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti">
    </div>

    <div class="col-md-4">
        <label class="form-label">Role</label>
        <select name="role" class="form-control">
            <option value="admin" <?= ($edit && $edit['role']=='admin')?'selected':'' ?>>Admin</option>
            <option value="siswa" <?= ($edit && $edit['role']=='siswa')?'selected':'' ?>>Siswa</option>
        </select>
    </div>

    <div class="col-12 d-flex gap-2 mt-2">
        <button name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-<?= $edit ? 'warning' : 'primary' ?> flex-fill">
            <?= $edit ? 'Update' : 'Tambah' ?>
        </button>
        <?php if($edit): ?>
        <a href="user.php" class="btn btn-secondary flex-fill">Batal</a>
        <?php endif; ?>
    </div>
</form>
</div>
</div>

<!-- TABEL USERS -->
<div class="card">
<div class="card-body p-0">
<table class="table table-hover table-bordered mb-0">
<thead class="table-primary">
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Dibuat</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($u = $data->fetch_assoc()): ?>
<tr>
<td><?= $u['id_user'] ?></td>
<td><?= $u['username'] ?></td>
<td>
<span class="badge <?= $u['role']=='admin'?'badge-role-admin':'badge-role-siswa' ?>">
<?= $u['role'] ?>
</span>
</td>
<td><?= $u['created_at'] ?></td>
<td>
<a href="user.php?edit=<?= $u['id_user'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="user.php?hapus=<?= $u['id_user'] ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-danger btn-sm">Hapus</a>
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