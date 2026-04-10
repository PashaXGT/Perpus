<?php include 'layout.php'; ?>

<?php
// =====================
// UPDATE PROFIL
// =====================
if (isset($_POST['update'])) {
    $conn->query("UPDATE anggota SET
    nama='$_POST[nama]',
    kelas='$_POST[kelas]',
    alamat='$_POST[alamat]',
    no_hp='$_POST[no_hp]'
    WHERE id_anggota='$id_anggota'");

    header('Location: profil.php');
    exit;
}

// =====================
// GANTI PASSWORD
// =====================
if (isset($_POST['ubah_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    $cek = $conn->query("SELECT password FROM users WHERE id_user='$id_user'");
    $user = $cek->fetch_assoc();

    if (password_verify($password_lama, $user['password'])) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$password_hash' WHERE id_user='$id_user'");

        echo "<script>alert('Password berhasil diubah');window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Password lama salah');window.location='profil.php';</script>";
    }
}
?>

<!-- STYLE -->
<style>
body {
    background-color: #f0f4ff;
    font-family: Arial, sans-serif;
}

.container-profil {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-top: 5px solid #007bff;
}

h4 {
    color: #007bff;
    margin-bottom: 20px;
    text-align: center;
}

hr {
    margin: 30px 0;
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
}

.btn-primary:hover {
    background-color: #0056b3;
}
</style>

<div class="container-profil">
<h4>Profil Saya</h4>

<!-- ================= FORM PROFIL ================= -->
<form method="post">
<div class="mb-2">
<label>NIS</label>
<input type="text" class="form-control" value="<?= $anggota['nis'] ?>" readonly>
</div>

<div class="mb-2">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $anggota['nama'] ?>" required>
</div>

<div class="mb-2">
<label>Kelas</label>
<input type="text" name="kelas" class="form-control" value="<?= $anggota['kelas'] ?>">
</div>

<div class="mb-2">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?= $anggota['alamat'] ?></textarea>
</div>

<div class="mb-2">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control" value="<?= $anggota['no_hp'] ?>">
</div>

<button name="update" class="btn btn-primary w-100">Update Profil</button>
</form>

<hr>

<!-- ================= FORM PASSWORD ================= -->
<h4>Ganti Password</h4>

<form method="post">
<div class="mb-2">
<label>Password Lama</label>
<input type="password" name="password_lama" class="form-control" required>
</div>

<div class="mb-2">
<label>Password Baru</label>
<input type="password" name="password_baru" class="form-control" required>
</div>

<button name="ubah_password" class="btn btn-primary w-100">
Ubah Password
</button>
</form>

</div>
</body>
</html>
