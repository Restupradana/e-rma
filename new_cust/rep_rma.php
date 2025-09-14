<?php
if (!isset($_GET['q']) || empty(trim($_GET['q']))) {
    echo "Parameter pencarian tidak ditemukan.";
    exit;
}

$q = trim($_GET['q']);
$export = isset($_GET['export']) && $_GET['export'] == '1';

$conn = new mysqli("localhost", "root", "", "db_rma");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$q_esc = $conn->real_escape_string($q);
$sql = "SELECT * FROM new_tb_all_rma WHERE RMA_No LIKE '%$q_esc%' OR Machine_sn LIKE '%$q_esc%'";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "Data tidak ditemukan.";
    $conn->close();
    exit;
}

$headers = [
    "No.",
    "RMA No",
    "Receiving Date",
    "Customer P/No.",
    "TEC P/No.",
    "Model",
    "Machine SN",
    "PCBA SN",
    "Mfg Date",
    "Reported Fault",
    "FW Version",
    "Visual Inspection Result",
    "Configuration Print",
    "Functional Verification Result",
    "Repair Action",
    "EC Upgrade Items",
    "Verification after Repair",
    "Root Cause",
    "New S/No.",
    "Warranty Status",
    "Liability",
    "Packaging",
    "Verify",
    "ML Repair",
    "PCB Repair",
    "ML Test",
    "PCB Test",
    "Pack",
    "Total"
];

$fields = [
    'RMA_No',
    'RECEIVING_DATE',
    'Customer_pn',
    'TSE_pn',
    'Model',
    'Machine_sn',
    'Planar_sn',
    'Weekcode',
    'Reported_Fault',
    '__FW_VERSION__',
    'visual_check',
    '__CONFIG_PRINT__',
    '__FUNCTIONAL_VERIFY__',
    'Repair_Action',
    'EC_Upgrade_Items',
    '__VERIFY_AFTER_REPAIR__',
    'root_cause',
    '__NEW_SN__',
    'warranty',
    'Liability',
    'packaging',
    'verify',
    'ml_repair',
    'pcb_repair',
    'ml_test',
    'pcb_test',
    'pack',
    'total'
];

