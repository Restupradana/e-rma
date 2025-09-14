<!DOCTYPE html>
<html>
<title>E-RMA</title>
<head>
	<style>
		h2,h3,p{orphans:3;widows:3; page-break-after:avoid}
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

		.dropdown-content a:hover {background-color: #f1f1f1}

		.dropdown:hover .dropdown-content {
			display: block;
		}

		table {
			border-collapse: collapse;
		}

		th, td {
			padding: 6px;
			font-size: 90%;	
		}

		th {
			background-color: #4CAF50;
			color: white;
		}
		@media screen and (max-width: 767px) {
			  .sidenav {
				height: auto;
				padding: 15px;
			  }
			  .row.content {height: auto;} 
			}
	</style>	
</head>
<body>
	<?php include 'header.php'; ?>
	<center><h3>RMA STATUS MONITORING</h3></center>
	<HR>
	<div>
		<font color="white">
		<table border="0" width='85%'align='center'>
					<tr>
						<td align='center'rowspan='4'>
							<?php include "piegraph.php"?>
						</td>
						
						<td align='center' bgcolor='#bf4040'>
							Pending Functional Test
							<br>
							<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Functional Test'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='verification.php'><img src='picture/button_detail.png' width=90px></a><br/>";
							?>
						</td>
						<td>
							&nbsp;
						</td>
						<td align='center' bgcolor='#884dff'>
							Pending Repair Terminal
							<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Repair Terminal'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='repair.php'><img src='picture/button_detail.png' width=90px></a><br/>";
							?>
						</td>
						<td>
							&nbsp;
						</td>
						<td align='center' bgcolor='#0077b3'>
							Pending Repair Card
							<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Repair Card'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='testing.php'><img src='picture/button_detail.png' width=90px></a><br/>";
							?>
						</td>
					</tr>	
					<tr>
						<td colspan=2>
								&nbsp;
						</td>
					</tr>
					<tr>	
							<td align='center' bgcolor='#3cb371'>
								Pending KeyLoading
								<?php
									include "koneksi.php";
									
									$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Keyloading'";
									$query = mysql_query($sql);
									$result = mysql_fetch_array($query);
									echo "<h4>{$result['jumlah']}</h4><a href='keyloading.php'><img src='picture/button_detail.png' width=90px></a><br/>";
								?>
							</td>
							<td>
								&nbsp;
							</td>
							
							<td align='center' bgcolor='#00bfff'>
								Pending Shipment
								<?php
									include "koneksi.php";
									
									$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Pending Shipment'";
									$query = mysql_query($sql);
									$result = mysql_fetch_array($query);
									echo "<h4>{$result['jumlah']}</h4><a href='packing.php'><img src='picture/button_detail.png' width=90px></a><br/>";
								?>	
							</td>
						
							<td>
								&nbsp;
							</td>
							<td align='center' bgcolor='#00bfff'>
								Complete
								<?php
									include "koneksi.php";
									
									$sql = "SELECT count(*) AS jumlah FROM tb_cust where status like 'Complete'";
									$query = mysql_query($sql);
									$result = mysql_fetch_array($query);
									echo "<h4>{$result['jumlah']}</h4><a href='Complete.php'><img src='picture/button_detail.png' width=90px></a><br/>";
								?>	
							</td>
						</tr>
						
					</tr>
				</font>	
		</table>
	</div>
	<br>
</body>
</html>