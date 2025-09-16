<?php
$localhost = "localhost";
$user = "root";     
$pass = "";
$db   = "latihan_usk2";

$koneksi = mysqli_connect($localhost, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>