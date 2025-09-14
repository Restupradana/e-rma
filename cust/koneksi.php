<?php
$host = "localhost";
$user = "root";
$pass = "";     
$dbName = "db_rma";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $dbName);

// Cek koneksi
if (!$conn) {
    die("Connect Failed !! : " . mysqli_connect_error());
}

?>
