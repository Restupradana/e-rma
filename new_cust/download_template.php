<?php
// Aktifkan semua error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load PhpSpreadsheet
require '../vendor/autoload.php'; // Sesuaikan path
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Buat objek Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header sesuai kolom di upload.php (B sampai S)
$headers = [
    'B' => 'RMA_No',
    'C' => 'PO_Number',
    'D' => 'Customer_pn',
    'E' => 'TSE_pn',
    'F' => 'Model',
    'G' => 'Machine_sn',
    'H' => 'Planar_sn',
    'I' => 'Weekcode',
    'J' => 'Qty',
    'K' => 'lot_id',
    'L' => 'DMC_no',
    'M' => 'Reject_code',
    'N' => 'Reported_Fault',
    'O' => 'upgrade',
    'P' => 'Ship_to_Address',
    'Q' => 'Bill_to_Address',
    'R' => 'TEC_Reply',
    'S' => 'Proceed_Repair'
];

// Isi header
foreach ($headers as $col => $title) {
    $sheet->setCellValue($col . '1', $title);
}

// Contoh data
$data = [
    ['RMA001', 'PO12345', 'CPN-001', 'TSE-101', 'Model-A', 'SN-A1', 'PSN-A1', '2025W01', 10, 'LOT-01', 'DMC-001', 'RC01', 'Fault Desc A', 'Yes', 'Address A', 'Billing A', 'Reply A', 'Repair Yes'],
    ['RMA002', 'PO12346', 'CPN-002', 'TSE-102', 'Model-B', 'SN-B1', 'PSN-B1', '2025W02', 5,  'LOT-02', 'DMC-002', 'RC02', 'Fault Desc B', 'No',  'Address B', 'Billing B', 'Reply B', 'Repair No'],
    ['RMA003', 'PO12347', 'CPN-003', 'TSE-103', 'Model-C', 'SN-C1', 'PSN-C1', '2025W03', 8,  'LOT-03', 'DMC-003', 'RC03', 'Fault Desc C', 'Yes', 'Address C', 'Billing C', 'Reply C', 'Repair Yes']
];

// Masukkan data mulai baris ke-2
$rowNum = 2;
foreach ($data as $row) {
    $colNum = 'B';
    foreach ($row as $value) {
        $sheet->setCellValue($colNum . $rowNum, $value);
        $colNum++;
    }
    $rowNum++;
}

// Set auto size kolom
foreach (range('B', 'S') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Nama file download
$filename = "template_upload_rma.xlsx";

// Set header untuk download file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

// Simpan ke output (langsung download)
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
