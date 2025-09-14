<!DOCTYPE html>
<html lang="en">

<head>
	<title>E-RMA : UPLOAD DATA CUST. - RMA PCBA</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>

	<style>
		/* Set height of the grid so .sidenav can be 100% (adjust if needed) */
		.row.content {
			height: 1500px;
		}

		/* Set gray background color and 100% height */
		.sidenav {
			background-color: #f1f1f1;
			height: 100%;
		}

		/* Set black background color, white text and some padding */
		footer {
			background-color: #555;
			color: white;
			padding: 15px;
		}

		/* On small screens, set height to 'auto' for sidenav and grid */
		@media screen and (max-width: 767px) {
			.sidenav {
				height: auto;
				padding: 15px;
			}

			.row.content {
				height: auto;
			}
		}

		.img-responsive {
			max-width: 60px;
			display: block;
			height: auto;
			float: left;
			margin: 5px;
		}

		table {
			border-collapse: collapse;
			width: 100%;
		}

		th,
		td {
			padding: 4px;
			font-size: 100%;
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

	<div class="container-fluid">
		<div class="row content">
			<div class="col-sm-3 sidenav">
				<h3>
					<center>TIE RMA<br>MONITORING STATUS</center>
				</h3>
				<ul class="nav nav-pills nav-stacked">
					<li class="active"><a href="#">HOME</a></li>
					<li><a href="index.php">RMA INGENICO</a></li>
					<li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
					<li><a href="common.php">COMMON RMA</a></li>
				</ul><br>

				<ul class="nav nav-pills nav-stacked">
					<li class="active"><a href="#">TRACEABILITY</a></li>
					<li><a href="byrma.php">BY RMA NO</a></li>
					<li><a href="byperiod.php">BASED ON PERIOD</a></li>
				</ul><br>

				<ul class="nav nav-pills nav-stacked">
					<li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
					<li><a href="yomani1.php">RMA INGENICO</a></li>
					<li>
						<a href="uploadccr.php">
							<h3><b>>>FRU RMA PCBA CARD <img src="../img/ingenico.png" width="100" height="45" alt="Ingenico"></b></h3>
						</a>
					</li>
					<li><a href="rma_common.php">COMMON RMA</a></li>
				</ul><br>

				<ul class="nav nav-pills nav-stacked">
					<li class="active"><a href="#">REPORT</a></li>
					<li><a href="yom_rpt1.php">RMA INGENICO</a></li>
					<li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
					<li><a href="rma_rpt1.php">COMMON RMA</a></li>
				</ul><br>
			</div>

			<div class="col-sm-9">
				<h4><small>UPLOAD DATA FROM CUSTOMER</small></h4>
				<h2><b>FRU RMA PCBA CARD </b><img src="../img/ingenico.png" width="130" height="60" alt="Ingenico"></h2>
				<hr>

				<table width="100%">
					<tr>
						<td valign="top" width="50%">
							<fieldset>
								<?php
								error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
								include "koneksi.php"; // koneksi mysqli harus ada di sini

								if (isset($_POST['upload'])) {
									include "uploadpcbain.php";
								} elseif (isset($_POST['truncate'])) {
									if ($conn->query("TRUNCATE TABLE tb_pcbain")) {
										echo "Truncate data berhasil &nbsp;<a href='uploadccr.php'>refresh</a>";
									} else {
										echo "Truncate data gagal: " . $conn->error . " &nbsp;<a href='uploadccr.php'>refresh</a>";
									}
								} else {
								?>
									<form name="upload" enctype="multipart/form-data" action="uploadccr.php" id="upload" method="post">
										<input type="hidden" name="div" value="<?php echo htmlspecialchars($_GET['ref'] ?? '', ENT_QUOTES); ?>">
										<table width="auto">
											<tr>
												<td>Browse Excel (make sure your file in <b>.xls</b>)</td>
												<td>
													<input size="30" type="file" name="userfile" required>
												</td>
											</tr>
											<tr>
												<td>&nbsp;</td>
												<td>
													<input type="submit" onclick="return confirm('Sure the data is correct and want to upload?')" name="upload" value="Upload">
													<!-- <input type="submit" onclick="return confirm('Are you sure to truncate data?')" name="truncate" value="Truncate Data"> -->
												</td>
											</tr>
											<tr>
												<td>&nbsp;</td>
											</tr>
											<tr>
												<td colspan="2">CLICK LINK BELOW TO SHOW THE RESULT</td>
											</tr>
											<tr>
												<td><a href="view_pcbain.php">VIEW DATA</a></td>
											</tr>
										</table>
									</form>
								<?php
								}
								?>
							</fieldset>
						</td>
					</tr>
				</table>


				<p><b>N.B. - </b></p>
				<ul>
					<li>1. <a href="pcbaingenico.xls">sample PCBA excel file</a></li>
					<li>2. After download, change the cell values and upload it again.</li>
					<li>3. Do not increase or decrease number of columns of the excel file. Otherwise, although it will display the data from the excel file, it can't store data into database.</li>
				</ul>
			</div>
		</div>
	</div>

	<footer class="container-fluid">
		<p>TEC INDONESIA</p>
	</footer>

</body>

</html>