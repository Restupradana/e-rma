<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="js/jquery-ui.css" type="text/css"/>
	<script src="js/jquery-1.10.2.js" type="text/javascript"></script>
	<script src="js/jquery-ui.js" type="text/javascript"></script>
	<script>
		$(function() {
			$("#datepicker").datepicker();
		});
	</script>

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
		tr:nth-child(even){
			background-color: #f2f2f2;
		}
		th {
			background-color: #4CAF50;
			color: white;
		}
	</style>	
</head>

<body onload="document.myForm.repair.focus();">
	<?php include 'header.php'; ?>
	<br>

	<?php
		include "koneksi.php";
		$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

		$query = mysqli_query($conn, "SELECT * FROM tb_ccr WHERE id = $id");

		if (!$query || mysqli_num_rows($query) == 0) {
			echo "<p>Data tidak ditemukan.</p>";
			exit;
		}

		$row = mysqli_fetch_assoc($query);
	?>

	<form name="myForm" action="update_data_ccr.php" method="post">
		<table border="0">
			<input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>"/>
			<tr>
				<th colspan="3" align="left">UPDATE DATA RMA CCR</th>
			</tr>
			<tr>
				<td>Repair</td>
				<td><input type="text" name="repair" value="<?php echo htmlspecialchars($row['repair']); ?>" id="repair"></td>
			</tr>
			<tr>
				<td>Complete</td>
				<td><input type="text" name="complete" value="<?php echo htmlspecialchars($row['complete']); ?>"></td>
			</tr>
			<tr>
				<td>Status</td>
				<td>
					<label><input type="radio" name="status" value="Open" <?php if ($row['status'] == 'Open') echo 'checked'; ?>> Open</label>
					<label><input type="radio" name="status" value="Close" <?php if ($row['status'] == 'Close') echo 'checked'; ?>> Close</label>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td><input type="submit" value="Simpan" name="simpan"/></td>
			</tr>
		</table>
	</form>
</body>
</html>
