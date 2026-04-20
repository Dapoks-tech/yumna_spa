<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "db_yumna_spa"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>