if ($export) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=hasil_rma_export.xls");
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr style='background-color:#0d6efd; color:white;'>";
    foreach ($headers as $header) {
        echo "<th>" . htmlspecialchars($header) . "</th>";
    }
    echo "</tr>";

    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>$no</td>";
        foreach ($fields as $field) {
            switch ($field) {
                case '__FW_VERSION__':
                    echo "<td><strong>Boot:</strong> " . htmlspecialchars($row['boot'] ?? '') . "<br><strong>Main:</strong> " . htmlspecialchars($row['main'] ?? '') . "</td>";
                    break;
                case '__CONFIG_PRINT__':
                    echo "<td>";
                    echo "<strong>Receipt Length:</strong> " . htmlspecialchars($row['receipt_length'] ?? '') . "<br>";
                    echo "<strong>Knife Cut:</strong> " . htmlspecialchars($row['knife_cut'] ?? '') . "<br>";
                    echo "<strong>Hours On:</strong> " . htmlspecialchars($row['hours_on'] ?? '') . "<br>";
                    echo "<strong>Sensor Setting:</strong> " . htmlspecialchars($row['sensor_setting'] ?? '') . "</td>";
                    break;

                case '__FUNCTIONAL_VERIFY__':
                    echo "<td>";
                    echo "<strong>Online Test (With USB/ LAN Connection):</strong> " . htmlspecialchars($row['online'] ?? '') . "<br>";
                    echo "<strong>Offline:</strong> " . htmlspecialchars($row['offline'] ?? '') . "</td>";
                    break;

                case '__VERIFY_AFTER_REPAIR__':
                    echo "<td><strong>Visual Inspection:</strong> " . htmlspecialchars($row['visual_inspection'] ?? '') .
                        "<br><strong>Functional Test:</strong> " . htmlspecialchars($row['functional_test'] ?? '') . "</td>";
                    break;
                case '__NEW_SN__':
                    echo "<td><strong>New PCBA SN:</strong> " . htmlspecialchars($row['new_pcba_sn'] ?? '') .
                        "<br><strong>New Machine SN:</strong> " . htmlspecialchars($row['new_machine_sn'] ?? '') . "</td>";
                    break;

                default:
                    $val = $row[$field] ?? '';
                    if (in_array($field, ['RECEIVING_DATE', 'Weekcode']) && !empty($val)) {
                        $val = date("d-M-Y", strtotime($val));
                    }
                    echo "<td>" . htmlspecialchars($val) . "</td>";
            }
        }
        echo "</tr>";
        $no++;
    }
    echo "</table>";
    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil RMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: "Segoe UI", sans-serif;
        }

        .container {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        h2 {
            font-weight: bold;
            color: #0d6efd;
        }

        .btn-group-top {
            margin-bottom: 20px;
            gap: 10px;
        }

        .table-responsive {
            max-height: 70vh;
            overflow-y: auto;
        }

        thead th {
            position: sticky;
            top: 0;
            background-color: #0d6efd;
            color: #fff;
            z-index: 1;
        }

        table td,
        table th {
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .btn svg {
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="container shadow-sm rounded bg-white p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h2>Hasil Pencarian RMA: <span class="text-secondary"><?= htmlspecialchars($q) ?></span></h2>
            <div class="btn-group-top d-flex flex-wrap">
                <a href="javascript:history.back()" class="btn btn-outline-secondary">🔙 Kembali</a>
                <a href="?q=<?= urlencode($q) ?>&export=1" class="btn btn-success">📥 Export ke Excel</a>
            </div>
        </div>
        <div class="table-responsive border rounded">
            <table class="table table-bordered table-striped table-hover table-sm">
                <thead>
                    <tr>
                        <?php foreach ($headers as $header): ?>
                            <th><?= htmlspecialchars($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $result->data_seek(0);
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>$no</td>";
                        foreach ($fields as $field) {
                            switch ($field) {
                                case '__FW_VERSION__':
                                    echo "<td><strong>Boot:</strong> " . htmlspecialchars($row['boot'] ?? '') . "<br><strong>Main:</strong> " . htmlspecialchars($row['main'] ?? '') . "</td>";
                                    break;
                                case '__CONFIG_PRINT__':
                                    echo "<td>";
                                    echo "<strong>Receipt Length:</strong> " . htmlspecialchars($row['receipt_length'] ?? '') . "<br>";
                                    echo "<strong>Knife Cut:</strong> " . htmlspecialchars($row['knife_cut'] ?? '') . "<br>";
                                    echo "<strong>Hours On:</strong> " . htmlspecialchars($row['hours_on'] ?? '') . "<br>";
                                    echo "<strong>Sensor Setting:</strong> " . htmlspecialchars($row['sensor_setting'] ?? '') . "</td>";
                                    break;
                                case '__FUNCTIONAL_VERIFY__':
                                    echo "<td>";
                                    echo "<strong>Online Test (With USB/ LAN Connection):</strong> " . htmlspecialchars($row['online'] ?? '') . "<br>";
                                    echo "<strong>Offline:</strong> " . htmlspecialchars($row['offline'] ?? '') . "</td>";
                                    break;

                                case '__VERIFY_AFTER_REPAIR__':
                                    echo "<td><strong>Visual Inspection:</strong> " . htmlspecialchars($row['visual_inspection'] ?? '') .
                                        "<br><strong>Functional Test:</strong> " . htmlspecialchars($row['functional_test'] ?? '') . "</td>";
                                    break;

                                case '__NEW_SN__':
                                    echo "<td><strong>New PCBA SN:</strong> " . htmlspecialchars($row['new_pcba_sn'] ?? '') .
                                        "<br><strong>New Machine SN:</strong> " . htmlspecialchars($row['new_machine_sn'] ?? '') . "</td>";
                                    break;

                                default:
                                    $val = $row[$field] ?? '';
                                    if (in_array($field, ['RECEIVING_DATE', 'Weekcode']) && !empty($val)) {
                                        $val = date("d-M-Y", strtotime($val));
                                    }
                                    echo "<td>" . htmlspecialchars($val) . "</td>";
                            }
                        }
                        echo "</tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>