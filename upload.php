<!DOCTYPE html>
<html>
<head>
    <title>Upload CSV</title>
</head>
<body>

<?php
// Koneksi ke database menggunakan mysqli
// $host = 'localhost';
// $username = 'root';
// $password = '123qwe';
// $database = 'rma';
include "koneksi.php";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses saat form dikirim
if (isset($_POST['submit'])) {
    if (isset($_FILES['filename']) && $_FILES['filename']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['filename']['tmp_name'];
        $fileName = basename($_FILES['filename']['name']);

        echo "<h1>File <strong>" . htmlspecialchars($fileName) . "</strong> berhasil di-upload.</h1>";
        echo "<h2>Isi file:</h2><pre>";
        echo htmlspecialchars(file_get_contents($tmpName));
        echo "</pre><hr>";

        // Membuka dan membaca file CSV
        if (($handle = fopen($tmpName, "r")) !== FALSE) {
            $stmt = $conn->prepare("INSERT INTO tb_customer (id, RMA_NO, RECEIVING_DATE, PN_CUSTOMER, PN_TSE) VALUES (NULL, ?, ?, ?, ?)");

            while (($data = fgetcsv($handle, 6000, ",")) !== FALSE) {
                // Validasi jumlah kolom, minimal 4
                if (count($data) >= 4) {
                    $rma_no = $data[0];
                    $receiving_date = $data[1];
                    $pn_customer = $data[2];
                    $pn_tse = $data[3];

                    $stmt->bind_param("ssss", $rma_no, $receiving_date, $pn_customer, $pn_tse);
                    $stmt->execute();
                }
            }

            fclose($handle);
            $stmt->close();

            echo "<br><strong>Import data selesai.</strong>";
        } else {
            echo "<p style='color:red;'>Gagal membuka file.</p>";
        }
    } else {
        echo "<p style='color:red;'>Gagal upload file. Pastikan file CSV valid.</p>";
    }
} else {
?>

<!-- Form Upload -->
<h3>Upload File CSV</h3>
<form enctype="multipart/form-data" method="post">
    <label>Pilih file CSV:</label><br>
    <input type="file" name="filename" accept=".csv" required><br><br>
    <input type="submit" name="submit" value="Upload">
</form>

<?php
}
$conn->close();
?>

</body>
</html>
