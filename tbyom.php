<?php
// koneksi.php sudah di-include di awal
include "koneksi.php";
?>
<!DOCTYPE html>
<html>

<head>
	<link rel="stylesheet" href="js/jquery-ui.css" type="text/css" />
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
			margin: 50px;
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
		}

		th,
		td {
			padding: 8px;
			font-size: 90%;
			background-color: #f2f2f2
		}

		tr,
		td:nth-child(even) {
			background-color: #f2f2f2
		}

		th {
			background-color: #0080ff;
			color: white;
		}

		.button {
			display: inline-block;
			border-radius: 4px;
			background-color: yellow;
			border: none;
			color: black;
			text-align: center;
			font-size: 18px;
			padding: 10px;
			width: 200px;
			transition: all 0.5s;
			cursor: pointer;
			margin: 5px;
		}

		.button span {
			cursor: pointer;
			display: inline-block;
			position: relative;
			transition: 0.5s;
		}

		.button span:after {
			content: '\00bb';
			position: absolute;
			opacity: 0;
			top: 0;
			right: -20px;
			transition: 0.5s;
		}

		.button:hover span {
			padding-right: 15px;
		}

		.button:hover span:after {
			opacity: 1;
			right: 0;
		}

		h3 {
			color: white;
			background-color: #669999;
			padding: 10px 14px;
		}
	</style>
</head>

<body bgcolor='#66ffd9'>
	<h1>TB-CONFIGURATION</h1>
	<h3>Overview HW Config Number Internal</h3>
	<!-- Tombol navigasi -->
	<a href='tbyom.php'><button class="button"><span>YOMANI II & III</span></button></a>
	<a href='tbyom2.php'><button class="button"><span>YOMANI MU & NFC</span></button></a>
	<a href='#'><button class="button"><span>YOMOVA</span></button></a>
	<a href='#'><button class="button"><span>YONEO</span></button></a>
	<a href='tbup.php'><button class="button"><span>VALINA</span></button></a>

	<br><br>
	<h4>MODEL YOMANI II & III</h4>
	<form method='POST' action=''>
		<table>
			<tr>
				<td>PN</td>
				<td><input type="text" size="20" name="model_N" required></td>
				<td>OLD TB(HW Config No)</td>
				<td>
					<select name="id2">
						<?php
						$sql = "SELECT DISTINCT hw_config, id2 FROM tb_yomani ORDER BY hw_config ASC";
						$hasil = mysqli_query($kon, $sql);
						while ($data = mysqli_fetch_assoc($hasil)) {
							echo "<option value='{$data['id2']}'>{$data['hw_config']}</option>";
						}
						?>
					</select>
				</td>
				<td>NEW TB(HW Config)</td>
				<td>
					<select name="id3">
						<?php
						$sql = "SELECT DISTINCT hw_config, id3 FROM tb_yomani ORDER BY hw_config ASC";
						$hasil = mysqli_query($kon, $sql);
						while ($data = mysqli_fetch_assoc($hasil)) {
							echo "<option value='{$data['id3']}'>{$data['hw_config']}</option>";
						}
						?>
					</select>
				</td>
				<td><input type="submit" name="search" value="Search"></td>
			</tr>
		</table>
	</form>
	<br>

	<?php
	if (isset($_POST['search'])) {
		$model_N = mysqli_real_escape_string($kon, $_POST['model_N']);
		$id2 = intval($_POST['id2']);
		$id3 = intval($_POST['id3']);

		echo "<b>PART LIST TB-UP PN: $model_N</b> from <b>TB0$id2</b> to <b>TB0$id3</b>";

		// Query data utama
		$query = mysqli_query($kon, "SELECT * FROM tb_yomani 
            WHERE model_N LIKE '%$model_N%' 
            AND id3 BETWEEN $id2 AND $id3 
            ORDER BY id3 DESC");

		// Total waktu
		$query2 = mysqli_query($kon, "SELECT SUM(standard_time) AS total_time 
            FROM tb_yomani 
            WHERE model_N LIKE '%$model_N%' 
            AND id3 BETWEEN $id2 AND $id3");
		$row2 = mysqli_fetch_assoc($query2);

		// Total harga
		$query1 = mysqli_query($kon, "SELECT SUM(price) AS total_price 
            FROM tb_yomani 
            WHERE model_N LIKE '%$model_N%' 
            AND id3 BETWEEN $id2 AND $id3");
		$row1 = mysqli_fetch_assoc($query1);
	?>
		<table>
			<tr>
				<td>Standard Time</td>
				<td>:</td>
				<td><b><?php echo $row2['total_time'] ?? 0; ?> Second</b></td>
			</tr>
			<tr>
				<td>Total Price</td>
				<td>:</td>
				<td><b>$ <?php echo $row1['total_price'] ?? 0; ?></b></td>
			</tr>
		</table>
		<br>
		<table border="1">
			<tr>
				<th>No</th>
				<th>TB No</th>
				<th>Description</th>
				<th>New Part No</th>
				<th>Part Description</th>
				<th>Location</th>
				<th>Standard Time</th>
				<th>Price</th>
			</tr>
		<?php
		$no = 1;
		while ($row = mysqli_fetch_assoc($query)) {
			echo "<tr>
                        <td>$no</td>
                        <td>{$row['hw_config']}</td>
                        <td>{$row['description']}</td>
                        <td>{$row['new_PN']}</td>
                        <td>{$row['new_part_desc']}</td>
                        <td>{$row['location']}</td>
                        <td>{$row['standard_time']}</td>
                        <td>{$row['price']}</td>
                      </tr>";
			$no++;
		}
	}
		?>
		</table>
</body>

</html>