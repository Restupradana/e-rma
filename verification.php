<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pending Verification</title>
    <style>
        h2, h3, p { orphans: 3; widows: 3; page-break-after: avoid; }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #333;
        }

        li {
            float: left;
        }

        li a, .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover, .dropdown:hover .dropbtn {
            background-color: red;
        }

        li.dropdown {
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            padding: 6px;
            font-size: 90%;
            border: 1px solid #ccc;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        @media screen and (max-width: 767px) {
            .sidenav {
                height: auto;
                padding: 15px;
            }
            .row.content {
                height: auto;
            }
        }
    </style>
</head>
<body>

<h3>Pending Verification</h3>

<?php
include "koneksi.php";

// Gunakan mysqli dan cek koneksi
$conn = new mysqli("localhost", "root", "", "db_rma");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM tb_cust WHERE status LIKE 'Functional Test'";
$result = $conn->query($sql);

if ($result->num_rows > 0):
?>

<table>
    <tr>
        <th>No</th>
        <th>SN</th>
        <th>MAC Address</th>
        <th>RMA Counter</th>
        <th>Blue Sticker</th>
        <th>Fault Nr</th>
        <th>Fault Code</th>
        <th>Tamper Msg</th>
        <th>Creation Date</th>
        <th>Name of Operator</th>
        <th>Comments Personalisation</th>
        <th>GO AWL</th>
        <th>RMA Nr</th>
        <th>Manufacturer Part Number</th>
        <th>PCBA Test Results</th>
        <th>Repair Actions Done</th>
        <th>Reception Date</th>
    </tr>

    <?php
    $no = 1;
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td align="center"><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['SN']); ?></td>
        <td><?= htmlspecialchars($row['MAC_address']); ?></td>
        <td align="center"><?= htmlspecialchars($row['RMA_counter']); ?></td>
        <td align="center"><?= htmlspecialchars($row['Blue_sticker']); ?></td>
        <td align="center"><?= htmlspecialchars($row['Fault_nr']); ?></td>
        <td><?= htmlspecialchars($row['Fault_code']); ?></td>
        <td><?= htmlspecialchars($row['Tamper_msg']); ?></td>
        <td><?= htmlspecialchars($row['Creation_date']); ?></td>
        <td><?= htmlspecialchars($row['Name_of_operator']); ?></td>
        <td><?= htmlspecialchars($row['Comments_personalisation']); ?></td>
        <td align="center"><?= htmlspecialchars($row['GO_AWL']); ?></td>
        <td><?= htmlspecialchars($row['RMA_nr']); ?></td>
        <td><?= htmlspecialchars($row['Manufacturer_part_number']); ?></td>
        <td align="center"><?= htmlspecialchars($row['PCBA_test_results']); ?></td>
        <td><?= htmlspecialchars($row['Repair_actions_done']); ?></td>
        <td><?= htmlspecialchars($row['Reception_date']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
else:
    echo "<p>Tidak ada data yang ditemukan.</p>";
endif;

$conn->close();
?>

</body>
</html>
