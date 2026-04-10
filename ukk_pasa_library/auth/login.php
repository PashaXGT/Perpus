<?php
session_start();
include '../config/database.php';


$username = $_POST['username'];
$password = $_POST['password'];


$query = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");


if ($query->num_rows > 0) {
$data = $query->fetch_assoc();
$_SESSION['login'] = true;
$_SESSION['role'] = $data['role'];
$_SESSION['id_user'] = $data['id_user'];


if ($data['role'] == 'admin') {
header("Location: ../admin/dashboard.php");
} else {
header("Location: ../siswa/dashboard.php");
}
} else {
echo "<script>alert('Login gagal');window.location='../index.php';</script>";
}
?>