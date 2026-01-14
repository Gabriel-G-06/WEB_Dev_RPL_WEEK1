<?php
// koneksi.php
$host = "localhost";
$user = "root"; // sesuaikan dengan user MySQL Anda
$pass = "H6JZeu"; // sesuaikan dengan password MySQL Anda
$db = "gpib_penabur";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");
?>