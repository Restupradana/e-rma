<?php
// Koneksi database
include 'koneksi.php';

// Ambil parameter dari DataTables
$draw = intval($_GET['draw']);
$start = intval($_GET['start']);
$length = intval($_GET['length']);
$searchValue = $_GET['search']['value'];

// Kolom yang akan ditampilkan
$columns = [
    'id',
    'RMA_No',
    'PO_Number',
    'Customer_pn',
    'TSE_pn',
    'Model',
    'Machine_sn',
    'Planar_sn',
    'Weekcode',
    'Qty',
    'lot_id',
    'DMC_no',
    'Reject_code',
    'Reported_Fault',
    'upgrade',
    'Ship_to_Address',
    'Bill_to_Address',
    'TEC_Reply',
    'Proceed_Repair'
];

// Query untuk total data
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM new_tb_all_rma");
$totalData = mysqli_fetch_assoc($totalQuery)['total'];

// Query untuk data yang difilter
$where = '';
if (!empty($searchValue)) {
    $searchValueEscaped = mysqli_real_escape_string($conn, $searchValue);
    $searchArr = [];
    foreach ($columns as $col) {
        if ($col != 'id') {
            $searchArr[] = "$col LIKE '%$searchValueEscaped%'";
        }
    }
    $where = 'WHERE ' . implode(' OR ', $searchArr);
}

// Hitung total data setelah filter
$filteredQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM new_tb_all_rma $where");
$totalFiltered = mysqli_fetch_assoc($filteredQuery)['total'];

// Ambil data sesuai limit
$dataQuery = mysqli_query($conn, "
    SELECT * FROM new_tb_all_rma
    $where
    ORDER BY id DESC
    LIMIT $start, $length
");

$data = [];
while ($row = mysqli_fetch_assoc($dataQuery)) {
    $data[] = [
        'action' => '
            <a href="edit_all_rma.php?id=' . $row['id'] . '" class="btn btn-sm btn-warning">Edit</a>
            <a href="delete_rma.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin hapus data ini?\')">Delete</a>',
        'RMA_No' => htmlspecialchars($row['RMA_No'] ?? ''),
        'PO_Number' => htmlspecialchars($row['PO_Number'] ?? ''),
        'Customer_pn' => htmlspecialchars($row['Customer_pn'] ?? ''),
        'TSE_pn' => htmlspecialchars($row['TSE_pn'] ?? ''),
        'Model' => htmlspecialchars($row['Model'] ?? ''),
        'Machine_sn' => htmlspecialchars($row['Machine_sn'] ?? ''),
        'Planar_sn' => htmlspecialchars($row['Planar_sn'] ?? ''),
        'Weekcode' => htmlspecialchars($row['Weekcode'] ?? ''),
        'Qty' => htmlspecialchars($row['Qty'] ?? ''),
        'lot_id' => htmlspecialchars($row['lot_id'] ?? ''),
        'DMC_no' => htmlspecialchars($row['DMC_no'] ?? ''),
        'Reject_code' => htmlspecialchars($row['Reject_code'] ?? ''),
        'Reported_Fault' => htmlspecialchars($row['Reported_Fault'] ?? ''),
        'upgrade' => htmlspecialchars($row['upgrade'] ?? ''),
        'Ship_to_Address' => htmlspecialchars($row['Ship_to_Address'] ?? ''),
        'Bill_to_Address' => htmlspecialchars($row['Bill_to_Address'] ?? ''),
        'TEC_Reply' => htmlspecialchars($row['TEC_Reply'] ?? ''),
        'Proceed_Repair' => htmlspecialchars($row['Proceed_Repair'] ?? ''),
    ];
}

// Kirim JSON ke DataTables
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalData,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);
?>
