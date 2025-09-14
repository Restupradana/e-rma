<!DOCTYPE html>
<html>
<head>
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
        }
        th, td {
            padding: 8px;
            font-size: 90%;
        }
        tr:nth-child(even){background-color: #f2f2f2}
        th {
            background-color: #4CAF50;
            color: white;
        }
        .btn {
            background-color: red;
            border: none;
            color: white;
            padding: 5px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 10px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 20px;
        }
        .green {
            background-color: #199319;
        }
        .red {
            background-color: red;
        }
    </style>	
</head>
<body>
<?php include 'header.php'; ?>
<h2>FRU RMA PCBA CARD (INGENICO) UPDATE FORM</h2><br>

<form method="get" action="">
    Search SN / RMA No. / MAC Add. : 
    <input type="text" name="q" placeholder='Enter Value Here'/> 
    <input type="submit" value="Search"/><br><br>
</form>

<?php
if (isset($_GET['q'])) {
    include "koneksi.php";
    $con = mysqli_connect("localhost", "root", "", "db_rma");

    if (!$con) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    $q = htmlspecialchars(trim($_GET['q']));
    $sql = empty($q) ? "SELECT * FROM tb_pcbain ORDER BY id DESC"
                     : "SELECT * FROM tb_pcbain WHERE SN LIKE '%$q%' OR MAC_address LIKE '%$q%' OR RMA_nr LIKE '%$q%'";

    $result_main = mysqli_query($con, $sql);
    $data = mysqli_fetch_all($result_main, MYSQLI_ASSOC);
    $totalRMA = count($data);

    function getCount($con, $q, $status) {
        $query = "SELECT COUNT(id) AS total FROM tb_pcbain WHERE RMA_nr LIKE '%$q%' AND status LIKE '$status'";
        $res = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($res);
        return $row['total'];
    }

    function getUnknownCount($con, $q) {
        $query = "SELECT COUNT(id) AS total FROM tb_pcbain WHERE RMA_nr LIKE '%$q%' AND status NOT IN (
            'Functional Test', 'Repair Terminal', 'Repair Card', 'Keyloading', 
            'Pending Disposition', 'Pending Shipment', 'Complete', 'OnHold')";
        $res = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($res);
        return $row['total'];
    }

    if ($totalRMA > 0) {
?>
        <table border="1">
            <tr>
                <td rowspan="10" align="center">
                    <h1>Qty RMA<br><br><?= $totalRMA ?> </h1>
                </td>
            </tr>
            <?php
            $statuses = [
                "Functional Test" => "Pending Functional Test",
                "Repair Terminal" => "Pending Repair Terminal",
                "Repair Card" => "Pending Repair Card",
                "Keyloading" => "Pending KeyLoading",
                "Pending Disposition" => "Pending Disposition",
                "Pending Shipment" => "Pending Shipment",
                "Complete" => "Complete",
                "OnHold" => "On Hold"
            ];

            foreach ($statuses as $key => $label) {
                $count = getCount($con, $q, $key);
                echo "<tr><td>$label</td><td align='left'> = &nbsp; <b>$count</b></td></tr>";
            }

            $unknownCount = getUnknownCount($con, $q);
            echo "<tr><td>Unknown Status</td><td align='left'> = &nbsp; <b>$unknownCount</b></td></tr>";
            ?>
        </table>

        <br>
        <table width="80%" border="1">			
            <tr>
                <th>#</th>
                <th width="105">Date</th>
                <th width="50">Generic_article_nr</th>
                <th width="40">SN</th>
                <th width="73">MAC_address</th>
                <th width="53">RMA_counter</th>
                <th width="73">Fault_code</th>
                <th width="73">Comments_personalisation</th>
                <th width="53">RMA_nr</th>
                <th width="73">Rak_Position</th>
                <th width="73">Status</th>
                <th width="63">Action</th>
                <th>
                    <?php
                    $firstRow = $data[0];
                    if ($firstRow['status'] == "Complete") {
                        echo "<a href='deactivateall.php?q=$q' class='btn red'>UNCOMPLETE ALL</a>";
                    }
                    echo "<a href='activateall.php?q=$q' class='btn green'>COMPLETE ALL</a>";
                    ?>
                </th>
            </tr>

            <?php
            $id = 1;
            foreach ($data as $course) {
                echo "<tr>
                    <td>{$id}</td>
                    <td>{$course['tanggal']}</td>
                    <td>" . ucwords($course['Generic_article_nr']) . "</td>
                    <td>{$course['SN']}</td>
                    <td>{$course['MAC_address']}</td>
                    <td>{$course['RMA_counter']}</td>
                    <td>{$course['Fault_code']}</td>
                    <td>{$course['Comments_personalisation']}</td>
                    <td>{$course['RMA_nr']}</td>
                    <td>{$course['rak']}</td>
                    <td>{$course['status']}</td>
                    <td><a href='editingenico.php?id={$course['id']}'><b>UPDATE DATA</b></a></td>
                </tr>";
                $id++;
            }
            ?>
        </table>
<?php
    } else {
        echo "Data not found! Please insert the correct value.";
    }

    mysqli_close($con);
}
?>
</body>
</html>
