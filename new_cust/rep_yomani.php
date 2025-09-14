<!DOCTYPE html>
<html>
<head>
	<title>Export RMA Report</title>
	<style>
		body {
			background-image: url('picture/backgrounds.jpg');
			background-position: center center !important;
			background-repeat: no-repeat !important;
			background-attachment: fixed;
			font-family: Arial, sans-serif;
		}
		input[type="text"] {
			padding: 10px;
			margin: 20px 10px 10px 0;
			font-size: 16px;
			width: 300px;
		}
		button {
			padding: 10px 20px;
			font-size: 16px;
			cursor: pointer;
			background-color: #4CAF50;
			color: white;
			border: none;
			border-radius: 4px;
		}
		button:disabled {
			background-color: #aaa;
			cursor: not-allowed;
		}
	</style>
</head>
<body>

	<!-- Form input pencarian -->
	<form method="GET" action="" onsubmit="return validateForm()">
		<input type="text" name="q" id="q" placeholder="Masukkan RMA Number" oninput="checkInput()">
		<button type="submit" id="submitBtn" disabled>Make Report</button>
	</form>

	<script>
		function checkInput() {
			var q = document.getElementById("q").value.trim();
			document.getElementById("submitBtn").disabled = (q === "");
		}

		function validateForm() {
			var q = document.getElementById("q").value.trim();
			if (q === "") {
				alert("Silakan isi RMA Number terlebih dahulu!");
				return false;
			}
			return true;
		}
	</script>

	<!-- Bagian PHP -->
	<?php
	if (isset($_GET['q']) && $_GET['q']) {
		$conn = mysqli_connect("localhost", "root", "", "db_rma");
		if (!$conn) {
			die("Koneksi gagal: " . mysqli_connect_error());
		}

		$q = mysqli_real_escape_string($conn, $_GET['q']);
		$sql = "SELECT * FROM tb_cust WHERE RMA_nr LIKE '%$q%'";
		$result = mysqli_query($conn, $sql);

		if (mysqli_num_rows($result) > 0) {
			header("Content-Type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=export_rma_data.xls");
			echo '<table border="1">
			<tr>
				<th>Generic_article_nr</th>
				<th>SN</th>
				<th>MAC_address</th>
				<th>RMA_counter</th>
				<th>Blue_sticker</th>
				<th>Fault_nr</th>
				<th>Fault_code</th>
				<th>Factory_test_results</th>
				<th>Tamper_msg</th>
				<th>Creation_date</th>	
				<th>Name_of_operator</th>
				<th>Comments_personalisation</th>
				<th>GO_AWL</th>
				<th>Comment_AWL</th>	
				<th>RMA_nr</th>
				<th>Manufacturer_part_number</th>
				<th>Factory_test_2_results</th>
				<th>PCBA_test_results</th>
				<th>Other_tests</th>
				<th>Repair_actions_done</th>
				<th>Hacking_inspected</th>
				<th>Reception_date</th>
				<th>Weekcode</th>
				<th>Communication_of_the_RMA_report_to_WL</th>
				<th>Warranty</th>
				<th>Comments_manufacturer</th>	
			</tr>';
			while ($row = mysqli_fetch_assoc($result)) {
				echo "<tr>
					<td>" . strtoupper($row['Generic_article_nr']) . "</td>
					<td>{$row['SN']}</td>
					<td>{$row['MAC_address']}</td>
					<td>{$row['RMA_counter']}</td>
					<td>{$row['Blue_sticker']}</td>
					<td>{$row['Fault_nr']}</td>
					<td>{$row['Fault_code']}</td>
					<td>{$row['Factory_test_results']}</td>
					<td>{$row['Tamper_msg']}</td>
					<td>{$row['Creation_date']}</td>
					<td>{$row['Name_of_operator']}</td>
					<td>{$row['Comments_personalisation']}</td>
					<td>{$row['GO_AWL']}</td>
					<td>{$row['Comment_AWL']}</td>
					<td>{$row['RMA_nr']}</td>
					<td>" . strtoupper($row['Manufacturer_part_number']) . "</td>
					<td>{$row['Factory_test_to_results']}</td>
					<td>{$row['PCBA_test_results']}</td>
					<td>{$row['Other_tests']}</td>
					<td>{$row['repair_1']}<br style='mso-data-placement:same-cell;' />
						{$row['repair_2']}<br style='mso-data-placement:same-cell;' />
						{$row['repair_3']}<br style='mso-data-placement:same-cell;' />
						" . nl2br($row['Repair_actions_done']) . "<br style='mso-data-placement:same-cell;' /></td>
					<td>{$row['Hacking_inspected']}</td>
					<td>{$row['Reception_date']}</td>
					<td>{$row['weekcode']}</td>
					<td>{$row['Communication_of_the_RMA_report_to_WL']}</td>
					<td>{$row['warranty']}</td>
					<td>{$row['Comments_manufacturer']}</td>
				</tr>";
			}
			echo '</table>';
		} else {
			echo "<p style='color: red;'>Data tidak ditemukan!</p>";
		}
		mysqli_close($conn);
	}
	?>

</body>
</html>
