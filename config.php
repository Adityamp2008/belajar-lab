<?php
$host     = "localhost";
$dbname   = "kasirr";   // nama database
$username = "root";     // user mysql (default: root)
$password = "";         // password mysql (kosong kalau pakai XAMPP)

// koneksi
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
