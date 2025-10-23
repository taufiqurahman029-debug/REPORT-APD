<?php
$host = "localhost";
$user = "root";      // ubah jika ada user DB lain
$pass = "";          // ubah sesuai password MySQL Anda
$dbname = "apd_db";  // pastikan nama DB sesuai dengan yang di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
