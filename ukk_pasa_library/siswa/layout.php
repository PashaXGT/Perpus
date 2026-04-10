<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header('Location: ../index.php');
    exit;
}

$id_user = $_SESSION['id_user'];
$anggota = $conn->query("SELECT * FROM anggota WHERE id_user='$id_user'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f0f4ff;
    font-family: Arial, sans-serif;
}

/* Navbar */
.navbar {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.navbar-brand {
    font-weight: bold;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Logo */
.logo-mini {
    width: 32px;
    height: 32px;
    object-fit: cover;
    transition: 0.3s;
}

.logo-mini:hover {
    transform: scale(1.1);
}

.nav-link {
    color: #eaf1ff !important;
    margin-right: 10px;
    transition: 0.2s;
}

.nav-link:hover {
    color: #ffffff !important;
    text-decoration: underline;
}

.nav-link.active {
    background-color: rgba(255,255,255,0.2);
    border-radius: 5px;
}

/* Container konten */
.main-container {
    background-color: #ffffff;
    padding: 30px;
    margin-top: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-top: 5px solid #0d6efd;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">

    <!-- BRAND + LOGO -->
    <a class="navbar-brand" href="dashboard.php">
        <img src="../assets/img/smkn1.png" class="logo-mini">
        <img src="../assets/img/pplg1.png" class="logo-mini">
        <img src="../assets/img/Muka.jpeg" class="logo-mini rounded-circle border border-white">
        <span>Perpustakaan</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="dashboard.php">Dashboard</a>
        <a class="nav-link" href="buku.php">Katalog Buku</a>
        <a class="nav-link" href="pinjaman.php">Pinjaman</a>
        <a class="nav-link" href="riwayat.php">Riwayat</a>
        <a class="nav-link" href="profil.php">Profil</a>
        <a class="nav-link text-warning fw-bold" href="../auth/logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container main-container">
