<?php
// Konfigurasi database
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_rma";

// Koneksi MySQLi (untuk file yang masih pakai mysqli)
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("MySQLi Connect Failed: " . mysqli_connect_error());
}

// Koneksi PDO (untuk file modern)
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("PDO Connect Failed: " . $e->getMessage());
}
?>
