<?php
$host = "localhost";
$user = "root"; // user bawaan XAMPP
$pass = ""; // password bawaan XAMPP kosong
$db = "db_praktikum";
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
die("Koneksi gagal: " . mysqli_connect_error());
}
?>