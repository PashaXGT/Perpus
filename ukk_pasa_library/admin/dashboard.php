<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$total_anggota = $conn->query("SELECT COUNT(*) as t FROM anggota")->fetch_assoc()['t'];
$total_buku    = $conn->query("SELECT COUNT(*) as t FROM buku")->fetch_assoc()['t'];
$dipinjam      = $conn->query("SELECT COUNT(*) as t FROM peminjaman WHERE status='dipinjam'")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding-bottom: 50px;
        }

        /* NAVBAR */
        .navbar-brand {
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-mini {
            width: 38px;
            height: 38px;
            object-fit: cover;
            transition: 0.3s;
        }

        .logo-mini:hover {
            transform: scale(1.1);
        }

        /* CARD */
        .card {
            border-radius: 12px;
        }

        /* RUNNING TEXT */
        .running-text {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #0d6efd;
            color: #fff;
            overflow: hidden;
            white-space: nowrap;
            padding: 8px 0;
            font-weight: bold;
            z-index: 9999;
        }

        .running-text span {
            display: inline-block;
            padding-left: 100%;
            animation: berjalan 18s linear infinite;
        }

        @keyframes berjalan {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        .running-text a {
            color: #fff;
            text-decoration: none;
        }

        .running-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- LOGO + JUDUL -->
        <a class="navbar-brand" href="dashboard.php">
            <img src="../assets/img/smkn1.png" class="logo-mini">
            <img src="../assets/img/pplg1.png" class="logo-mini">
            <img src="../assets/img/Muka.jpeg" class="logo-mini rounded-circle border border-white">
            <span>Admin Perpustakaan</span>
        </a>

        <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<!-- KONTEN -->
<div class="container mt-4">

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <h6>Total Anggota</h6>
                    <h2 class="fw-bold text-primary"><?= $total_anggota ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body text-center">
                    <h6>Total Buku</h6>
                    <h2 class="fw-bold text-success"><?= $total_buku ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body text-center">
                    <h6>Sedang Dipinjam</h6>
                    <h2 class="fw-bold text-warning"><?= $dipinjam ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <div class="list-group mt-4 shadow-sm">
        <a href="dashboard.php" class="list-group-item list-group-item-action active">🏠 Dashboard</a>
        <a href="buku.php" class="list-group-item list-group-item-action">📚 Kelola Buku</a>
        <a href="anggota.php" class="list-group-item list-group-item-action">👥 Kelola Anggota</a>
        <a href="user.php" class="list-group-item list-group-item-action">🔐 Kelola Users</a>
        <a href="validasi.php" class="list-group-item list-group-item-action fw-bold text-primary">✅ Validasi Transaksi</a>
        <a href="laporan.php" class="list-group-item list-group-item-action">📄 Laporan</a>
        <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger">🚪 Logout</a>
    </div>
</div>

<!-- RUNNING TEXT -->
<div class="running-text text-center">
    <span>
        🌐 <a href="https://www.smkn1lemahsugih.sch.id" target="_blank">
            https://www.smkn1lemahsugih.sch.id
        </a>
        &nbsp;&nbsp; | &nbsp;&nbsp;
        💟 <a href="https://www.instagram.com/mpasha1945" target="_blank">
            https://www.instagram.com/mpasha1945
        </a>
    </span>
</div>

</body>
</html>