<!DOCTYPE html>
<html lang="en">

<head>
	<title>E-RMA : REPORT - RMA COMMON</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<style>
		.row.content {
			height: 1500px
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

		li a:hover {
			background-color: #111111;
		}
	</style>
</head>

<body>

	<div class="container-fluid">
		<div class="row content">

			<!-- SIDEBAR -->
			<?php include 'sidebar.php'; ?>

			<!-- MAIN CONTENT -->
			<div class="col-sm-9">
				<h4><small>DOWNLOAD REPORT</small></h4>
				<h2>RMA COMMON</h2>
				<hr>

				<form method="get" action="rep_rma.php" class="mb-4">
					<div class="mb-3">
						<label for="q" class="form-label">Search RMA No / SN:</label>
						<input type="text" name="q" id="q" class="form-control" required placeholder="Masukkan RMA No atau Machine SN" />
					</div>
					<button type="submit" class="btn btn-success">Make Report / Export to Excel</button>
				</form>

			</div> <!-- end main content -->

		</div>
	</div>

	<!-- FOOTER -->
	<?php include 'footer.php'; ?>

</body>

</html>