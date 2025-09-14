<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../vendor/autoload.php'; // Pastikan path-nya benar
require '../koneksi.php'; // Menggunakan koneksi MySQLi

use PhpOffice\PhpSpreadsheet\IOFactory;

$success = 0;
$error = 0;
$duplicates = 0;

if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] !== UPLOAD_ERR_OK) {
    die("Gagal upload file.");
}

$fileTmpPath = $_FILES['userfile']['tmp_name'];
$fileName = $_FILES['userfile']['name'];
$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if (!in_array($fileExtension, ['xls', 'xlsx'])) {
    die("File harus bertipe .xls atau .xlsx");
}

$spreadsheet = IOFactory::load($fileTmpPath);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->toArray(null, true, true, true);

// Koneksi PDO
$db_host = "localhost";
$db_name = "db_rma";
$db_user = "root";
$db_pass = "";

try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi PDO gagal: " . $e->getMessage());
}

// Buat ID unik untuk batch upload
$upload_batch = uniqid('batch_');

// Mulai dari baris ke-2 (baris pertama dianggap header)
for ($i = 2; $i <= count($rows); $i++) {
    $row = $rows[$i];

    $SN = trim($row['C'] ?? '');
    if (empty($SN)) {
        $error++;
        continue;
    }

    $check = $db->prepare("SELECT COUNT(*) FROM tb_cust WHERE SN = ?");
    $check->execute([$SN]);
    if ($check->fetchColumn() > 0) {
        $duplicates++;
        continue;
    }

    $stmt = $db->prepare("
        INSERT INTO tb_cust (
            Generic_article_nr, SN, MAC_address, RMA_counter, Blue_sticker,
            Fault_nr, Fault_code, Factory_test_results, Tamper_msg, Creation_date,
            Name_of_operator, Comments_personalisation, GO_AWL, Comment_AWL, RMA_nr,
            Manufacturer_part_number, Factory_test_to_results, PCBA_test_results,
            Other_tests, Repair_actions_done, Hacking_inspected, Reception_date,
            Communication_of_the_RMA_report_to_WL, Comments_manufacturer,
            upload_batch
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    try {
        $stmt->execute([
            trim($row['B'] ?? ''),
            trim($row['C'] ?? ''),
            trim($row['D'] ?? ''),
            trim($row['E'] ?? ''),
            trim($row['F'] ?? ''),
            trim($row['G'] ?? ''),
            trim($row['H'] ?? ''),
            trim($row['I'] ?? ''),
            trim($row['J'] ?? ''),
            trim($row['K'] ?? ''),
            trim($row['L'] ?? ''),
            trim($row['M'] ?? ''),
            trim($row['N'] ?? ''),
            trim($row['O'] ?? ''),
            trim($row['P'] ?? ''),
            trim($row['Q'] ?? ''),
            trim($row['R'] ?? ''),
            trim($row['S'] ?? ''),
            trim($row['T'] ?? ''),
            trim($row['U'] ?? ''),
            trim($row['V'] ?? ''),
            trim($row['W'] ?? ''),
            trim($row['X'] ?? ''),
            trim($row['Y'] ?? ''),
            $upload_batch
        ]);
        $success++;
    } catch (Exception $e) {
        $error++;
    }
}

// Output hasil
echo "<h3>✅ Proses import selesai.</h3>";
echo "<p>✔️ Data berhasil diimport: <strong>$success</strong></p>";
echo "<p>⚠️ Duplikat (tidak disimpan): <strong>$duplicates</strong></p>";
echo "<p>❌ Gagal simpan (error data): <strong>$error</strong></p>";
echo "<p><a href='view_yomani.php'>Lihat Data Terbaru</a></p>";
