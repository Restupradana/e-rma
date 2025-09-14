<?php
include "koneksi.php"; // Pastikan koneksi disimpan di $conn

// Escape semua input untuk keamanan
$id = mysqli_real_escape_string($conn, $_POST['id']);
$qty_receive = mysqli_real_escape_string($conn, $_POST['qty_receive']);
$repair = mysqli_real_escape_string($conn, $_POST['repair']);
$complete = mysqli_real_escape_string($conn, $_POST['complete']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

// Jalankan query update
$query = "UPDATE tb_ccr SET 
            qty_receive = '$qty_receive', 
            repair = '$repair', 
            complete = '$complete', 
            status = '$status' 
          WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    header('Location: pcba.php');
    exit();
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
