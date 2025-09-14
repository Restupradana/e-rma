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
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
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
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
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
<h2>RMA INGENICO UPDATE FORM</h2><br>
<form name="form1" method="get" action="">
    Search SN / RMA No. / MAC Add. :
    <input type="text" name="q" id="q" placeholder='Enter Value Here'/> 
    <input type="submit" value="Search"/><br><br>
</form>

<?php
if (isset($_GET['q'])) {
    include "koneksi.php";
    $q = mysqli_real_escape_string($conn, $_GET['q']);

    if (empty($q)) {
        $sql = "SELECT * FROM tb_cust ORDER BY id DESC";
    } else {
        $sql = "SELECT * FROM tb_cust WHERE SN LIKE '%$q%' OR MAC_address LIKE '%$q%' OR RMA_nr LIKE '%$q%'";
    }

    $result = mysqli_query($conn, $sql);
    $total_data = mysqli_num_rows($result);

    if ($total_data > 0) {
        $result1 = mysqli_query($conn, "SELECT COUNT(id) AS total FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Functional Test'");
        $result2 = mysqli_query($conn, "SELECT COUNT(id) AS total2 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Repair Terminal'");
        $result3 = mysqli_query($conn, "SELECT COUNT(id) AS total3 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Repair Card'");
        $result4 = mysqli_query($conn, "SELECT COUNT(id) AS total4 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Keyloading'");
        $result5 = mysqli_query($conn, "SELECT COUNT(id) AS total5 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Pending Disposition'");
        $result6 = mysqli_query($conn, "SELECT COUNT(id) AS total6 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Pending Shipment'");
        $result7 = mysqli_query($conn, "SELECT COUNT(id) AS total7 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'Complete'");
        $result8 = mysqli_query($conn, "SELECT COUNT(id) AS total8 FROM tb_cust WHERE RMA_nr LIKE '%$q%' AND status = 'OnHold'");
        $result9 = mysqli_query($conn, "
            SELECT COUNT(id) AS total9 FROM tb_cust 
            WHERE RMA_nr LIKE '%$q%' AND status NOT IN (
                'Functional Test', 'Repair Terminal', 'Repair Card', 'Keyloading', 
                'Pending Disposition', 'Pending Shipment', 'Complete', 'OnHold')");

        $All_courses = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
        <table border="1">
            <tr>
                <td rowspan='10' align='center'> 
                    <h1>Qty RMA<br><br><?php echo $total_data; ?></h1>
                </td>
            </tr>
            <tr><td>Pending Functional Test</td><td>= <b><?php echo mysqli_fetch_assoc($result1)['total']; ?></b></td></tr>
            <tr><td>Pending Repair Terminal</td><td>= <b><?php echo mysqli_fetch_assoc($result2)['total2']; ?></b></td></tr>
            <tr><td>Pending Repair Card</td><td>= <b><?php echo mysqli_fetch_assoc($result3)['total3']; ?></b></td></tr>
            <tr><td>Pending KeyLoading</td><td>= <b><?php echo mysqli_fetch_assoc($result4)['total4']; ?></b></td></tr>
            <tr><td>Pending Disposition</td><td>= <b><?php echo mysqli_fetch_assoc($result5)['total5']; ?></b></td></tr>
            <tr><td>Pending Shipment</td><td>= <b><?php echo mysqli_fetch_assoc($result6)['total6']; ?></b></td></tr>
            <tr><td>Complete</td><td>= <b><?php echo mysqli_fetch_assoc($result7)['total7']; ?></b></td></tr>
            <tr><td>On Hold</td><td>= <b><?php echo mysqli_fetch_assoc($result8)['total8']; ?></b></td></tr>
            <tr><td>Unknown Status</td><td>= <b><?php echo mysqli_fetch_assoc($result9)['total9']; ?></b></td></tr>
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
                <th><b>
                <?php
                    $first = $All_courses[0] ?? null;
                    if ($first && $first['status'] == "Complete") {
                        echo "<a href='deactivateall.php?q=" . urlencode($q) . "' class='btn red'>UNCOMPLETE ALL</a>";
                    }
                    echo "<a href='activateall.php?q=" . urlencode($q) . "' class='btn green'>COMPLETE ALL</a>";
                ?>
                </b></th>
            </tr>
            <?php
            $id = 1;
            foreach ($All_courses as $course) {
            ?>
            <tr>
                <td><?php echo $id++; ?></td>
                <td><?php echo $course['tanggal']; ?></td>
                <td><?php echo ucwords($course['Generic_article_nr']); ?></td>
                <td><?php echo $course['SN']; ?></td>
                <td><?php echo $course['MAC_address']; ?></td>
                <td><?php echo $course['RMA_counter']; ?></td>
                <td><?php echo $course['Fault_code']; ?></td>
                <td><?php echo $course['Comments_personalisation']; ?></td>
                <td><?php echo $course['RMA_nr']; ?></td>
                <td><?php echo $course['rak']; ?></td>
                <td><?php echo $course['status']; ?></td>
                <td><a href='edit.php?id=<?php echo $course['id']; ?>'><b>UPDATE DATA</b></a></td>
            </tr>
            <?php } ?>
        </table>
<?php
    } else {
        echo '<p style="color:red;font-weight:bold;">Data not found! Please Insert The Correct Value</p>';
    }
}
?>
</body>
</html>
