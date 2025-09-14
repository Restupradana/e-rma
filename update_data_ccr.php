<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan input
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $repair = isset($_POST['repair']) ? trim($_POST['repair']) : '';
    $complete = isset($_POST['complete']) ? trim($_POST['complete']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';

    if ($id && $repair !== '' && $complete !== '' && $status !== '') {
        // Gunakan prepared statement
        $stmt = mysqli_prepare($conn, "UPDATE tb_ccr SET repair = ?, complete = ?, status = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssi", $repair, $complete, $status, $id);
            $execute = mysqli_stmt_execute($stmt);

            if ($execute) {
                header("Location: ccr.php");
                exit;
            } else {
                echo "Gagal update data: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "Prepare statement gagal: " . mysqli_error($conn);
        }
    } else {
        echo "Data tidak lengkap!";
    }
} else {
    echo "Metode request tidak valid.";
}
?>
