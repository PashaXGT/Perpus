<?php

$host="localhost";
$user="root";
$pass="";
$db="perpus";


$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("koneksi_gagal:".$conn->connect_error);

}

echo"koneksi berhasil ke database:".$db;

?>