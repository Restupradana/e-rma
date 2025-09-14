<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Data Repair</title>
	<style>
		body {
			background-position: center center !important;
			background-repeat: no-repeat !important;
			background-attachment: fixed;
			font-family: Arial, sans-serif;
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
			width: 100%;
			border-collapse: collapse;
			margin-top: 20px;
		}
		th, td {
			padding: 8px;
			border: 1px solid #ccc;
			font-size: 90%;
		}
		tr:nth-child(even) {
			background-color: #f2f2f2;
		}
		th {
			background-color: #4CAF50;
			color: white;
		}
		.back-link {
			margin-top: 20px;
			display: inline-block;
			text-decoration: none;
			color: #4CAF50;
			font-weight: bold;
		}
	</style>
</head>
<body>

<a class="back-link" href='index.php'>&laquo; BACK</a>
<h2>DETAILS DATA REPAIR</h2>

<?php
include "koneksi.php";

// Gunakan mysqli
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM tb_cust WHERE status = 'Repair Card'";
$result = $conn->query($sql);

if ($result->num_rows > 0): ?>
	<table>
		<tr>
			<th>No</th>
			<th>Date</th>
			<th>SN</th>
			<th>MAC Address</th>
			<th>RMA Counter</th>
			<th>Fault Code</th>
			<th>Comments Personalisation</th>
			<th>RMA Nr</th>
			<th>Rak Position</th>
		</tr>
		<?php
		$no = 1;
		while($row = $result->fetch_assoc()):
		?>
		<tr>
			<td align='center'><?= $no++; ?></td>
			<td><?= htmlspecialchars($row['tanggal']); ?></td>
			<td><?= htmlspecialchars($row['SN']); ?></td>
			<td><?= htmlspecialchars($row['MAC_address']); ?></td>
			<td><?= htmlspecialchars($row['RMA_counter']); ?></td>
			<td><?= htmlspecialchars($row['Fault_code']); ?></td>
			<td><?= htmlspecialchars($row['Comments_personalisation']); ?></td>
			<td><?= htmlspecialchars($row['RMA_nr']); ?></td>
			<td><?= htmlspecialchars($row['rak']); ?></td>
		</tr>
		<?php endwhile; ?>
	</table>
<?php else: ?>
	<p>No repair data found.</p>
<?php endif;

$conn->close();
?>

<a class="back-link" href='index.php'>&laquo; BACK</a>

</body>
</html>
