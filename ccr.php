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
			width: 100%;
		}
		th, td {
			padding: 8px;
			font-size: 90%;
			border: 1px solid #ddd;
		}
		tr:nth-child(even) {
			background-color: #f2f2f2;
		}
		th {
			background-color: #4CAF50;
			color: white;
		}
	</style>	
</head>
<body>
	<?php include 'header.php'; ?>

	<h2>RMA CCR INGENICO</h2>

	<table>
		<tr>
			<td colspan="9" align="right">
				<a href="add.php"><button>Add New CCR</button></a>
			</td>
		</tr>
		<tr>
			<th>Date</th>	
			<th>RMA No</th>
			<th>Model</th>
			<th>Customer Report PN</th>
			<th>Qty Receive</th>
			<th>Repair</th>
			<th>Complete</th>
			<th>Status</th>
			<th>Action</th>
		</tr>

		<?php
			include "koneksi.php";
			$con = mysqli_connect("localhost", "root", "", "db_rma");

			if (mysqli_connect_errno()) {
				echo "Gagal koneksi ke database: " . mysqli_connect_error();
				exit;
			}

			$query = "SELECT * FROM tb_ccr WHERE model='CCR card' ORDER BY tanggal DESC";
			$result = mysqli_query($con, $query);

			if (!$result) {
				die("Query error: " . mysqli_error($con));
			}

			while ($row = mysqli_fetch_assoc($result)) {
				echo "<tr>
					<td>" . htmlspecialchars($row['tanggal']) . "</td>
					<td>" . htmlspecialchars($row['rma_no']) . "</td>
					<td>" . htmlspecialchars($row['model']) . "</td>
					<td>" . htmlspecialchars($row['cust_report_pn']) . "</td>
					<td>" . htmlspecialchars($row['qty_receive']) . "</td>
					<td>" . htmlspecialchars($row['repair']) . "</td>
					<td>" . htmlspecialchars($row['complete']) . "</td>
					<td>" . htmlspecialchars($row['status']) . "</td>
					<td><a href='update_ccr.php?id=" . $row['id'] . "'>Update</a></td>
				</tr>";
			}

			mysqli_close($con);
		?>
	</table>
</body>
</html>
