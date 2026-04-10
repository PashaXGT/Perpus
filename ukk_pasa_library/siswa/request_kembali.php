<?php
include 'layout.php';

$id = $_GET['id'];

$conn->query("UPDATE peminjaman
SET status='request_kembali'
WHERE id_peminjaman='$id'");

header('Location: pinjaman.php');
?>