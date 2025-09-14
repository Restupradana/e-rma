<?php
// Nama file
$namaFile = "report.xls";

// Function penanda awal file Excel
function xlsBOF() {
    echo pack("ssssss", 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);
}

// Function penanda akhir file Excel
function xlsEOF() {
    echo pack("ss", 0x0A, 0x00);
}

// Function menulis angka
function xlsWriteNumber($Row, $Col, $Value) {
    echo pack("sssss", 0x203, 14, $Row, $Col, 0x0);
    echo pack("d", $Value);
}

// Function menulis teks
function xlsWriteLabel($Row, $Col, $Value) {
    $L = strlen($Value);
    echo pack("ssssss", 0x204, 8 + $L, $Row, $Col, 0x0, $L);
    echo $Value;
}

// Header file Excel
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Type: application/force-download");
header("Content-Type: application/octet-stream");
header("Content-Type: application/download");
header("Content-Disposition: attachment; filename=$namaFile");
header("Content-Transfer-Encoding: binary");

// BOF
xlsBOF();

// Header kolom Excel
xlsWriteLabel(0, 0, "No");
xlsWriteLabel(0, 1, "Generic_article_nr");
xlsWriteLabel(0, 2, "SN");
xlsWriteLabel(0, 3, "MAC_address");
xlsWriteLabel(0, 4, "STATUS KELULUSAN");

// Koneksi database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=localhost;dbname=db_rma;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query ambil data
    $stmt = $pdo->query("SELECT * FROM tb_cust");

    $row = 1;
    $no = 1;

    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // No
        xlsWriteNumber($row, 0, $no);

        // Kolom data
        xlsWriteLabel($row, 1, $data['Generic_article_nr']);
        xlsWriteLabel($row, 2, $data['SN']);
        xlsWriteLabel($row, 3, $data['MAC_address']);

        // Status kelulusan (jika ada kolom nilai)
        if (isset($data['nilai'])) {
            $status = $data['nilai'] >= 60 ? "LULUS" : "TIDAK LULUS";
        } else {
            $status = "N/A";
        }
        xlsWriteLabel($row, 4, $status);

        $row++;
        $no++;
    }

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}

// EOF
xlsEOF();
exit;
?>
