<?php 
include __DIR__ . '/../koneksi.php';

$id = $_POST['id'] ?? '';
if (!is_numeric($id)) {
    die("ID tidak valid.");
}

// Ambil semua data dari form
$data = array_map('trim', $_POST);

// Tangani file upload jika ada gambar baru
$attach_picture = '';
if (isset($_FILES['Attach_Picture']) && $_FILES['Attach_Picture']['error'] == UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/../upload/';
    $filename = basename($_FILES['Attach_Picture']['name']);
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['Attach_Picture']['tmp_name'], $target_file)) {
        $attach_picture = $filename;
    }
}

// Format tanggal `Weekcode` (Mfg Date) jika tidak kosong
$weekcode = !empty($data['Weekcode']) ? date('m/d/Y', strtotime($data['Weekcode'])) : '';

// Query update
$sql = "UPDATE new_tb_all_rma SET 
    RECEIVING_DATE = ?,
    Customer_pn = ?,
    TSE_pn = ?,
    Model = ?,
    Planar_sn = ?,
    Weekcode = ?,
    Reported_Fault = ?,
    boot = ?,
    main = ?,
    visual_check = ?,
    receipt_length = ?,
    knife_cut = ?,
    hours_on = ?,
    sensor_setting = ?,
    online = ?,
    offline = ?,
    Repair_Action = ?,
    EC_Upgrade_Items = ?,
    visual_inspection = ?,
    functional_test = ?,
    root_cause = ?,
    new_pcba_sn = ?,
    new_machine_sn = ?,
    warranty = ?,
    Liability = ?,
    packaging = ?,
    verify = ?,
    ml_repair = ?,
    pcb_repair = ?,
    ml_test = ?,
    pcb_test = ?,
    pack = ?,
    total = ?,
    defect_cat = ?,
    Visual_Checking = ?,
    Functional_Check = ?,
    Suspected_Cause = ?,
    New_Part_Number = ?,
    repair_by = ?,
    visual_by = ?,
    off_test = ?,
    on_test = ?,
    PCBA_test_results = ?,
    status = ?
    " . ($attach_picture ? ", Attach_Picture = ?" : "") . "
    WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    // Siapkan parameter
    $params = [
        $data['RECEIVING_DATE'],
        $data['Customer_pn'],
        $data['TSE_pn'],
        $data['Model'],
        $data['Planar_sn'],
        $weekcode,
        $data['Reported_Fault'],
        $data['boot'],
        $data['main'],
        $data['visual_check'],
        $data['receipt_length'],
        $data['knife_cut'],
        $data['hours_on'],
        $data['sensor_setting'],
        $data['online'],
        $data['offline'],
        $data['Repair_Action'],
        $data['EC_Upgrade_Items'],
        $data['visual_inspection'] ?? '',
        $data['functional_test'] ?? '',
        $data['root_cause'],
        $data['new_pcba_sn'],
        $data['new_machine_sn'],
        $data['warranty'] ?? '',
        $data['Liability'] ?? '',
        $data['packaging'] ?? '',
        $data['verify'],
        $data['ml_repair'],
        $data['pcb_repair'],
        $data['ml_test'],
        $data['pcb_test'],
        $data['pack'],
        $data['total'],
        $data['defect_cat'] ?? '',
        $data['Visual_Checking'] ?? '',
        $data['Functional_Check'] ?? '',
        $data['Suspected_Cause'],
        $data['New_Part_Number'],
        $data['repair_by'],
        $data['visual_by'],
        $data['off_test'],
        $data['on_test'],
        $data['PCBA_test_results'] ?? '',
        $data['status'] ?? ''
    ];

    if ($attach_picture) {
        $params[] = $attach_picture;
    }

    $params[] = $id;

    // Buat format jenis data untuk bind_param
    $types = str_repeat('s', count($params));

    mysqli_stmt_bind_param($stmt, $types, ...$params);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='index.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Gagal menyiapkan statement: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
