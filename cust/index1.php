<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<head>
	  <title>E-RMA</title>
	  <meta charset="utf-8">
	  <meta name="viewport" content="width=device-width, initial-scale=1">
	  <script src="js/jquery-1.9.1.min.js" type="text/javascript"></script>
		<script src="js/highcharts.js" type="text/javascript"></script>
		<script src="js/exporting.js" type="text/javascript"></script>
	  <link rel="stylesheet" href="bootstrap.min.css">
	  <link rel="stylesheet" href="tabel.css" />
	  <script src="../js/jquery.min.js"></script>
	  <script src="bootstrap.min.js"></script>
	  
		  <style>
			/* Set height of the grid so .sidenav can be 100% (adjust if needed) */
			.row.content {height: 1500px}
			
			/* Set gray background color and 100% height */
			.sidenav {
			  background-color: #f1f1f1;
			  height: 100%;
			}
			
			/* Set black background color, white text and some padding */
			footer {
			  background-color: #ff3333;
			  color: white;
			  padding: 15px;
			}
			
			/* On small screens, set height to 'auto' for sidenav and grid */
			@media screen and (max-width: 767px) {
			  .sidenav {
				height: auto;
				padding: 15px;
			  }
			  .row.content {height: auto;} 
			}
			table.center {
				width:70%; 
				margin-left:15%; 
				margin-right:15%;
				text-align:center; 
			  }	
		  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row content">
    <div class="col-sm-3 sidenav">
      <h1>RMA Dashboard</h1>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="index.php">HOME</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
		<li><a href="yomani1.php">RMA WORDLINE</a></li>
		<li><a href="rma_common.php">RMA COMMON</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
		<li><a href="yom_rpt1.php">RMA WORDLINE</a></li>
		<li><a href="rma_rpt1.php">RMA COMMON</a></li>
      </ul><br>
    </div>
	
    <div class="col-sm-9">
		
      <h3>RMA WORDLINE</h3>
      <hr>
			<?php include "validation/index.php"; ?>
		<br>
	<hr>	
	<hr>
	<h3>RMA COMMON STATUS</h3>
	<hr>
	<font color="white">
	<table border='0' width='100%'>
		<tr align='center'>
			<td bgcolor='#ff0000' width="200px"> 
				<?php
					include "koneksi.php";
					
					$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where status like 'Open'";
					$query = mysql_query($sql);
					$result = mysql_fetch_array($query);
					echo "<p align='center'><h3>{$result['jumlah']} </h3></p>OPEN<br/>";
				?>
			</td>
			<td>&nbsp;</td>
			<td bgcolor='#ffa64d' width="200px">
				<?php
					include "koneksi.php";
					
					$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where status like 'Pending Report'";
					$query = mysql_query($sql);
					$result = mysql_fetch_array($query);
					echo "<p align='center'><h3>{$result['jumlah']} </h3></p>PENDING REPORT<br/>";
				?>
			</td>
			<td>&nbsp;</td>
			<td bgcolor='#00cc66' width="230px">
				<?php
					include "koneksi.php";
					
					$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where status like 'Close'";
					$query = mysql_query($sql);
					$result = mysql_fetch_array($query);
					echo "<p align='center'><h3>{$result['jumlah']} </h3></p>CLOSED<br/>";
				?>
			</td>
			<td colspan='6'>
				&nbsp;
			</td>
		</tr>
		<tr>
			<td>
				&nbsp;
			</td>
		</tr>
		<tr align='center'>
				<td bgcolor='#bf4040' width="230px">
					Part Defect: <br>
					<?php
							include "koneksi.php";
									
							$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where defect_cat='Part Defect'";
							$query = mysql_query($sql);
							$result = mysql_fetch_array($query);
							echo "<b>{$result['jumlah']}</b>";
						?>
				</td>
				<td>&nbsp;</td>
				<td bgcolor='#884dff' width="230px">
					Component Defective: <br>
					<?php
							include "koneksi.php";
									
							$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where defect_cat='Component Defective'";
							$query = mysql_query($sql);
							$result = mysql_fetch_array($query);
							echo "<b> {$result['jumlah']}</b><br/>";
						?>
				</td>
				<td>&nbsp;</td>
				<td bgcolor='#0077b3' width="230px">
					Customer Mishandling: <br>
					<?php
							include "koneksi.php";
									
							$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where defect_cat='Customer Mishandling'";
							$query = mysql_query($sql);
							$result = mysql_fetch_array($query);
							echo "<b> {$result['jumlah']}</b><br/>";
						?>
				</td>
				<td rowspan='3'><?php include "../common_rma.php"?></td>
			</tr>
			<tr>
				<td colspan='5'></td>
			</tr>
			<tr align='center'>
				<td bgcolor='#3cb371' width="230px">
					Unrepairable: <br>
					<?php
							include "koneksi.php";
									
							$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where defect_cat='Unrepairable'";
							$query = mysql_query($sql);
							$result = mysql_fetch_array($query);
							echo "<b> {$result['jumlah']}</b><br/>";
						?>
				</td>
				<td>&nbsp;</td>
				<td bgcolor='#00bfff' width="230px">
						Missort: <br>
						<?php
							include "koneksi.php";
									
							$sql = "SELECT count(*) AS jumlah FROM tb_all_rma where defect_cat='Missort'";
							$query = mysql_query($sql);
							$result = mysql_fetch_array($query);
							echo "<b><a href='index.php?page=view'> {$result['jumlah']}</a></b><br/>";
						?>
				</td>
		</tr>
	</table>
	</font>
	
    </div>
  </div>
</div>

<footer class="container-fluid">
  <p>@2017 TEC INDONESIA</p>
</footer>

</body>
</html>
