<?php
session_start();
include 'config/database.php';

if (isset($_POST['daftar'])) {

    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $nis    = htmlspecialchars($_POST['nis']);
    $nama   = htmlspecialchars($_POST['nama']);
    $kelas  = htmlspecialchars($_POST['kelas']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_hp  = htmlspecialchars($_POST['no_hp']);

    // CEK USERNAME
    $cekUser = $conn->query("SELECT id_user FROM users WHERE username='$username'");
    if ($cekUser->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // CEK NIS
        $cekNIS = $conn->query("SELECT id_anggota FROM anggota WHERE nis='$nis'");
        if ($cekNIS->num_rows > 0) {
            $error = "NIS sudah terdaftar!";
        } else {

            // INSERT USERS
            $conn->query("INSERT INTO users (username, password, role)
            VALUES ('$username', '$password', 'siswa')");

            $id_user = $conn->insert_id;

            // INSERT ANGGOTA
            $conn->query("INSERT INTO anggota
            (id_user, nis, nama, kelas, alamat, no_hp)
            VALUES
            ('$id_user', '$nis', '$nama', '$kelas', '$alamat', '$no_hp')");

            // AUTO LOGIN
            $_SESSION['id_user'] = $id_user;
            $_SESSION['role'] = 'siswa';

            header('Location: siswa/dashboard.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Daftar Akun Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    min-height: 100vh;
    background: linear-gradient(to bottom, #87CEFA, #B0E0E6); /* gradasi biru langit */
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
    position: relative;
    overflow: hidden;
}

/* Awan bergerak */
body::before, body::after {
    content: '';
    position: absolute;
    background: url('https://i.ibb.co/9yG0M7t/cloud.png') no-repeat;
    width: 300px;
    height: 120px;
    animation: moveClouds 60s linear infinite;
    opacity: 0.6;
}
body::after {
    top: 50px;
    left: -200px;
    width: 250px;
    height: 100px;
    animation-duration: 80s;
}
body::before {
    top: 150px;
    left: -100px;
}

@keyframes moveClouds {
    0% { transform: translateX(0); }
    100% { transform: translateX(1200px); }
}

/* Card */
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    backdrop-filter: blur(5px);
}

/* Card header */
.card-header {
    background-color: #007BFF;
    color: #fff;
    font-weight: bold;
    font-size: 1.2rem;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

/* Tombol */
.btn-primary {
    background-color: #007BFF;
    border-color: #0069d9;
    transition: all 0.3s;
}
.btn-primary:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

/* Link */
.btn-link {
    color: #007BFF;
    text-decoration: none;
}
.btn-link:hover {
    text-decoration: underline;
    color: #0056b3;
}
</style>
</head>
<body>

<div class="row justify-content-center w-100">
<div class="col-md-5">

<div class="card">
<div class="card-header text-center">Pendaftaran Akun Siswa</div>
<div class="card-body">

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post">

<div class="mb-2">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-2">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<hr>

<div class="mb-2">
<label>NIS</label>
<input type="text" name="nis" class="form-control" required>
</div>

<div class="mb-2">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-2">
<label>Kelas</label>
<input type="text" name="kelas" class="form-control">
</div>

<div class="mb-2">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<div class="mb-2">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control">
</div>

<button name="daftar" class="btn btn-primary w-100">Daftar & Login</button>

<a href="index.php" class="btn btn-link w-100 mt-2">Kembali ke Login</a>

</form>

</div>
</div>

</div>
</div>

</body>
</html>
