<?php
if (isset($_GET['q']) && $_GET['q']) {
    // Gunakan mysqli
    $conn = new mysqli("localhost", "root", "", "db_rma");

    // Periksa koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $q = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT * FROM tb_all_rma WHERE RMA_No LIKE '%$q%' OR Machine_sn LIKE '%$q%'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Export to Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=data_rma_export.xls");
?>
        <html>
        <head>
            <meta charset="UTF-8">
        </head>
        <body>
        <table border="1" width="100%">
            <tr>
                <th>No.</th>
                <th>RMA No</th>
                <th>Receiving Date</th>
                <th>Customer P/N</th>
                <th>TSE P/N</th>
                <th>Model</th>
                <th>Machine SN</th>
                <th>Planar SN</th>
                <th>Weekcode</th>
                <th>LOT ID</th>
                <th>RMA Req no or Invoice</th>
                <th>DMC_no</th>
                <th>Reported_Fault</th>
                <th>IPL/Main FW Version</th>
                <th>Baud Rate & Communication Setting</th>
                <th>Sensor Setting</th>
                <th>Knife Cut</th>
                <th>Hours On</th>
                <th>Visual Check</th>
                <th>Configuration Check</th>
                <th>Offline</th>
                <th>Online</th>
                <th>DIP Switch Condition</th>
                <th>Attach Picture</th>
                <th>Repair Action</th>
                <th>EC Upgrade Items</th>
                <th>Visual Checking</th>
                <th>Functional Check</th>
                <th>Suspected Cause</th>
                <th>New SN Machine</th>
                <th>New SN Planar</th>
                <th>New Part Number</th>
                <th>Warranty</th>
                <th>Liability</th>
                <th>Packaging Recycle</th>
                <th>Packaging New</th>
                <th>Verify</th>
                <th>ML Repair</th>
                <th>PCB Repair</th>
                <th>ML Test</th>
                <th>PCB Test</th>
                <th>Pack</th>
                <th>Total</th>
            </tr>
<?php
        $no = 1;
        while ($row = $result->fetch_assoc()) {
?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= ucwords($row['RMA_No']) ?></td>
                <td><?= $row['RECEIVING_DATE'] ?></td>
                <td><?= $row['Customer_pn'] ?></td>
                <td><?= $row['TSE_pn'] ?></td>
                <td><?= $row['Model'] ?></td>
                <td><?= $row['Machine_sn'] ?></td>
                <td><?= $row['Planar_sn'] ?></td>
                <td><?= $row['Weekcode'] ?></td>
                <td><?= $row['lot_id'] ?></td>
                <td><?= $row['RMA_req_no'] ?></td>
                <td><?= $row['Reject_code'] ?></td>
                <td><?= $row['Reported_Fault'] ?></td>
                <td><?= $row['ipl'] ?></td>
                <td><?= $row['baud_rate'] ?></td>
                <td><?= $row['sensor'] ?></td>
                <td><?= $row['knife'] ?></td>
                <td><?= $row['hours'] ?></td>
                <td><?= $row['visual_check'] ?></td>
                <td><?= $row['Configuration_check'] ?></td>
                <td><?= $row['offline'] ?></td>
                <td><?= $row['online'] ?></td>
                <td><?= $row['dip_switch_condition'] ?></td>
                <td><?= $row['Attach_Picture'] ?></td>
                <td><?= $row['Repair_Action'] ?></td>
                <td><?= $row['EC_Upgrade_Items'] ?></td>
                <td><?= $row['Visual_Checking'] ?></td>
                <td><?= $row['Functional_Check'] ?></td>
                <td><?= $row['Suspected_Cause'] ?></td>
                <td><?= $row['New_SN_Change_Machine'] ?></td>
                <td><?= $row['New_SN_Change_Planar'] ?></td>
                <td><?= $row['New_Part_Number'] ?></td>
                <td><?= $row['warranty'] ?></td>
                <td><?= $row['Liability'] ?></td>
                <td><?= $row['Packaging_Recycle'] ?></td>
                <td><?= $row['Packaging_New'] ?></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
<?php
        }
?>
        </table>
        </body>
        </html>
<?php
    } else {
        echo "Data not found!";
    }

    $conn->close();
}
?>
