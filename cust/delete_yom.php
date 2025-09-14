<?php
include 'koneksi.php';

// Validasi apakah parameter ID tersedia dan merupakan angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Gunakan prepared statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("DELETE FROM tb_cust WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Deleted Successfully<br>";
        echo "<a href='yomani1.php'>Back to main page</a>";
    } else {
        echo "ERROR: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid ID";
}

$conn->close();
?>
