<!DOCTYPE html>
<html>

<head>
	<style>
		body {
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
	<?php include 'header.php'; ?>
	<br>
	<?php
	include "koneksi.php";

	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

	$query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE id = $id");

	if (!$query) {
		die("Query error: " . mysqli_error($conn));
	}
	?>

	<form action="update.php" method="post">
		<table border="0">
			<?php
			while ($row = mysqli_fetch_assoc($query)) {

			?>
				<input type="hidden" name="id" value="<?php echo $id; ?>" />
				<tr>
					<th colspan="2" align="left">UPDATE DATA RMA</th>
				</tr>

				<tr>
					<td>SN</td>
					<td>
						<input type="text" name="SN" value="<?php echo $row['SN']; ?>" readonly />
					</td>
					<td>&nbsp;</td>
					<td><b>STATUS</b></td>
				</tr>
				<tr>
					<td>MAC Address</td>
					<td><input type="text" name="MAC_address" value="<?php echo $row['MAC_address']; ?>" readonly /></td>
					<td>&nbsp;</td>
					<td rowspan="3">
						<input type=radio name='status' id='status1' value='Functional Test'>Pending Functional Test<br>
						<input type=radio name='status' id='status2' value='Repair Terminal'>Pending Repair Terminal<br>
						<input type=radio name='status' id='status3' value='Repair Card'>Pending Repair Card<br>
						<input type=radio name='status' id='status4' value='Keyloading'>Pending KeyLoading<br>
						<input type=radio name='status' id='status5' value='Shipment'>Pending Shipment<br>
						<input type=radio name='status' id='status6' value='Complete'>Complete<br>
						<input type=radio name='status' id='status7' value='OnHold'>On Hold
					</td>
				</tr>
				<tr>
					<td>Generic Article Number</td>
					<td><input type="text" name="Generic_article_nr" value="<?php echo $row['Generic_article_nr']; ?>" readonly /></td>
				</tr>
				<tr>
					<td>Manufacturer Part Number</td>
					<td><input type="text" name="Manufacturer_part_number" value="<?php echo $row['Manufacturer_part_number']; ?>" /></td>
				</tr>
				<tr>
					<td>Verification By (RMA Team)</td>
					<td><input type="text" size="30" name="verification_rma" value="<?php echo $row['verification_rma']; ?>" /></td>
				</tr>
				<tr>
					<td>Verification By (Mainline)</td>
					<td><input type="text" size="30" name="verification_ml" value="<?php echo $row['verification_ml']; ?>" /></td>
				</tr>
				<tr>
					<td>SN Main Card</td>
					<td><input type="text" name="sn_maincard" value="<?php echo $row['sn_maincard']; ?>" /></td>
				</tr>
				<tr>
					<td>Factory test 2 results</td>
					<td>
						<input type="text" size="50" name="Factory_test_to_results" value="<?php echo $row['Factory_test_to_results']; ?>" />
					</td>

				</tr>
				<tr>
					<td>FCT Defect</td>
					<td><input type="text" size="50" name="fct_defect" value="<?php echo $row['fct_defect']; ?>" /></td>
				</tr>

				<tr>
					<td>Other Tests</td>
					<td><input type="text" size="30" name="Other_tests" value="<?php echo $row['Other_tests']; ?>" /></td>
				</tr>
				<tr>
					<td>repair change Mainline</td>
					<td><input type="text" size="30" name="repair_1" value="<?php echo $row['repair_1']; ?>" /></td>
					<td><input type="text" size="30" name="repair_2" value="<?php echo $row['repair_2']; ?>" /></td>
					<td><input type="text" size="30" name="repair_3" value="<?php echo $row['repair_3']; ?>" /></td>
					<td><input type="text" size="30" name="repair_4" value="<?php echo $row['repair_4']; ?>" /></td>
					<td><input type="text" size="30" name="repair_5" value="<?php echo $row['repair_5']; ?>" /></td>
				</tr>
				<tr>
					<td>PCBA Test Results</td>
					<td><input type="text" size="30" name="PCBA_test_results" value="<?php echo $row['PCBA_test_results']; ?>" /></td>
				</tr>
				<tr>
					<td>repair change PCB</td>
					<td><input type="text" size="30" name="repair_6" value="<?php echo $row['repair_6']; ?>" /></td>
					<td><input type="text" size="30" name="repair_7" value="<?php echo $row['repair_7']; ?>" /></td>
					<td><input type="text" size="30" name="repair_8" value="<?php echo $row['repair_8']; ?>" /></td>
					<td><input type="text" size="30" name="repair_9" value="<?php echo $row['repair_9']; ?>" /></td>
					<td><input type="text" size="30" name="repair_10" value="<?php echo $row['repair_10']; ?>" /></td>
				</tr>
				<tr>
					<td>Action Repair/Change</td>
					<td align='left'>
						<textarea rows='5' cols='45' name='Repair_actions_done'><?php echo $row['Repair_actions_done']; ?></textarea>
					</td>
				</tr>


				<tr>
					<td>Hacking Inspected</td>
					<td><input type="text" size="30" name="Hacking_inspected" value="<?php echo $row['Hacking_inspected']; ?>" /></td>
				</tr>
				<tr>
					<td>Reception Date</td>
					<td><input type="text" size="30" name="Reception_date" value="<?php echo $row['Reception_date']; ?>" /></td>
				</tr>
				<tr>
					<td>Communication of the RMA Report to WL</td>
					<td><input type="text" size="30" name="Communication_of_the_RMA_report_to_WL" value="<?php echo $row['Communication_of_the_RMA_report_to_WL']; ?>" /></td>
				</tr>
				<tr>
					<td>Comments Manufacturer</td>
					<td align='left'>
						<textarea rows='5' cols='45' name='Comments_manufacturer'><?php echo $row['Comments_manufacturer']; ?></textarea>
					</td>
				</tr>

				<tr>
					<td>&nbsp;</td>
					<td><input type="submit" value="Simpan" name="simpan" /></td>
				</tr>
			<?php
			}
			?>
		</table>
	</form>
</body>

</html>