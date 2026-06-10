<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "bk_sekolah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>