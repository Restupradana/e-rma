<!DOCTYPE html>
<html>

<head>
    <base href="/e-rma/">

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

        li a,
        .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover,
        .dropdown:hover .dropbtn {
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
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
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
            background-color: #f1f1f1
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
            width: 70%;
        }

        th,
        td {
            padding: 8px;
            font-size: 90%;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2
        }

        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <h2>RMA (COMMON) UPDATE FORM</h2><br>
    <form name="form1" method="get" action="">
        Search : <input type="text" name="q" id="q" /> <input type="submit" value="Search" /><br><br>
    </form>

    <?php
    if (isset($_GET['q'])) {
        include __DIR__ . '/../koneksi.php';

        if (!isset($conn) || $conn === null) {
            die("Koneksi ke database gagal.");
        }

        $q = $_GET['q'];

        if (empty($q)) {
            $sql = "SELECT * FROM new_tb_all_rma ORDER BY id DESC";
        } else {
            // Hindari SQL Injection (gunakan prepared statement jika memungkinkan)
            $q = $conn->real_escape_string($q);
            $sql = "SELECT * FROM new_tb_all_rma WHERE RMA_No LIKE '%$q%' OR Machine_sn LIKE '%$q%' OR Planar_sn LIKE '%$q%'";
        }

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            echo '<table width="100%" border="1">
			<tr>
				<th width="50">RMA No</th>
				<th width="73">Customer_pn</th>
				<th width="73">TSE Part Number</th>
				<th width="73">Model</th>
				<th width="73">Machine Serial Number</th>
				<th width="73">Status</th>
				<th width="73">Action</th>
			</tr>';
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
				<td>" . ucwords($row['RMA_No']) . "</td>
				<td>" . $row['Customer_pn'] . "</td>
				<td>" . $row['TSE_pn'] . "</td>
				<td>" . $row['Model'] . "</td>
				<td>" . $row['Machine_sn'] . "</td>
				<td>" . $row['status'] . "</td>
				<td><a href='/e-rma/newformat/new_edit_all_rma.php?id=" . $row['id'] . "'>UPDATE</a></td>
			</tr>";
            }
            echo "</table>";
        } else {
            echo 'Data not found!';
        }
    }
    ?>

</body>

</html>