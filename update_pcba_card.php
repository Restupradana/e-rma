<?php
include "koneksi.php"; // Pastikan koneksi tersimpan di $conn

// Escape input untuk mencegah SQL Injection
$id         = mysqli_real_escape_string($conn, $_POST['id']);
$repair_1   = mysqli_real_escape_string($conn, $_POST['repair_1']);
$repair_2   = mysqli_real_escape_string($conn, $_POST['repair_2']);
$repair_3   = mysqli_real_escape_string($conn, $_POST['repair_3']);
$repair_4   = mysqli_real_escape_string($conn, $_POST['repair_4']);
$repair_5   = mysqli_real_escape_string($conn, $_POST['repair_5']);
$status     = mysqli_real_escape_string($conn, $_POST['status']);

// Query update lengkap
$query = "UPDATE tb_pcba SET 
            repair_1 = '$repair_1',
            repair_2 = '$repair_2',
            repair_3 = '$repair_3',
            repair_4 = '$repair_4',
            repair_5 = '$repair_5',
            status   = '$status'
          WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    header('Location: pcba.php');
    exit(); // Penting untuk menghentikan eksekusi setelah redirect
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
