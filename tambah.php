<?php 
include "koneksi.php"; // Pastikan koneksi menggunakan mysqli

// Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan filter data dari form
    $tanggal         = $_POST['tanggal'] ?? '';
    $rma_no          = $_POST['rma_no'] ?? '';
    $model           = $_POST['model'] ?? '';
    $cust_report_pn  = $_POST['cust_report_pn'] ?? '';
    $qty_receive     = $_POST['qty_receive'] ?? '';

    // Validasi sederhana (bisa dikembangkan sesuai kebutuhan)
    if (!empty($tanggal) && !empty($rma_no) && !empty($model)) {
        // Gunakan prepared statement untuk keamanan
        $stmt = $koneksi->prepare("INSERT INTO tb_ccr (tanggal, rma_no, model, cust_report_pn, qty_receive) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $tanggal, $rma_no, $model, $cust_report_pn, $qty_receive);
        
        if ($stmt->execute()) {
            header('Location: add.php'); // redirect setelah sukses
            exit;
        } else {
            echo "Gagal menyimpan data: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Data tidak lengkap.";
    }
} else {
    echo "Akses tidak sah.";
}
?>
