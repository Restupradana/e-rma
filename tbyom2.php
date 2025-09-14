<?php
// koneksi database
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
			background-color: #66ffd9;
			background-position: center center;
			background-repeat: no-repeat;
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
	</style>
</head>

<body>
	<h1>TB-CONFIGURATION</h1>
	<h3>Overview HW Config Number Internal</h3>

	<a href='tbyom.php'><button class="button"><span>YOMANI II & III</span></button></a>
	<a href='tbyom2.php'><button class="button"><span>YOMANI MU & NFC</span></button></a>
	<a href='#'><button class="button"><span>YOMOVA</span></button></a>
	<a href='#'><button class="button"><span>YONEO</span></button></a>
	<a href='tbup.php'><button class="button"><span>VALINA</span></button></a>

	<br><br>

	<h4>MODEL YOMANI MU & NFC</h4>
	<form method='POST' action='' name="postform">
		<table>
			<tr>
				<td>PN</td>
				<td><input type="text" size="20" name="model_N" required></td>
				<td>OLD TB(HW Config No)</td>
				<td>
					<select name="id2">
						<?php
						$sql = "SELECT DISTINCT hw_config, id2 FROM tb_yom2 ORDER BY hw_config ASC";
						$hasil = mysqli_query($kon, $sql);
						while ($data = mysqli_fetch_array($hasil)) {
							echo "<option value='{$data['id2']}'>{$data['hw_config']}</option>";
						}
						?>
					</select>
				</td>
				<td>NEW TB(HW Config)</td>
				<td>
					<select name="id3">
						<?php
						$sql = "SELECT DISTINCT hw_config, id3 FROM tb_yom2 ORDER BY hw_config ASC";
						$hasil = mysqli_query($kon, $sql);
						while ($data = mysqli_fetch_array($hasil)) {
							echo "<option value='{$data['id3']}'>{$data['hw_config']}</option>";
						}
						?>
					</select>
				</td>
				<td><input type="submit" name="search" value="Search"></td>
			</tr>
		</table>
	</form>

	<?php
	if (isset($_POST['search'])) {
		$model_N = mysqli_real_escape_string($kon, $_POST['model_N']);
		$id2 = mysqli_real_escape_string($kon, $_POST['id2']);
		$id3 = mysqli_real_escape_string($kon, $_POST['id3']);

		echo "<br><b>PART LIST TB-UP PN: $model_N</b> from <b>TB0$id2</b> to <b>TB0$id3</b><br><br>";

		$query = mysqli_query($kon, "SELECT * FROM tb_yom2 WHERE model_N LIKE '%$model_N%' AND id2 >= '$id2' AND id3 <= '$id3' ORDER BY id3 DESC");

		$query2 = mysqli_query($kon, "SELECT SUM(standard_time) AS total_time FROM tb_yom2 WHERE model_N LIKE '%$model_N%' AND id2 >= '$id2' AND id3 <= '$id3'");
		$row2 = mysqli_fetch_assoc($query2);
		$total_time = number_format($row2['total_time']);

		$query3 = mysqli_query($kon, "SELECT SUM(price) AS total_price FROM tb_yom2 WHERE model_N LIKE '%$model_N%' AND id2 >= '$id2' AND id3 <= '$id3'");
		$row3 = mysqli_fetch_assoc($query3);
		$total_price = number_format($row3['total_price'], 2);

		echo "<table>
            <tr><td>Standard Time</td><td>:</td><td><b>$total_time Second</b></td></tr>
            <tr><td>Total Price</td><td>:</td><td><b>\$ $total_price</b></td></tr>
          </table><br>";

		echo "<table border='1'>
            <tr>
                <th>No</th>
                <th>TB No</th>
                <th>Description</th>
                <th>New Part No</th>
                <th>Part Description</th>
                <th>Location</th>
                <th>Standard Time</th>
                <th>Price</th>
            </tr>";

		$no = 1;
		while ($row = mysqli_fetch_array($query)) {
			echo "<tr>
                <td>$no</td>
                <td>{$row['hw_config']}</td>
                <td>{$row['description']}</td>
                <td>{$row['new_PN']}</td>
                <td>{$row['new_part_desc']}</td>
                <td>{$row['location']}</td>
                <td>{$row['standard_time']}</td>
                <td>\$ " . number_format($row['price'], 2) . "</td>
              </tr>";
			$no++;
		}
		echo "</table>";
	}
	?>
</body>

</html>