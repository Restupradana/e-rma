<!DOCTYPE html>
<html lang="en">

<head>
	<title>E-RMA : UPLOAD DATA CUST. - COMMON RMA</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="stylesheet" href="bootstrap.min.css" />
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<style>
		.row.content {
			height: 1500px;
		}

		.sidenav {
			background-color: #f1f1f1;
			height: 100%;
		}

		footer {
			background-color: #555;
			color: white;
			padding: 15px;
		}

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
			background-color: #f2f2f2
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
					<li><a href="uploadccr.php">FRU RMA PCBA CARD INGENICO</a></li>
					<li><a href="rma_common.php">
							<h3><b>>>COMMON RMA</b></h3>
						</a></li>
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
				<h2>RMA COMMON</h2>
				<hr>

				<table width="100%">
					<tr>
						<td valign="top" width="50%">
							<fieldset>
								<?php
								error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
								// Perbaikan: gunakan tanda kutip pada indeks POST
								if (isset($_POST['upload'])) {
									include "upload_rma.php";
								} elseif (isset($_POST['truncate'])) {
									include "koneksi.php";
									// Perbaikan: pakai mysqli, karena mysql_ sudah deprecated
									$trun = mysqli_query($conn, "TRUNCATE TABLE tb_customer") or die("Gagal kosongkan table");
									if ($trun) {
										echo "Truncate data berhasil &nbsp;<a href='?pg=index.php'>refresh</a>";
									} else {
										echo "Truncate data gagal &nbsp;<a href='index.php'>refresh</a>";
									}
								} else {
								?>
									<form name="upload" enctype="multipart/form-data" action="rma_common.php" id="upload" method="post">
										<input type="hidden" name="div" value="<?php echo isset($_GET['ref']) ? htmlspecialchars($_GET['ref']) : ''; ?>">
										<table width="auto">
											<tr>
												<td>Browse Excel (make sure your file in <b>.xls</b>)</td>
												<td><input size="30" type="file" name="userfile" required></td>
											</tr>
											<tr>
												<td>&nbsp;</td>
												<td>
													<input type="submit" onclick="return confirm('Are you sure to upload data?')" name="upload" value="Upload">
												</td>
											</tr>
											<tr>
												<td>&nbsp;</td>
											</tr>
											<tr>
												<td colspan="2">CLICK LINK BELOW TO SHOW THE RESULT</td>
											</tr>
											<tr>
												<td><a href="view_rma_common.php">VIEW DATA</a></td>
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
			</div>
		</div>
	</div>

	<footer class="container-fluid">
		<p>TEC INDONESIA</p>
	</footer>

</body>

</html>