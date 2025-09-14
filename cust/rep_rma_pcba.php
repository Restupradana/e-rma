<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Export PCBA Data</title>
    <style>
        body {
            background-image: url('picture/backgrounds.jpg');
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;
        }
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
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {background-color: #f1f1f1}

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            padding: 8px;
            font-size: 90%;	
        }

        tr:nth-child(even) {background-color: #f2f2f2}

        th {
            background-color: #87ceff;
            color: black;
        }
    </style>	
</head>
<body>
<?php
if (isset($_GET['q']) && $_GET['q']) {
    include "koneksi.php";

    // Ganti dengan mysqli dan lakukan escaping input
    $conn = mysqli_connect("localhost", "root", "", "db_rma"); // Ganti sesuai database Anda
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $sql = "SELECT * FROM tb_pcba WHERE job_number LIKE '%$q%'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Header untuk file Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=export_pcba_data.xls");
?>
        <table border="1" class="datatable">
            <tr>
                <th>No.</th>
                <th>BOX NR</th>
                <th>TERMINAL MAC ADDRESS</th>
                <th>ITEM ERP Worldline</th>
                <th>ITEM SUPPLIER</th>
                <th>ITEM SUPPLIER SERIAL Number</th>
                <th>REVISION</th>
                <th>JOB / RMA NUMBER</th>
                <th>DATE IN</th>
                <th>PROBLEM CODE</th>
                <th>ANALYSE RESULT</th>
                <th colspan="5">REPAIR CODES</th>
                <th colspan="10">REPLACED COMPONENTS</th>
                <th colspan="5">INFORMATION</th>
                <th>DATE OUT</th>
            </tr>
<?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= ucwords($row['box_nr']); ?></td>
                <td><?= ucwords($row['terminal_macadd']); ?></td>
                <td><?= $row['item_erp']; ?></td>
                <td><?= $row['item_supplier']; ?></td>
                <td><?= $row['item_supplier_sn']; ?></td>
                <td><?= $row['revision']; ?></td>
                <td><?= $row['job_number']; ?></td>
                <td><?= $row['date_in']; ?></td>
                <td><?= $row['problem_code']; ?></td>
                <td><?= $row['analis_result']; ?></td>

                <!-- Kosongkan kolom jika tidak ada data repair/component/info -->
                <?php for ($i = 0; $i < 5; $i++) echo "<td></td>"; ?>
                <?php for ($i = 0; $i < 10; $i++) echo "<td></td>"; ?>
                <?php for ($i = 0; $i < 5; $i++) echo "<td></td>"; ?>
                <td></td>
            </tr>
<?php
        }
?>
        </table>
<?php
    } else {
        echo "Data not found!";
    }

    mysqli_close($conn);
}
?>
</body>
</html>
