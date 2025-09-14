<?php
include 'koneksi.php'; // Pastikan di sini ada variabel $conn sebagai koneksi mysqli

// Cek apakah id ada dan valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Prepare statement untuk delete
    $stmt = $conn->prepare("DELETE FROM tb_all_rma WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Deleted Successfully<br>";
        echo "<a href='all_rma.php'>Back to main page</a>";
    } else {
        echo "ERROR: Gagal menghapus data.";
    }

    $stmt->close();
} else {
    echo "ERROR: ID tidak valid atau tidak ada.";
}
?>
