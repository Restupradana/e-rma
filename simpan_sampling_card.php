<?php 
include "koneksi.php"; // Pastikan koneksi $koneksi menggunakan mysqli

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan filter input dari POST
    $tanggal         = trim($_POST['tanggal'] ?? '');
    $rma_no          = trim($_POST['rma_no'] ?? '');
    $model           = trim($_POST['model'] ?? '');
    $cust_report_pn  = trim($_POST['cust_report_pn'] ?? '');
    $qty_receive     = $_POST['qty_receive'] ?? '';

    // Validasi input
    $errors = [];

    if (empty($tanggal))         $errors[] = "Tanggal wajib diisi.";
    if (empty($rma_no))          $errors[] = "RMA No wajib diisi.";
    if (empty($model))           $errors[] = "Model wajib diisi.";
    if (!is_numeric($qty_receive)) $errors[] = "Qty Receive harus berupa angka.";

    if (count($errors) === 0) {
        // Gunakan prepared statement
        $stmt = $koneksi->prepare("
            INSERT INTO tb_ccr (tanggal, rma_no, model, cust_report_pn, qty_receive)
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($stmt) {
            $stmt->bind_param("ssssi", $tanggal, $rma_no, $model, $cust_report_pn, $qty_receive);

            if ($stmt->execute()) {
                header("Location: add.php");
                exit;
            } else {
                echo "❌ Gagal menyimpan data: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "❌ Kesalahan dalam query: " . $koneksi->error;
        }
    } else {
        // Tampilkan pesan error
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
} else {
    echo "<p style='color:red;'>Akses tidak diizinkan.</p>";
}
?>
