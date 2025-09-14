<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../vendor/autoload.php'; // Pastikan path-nya benar
require '../koneksi.php'; // Menggunakan koneksi MySQLi

use PhpOffice\PhpSpreadsheet\IOFactory;

$sukses = 0;
$gagal = 0;

// Cek apakah file diupload
if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] !== UPLOAD_ERR_OK) {
    die("Gagal upload file.");
}

$fileTmpPath = $_FILES['userfile']['tmp_name'];
$fileName = $_FILES['userfile']['name'];
$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Hanya izinkan xls dan xlsx
if (!in_array($fileExtension, ['xls', 'xlsx'])) {
    die("File harus bertipe .xls atau .xlsx");
}

// Load spreadsheet
$spreadsheet = IOFactory::load($fileTmpPath);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->toArray(null, true, true, true);

// Loop mulai baris ke-2
for ($i = 2; $i <= count($rows); $i++) {
    $RMA_No           = trim($rows[$i]['B'] ?? '');
    $PO_Number        = trim($rows[$i]['C'] ?? '');
    $Customer_pn      = trim($rows[$i]['D'] ?? '');
    $TSE_pn           = trim($rows[$i]['E'] ?? '');
    $Model            = trim($rows[$i]['F'] ?? '');
    $Machine_sn       = trim($rows[$i]['G'] ?? '');
    $Planar_sn        = trim($rows[$i]['H'] ?? '');
    $Weekcode         = trim($rows[$i]['I'] ?? '');
    $Qty              = trim($rows[$i]['J'] ?? '');
    $lot_id           = trim($rows[$i]['K'] ?? '');
    $DMC_no           = trim($rows[$i]['L'] ?? '');
    $Reject_code      = trim($rows[$i]['M'] ?? '');
    $Reported_Fault   = trim($rows[$i]['N'] ?? '');
    $upgrade          = trim($rows[$i]['O'] ?? '');
    $Ship_to_Address  = trim($rows[$i]['P'] ?? '');
    $Bill_to_Address  = trim($rows[$i]['Q'] ?? '');
    $TEC_Reply        = trim($rows[$i]['R'] ?? '');
    $Proceed_Repair   = trim($rows[$i]['S'] ?? '');

    if (!empty($RMA_No)) {
        $query = mysqli_query($conn, "
            INSERT INTO tb_all_rma (
                RMA_No, PO_Number, Customer_pn, TSE_pn, Model, Machine_sn, Planar_sn,
                Weekcode, Qty, lot_id, DMC_no, Reject_code, Reported_Fault, upgrade,
                Ship_to_Address, Bill_to_Address, TEC_Reply, Proceed_Repair
            ) VALUES (
                '$RMA_No', '$PO_Number', '$Customer_pn', '$TSE_pn', '$Model', '$Machine_sn', '$Planar_sn',
                '$Weekcode', '$Qty', '$lot_id', '$DMC_no', '$Reject_code', '$Reported_Fault', '$upgrade',
                '$Ship_to_Address', '$Bill_to_Address', '$TEC_Reply', '$Proceed_Repair'
            )
        ");

        if ($query) {
            $sukses++;
        } else {
            $gagal++;
        }
    }
}

// Output hasil
echo "<h3>Proses import data selesai. <a href='?pg=index.php'>Refresh</a></h3>";
echo "<p>Jumlah data yang sukses diimport : " . $sukses . "<br>";
echo "Jumlah data yang gagal diimport : " . $gagal . "</p>";
?>
