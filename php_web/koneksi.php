<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "spk_siswa_saw";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>