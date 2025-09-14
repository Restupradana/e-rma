<!DOCTYPE html>
<html>
<html>
<head>
<link rel="stylesheet" href="js/jquery-ui.css" type="text/css"/>
<script src="libs/jquery.min.js"></script>
<script src="js/jquery-1.10.2.js" type="text/javascript"></script>
<script src="js/jquery-ui.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="js/sweetalert.css">
<script type="text/javascript" src="js/sweetalert.min.js"></script>
<script>
  $(function() {
    $( "#datepicker" ).datepicker();
  });
  function PreviewImage() {
				var oFReader = new FileReader();
				oFReader.readAsDataURL(document.getElementById("uploadImage").files[0]);

				oFReader.onload = function (oFREvent) {
				document.getElementById("uploadPreview").src = oFREvent.target.result;
				};
				};
				
</script>
<style>
		body {
					background-position: center center !important;
					background-repeat: no-repeat !important;
					background-attachment: fixed;}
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
			width: 90%;
		}

		th, td {
			padding: 10px;
			font-size: 90%;	
			background-color: #f2f2f2
		}

		tr,td:nth-child(even){background-color: #f2f2f2}

		th {
			background-color: #0080ff;
			color: white;
		}
		h3 {
			color:white;
			background-color: #669999;
			padding: 10px 14px;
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
	</style>
</head>
<body bgcolor='#66ffd9' onsubmit="return validateForm()">
	<a href='index.php'><button class="button" style="vertical-align:middle"><span>BACK</span></button></a>
	<h3>Update Finding</h3>
	<?php
		include "koneksi.php";
		$id=$_GET['id'];
		$query=mysql_query("select * from tb_yom2 where id='$id'");
		?>
	<form action="update_data_mu.php" method="post" enctype="multipart/form-data" name="myForm">
		<table border="0">
				<tr>
					<td>
						<table>
							<?php
							while($row=mysql_fetch_array($query)){
							?>
							<input type="hidden" name="id" value="<?php echo $id;?>"/>
							<tr>
										<td>HW Config</td>
										<td>:</td>
										<td colspan=2><?php echo $row['hw_config'];?></td>
							</tr>
							<tr>
									<td>Implementation Date</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['Implementation_date'];?>
									</td>
							</tr>
							<tr>
									<td>Implementation Status</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['Implementation_status'];?>
									</td>
							</tr>
							<tr>
									<td>Description</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['description'];?>
									</td>
							</tr>
							<tr>
									<td>Terminal SN</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['terminal_sn'];?>
									</td>
							</tr>
							<tr>
									<td>Model</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['model_N'];?>
									</td>
							</tr>
							<tr>
									<td>ETI/SBSI</td>
									<td>:</td>
									<td align='left' colspan=2>
											<?php echo $row['eti_sbsi'];?>
									</td>
							</tr>
							<tr>
									<td>New PN</td>
									<td>:</td>
									<td align='left' colspan=2>
											<textarea rows='2' cols='35' name='new_PN'><?php echo $row['new_PN'];?></textarea>
									</td>
							</tr>
							<tr>
									<td>Part Desc</td>
									<td>:</td>
									<td align='left' colspan=2>
											<textarea rows='3' cols='35' name='new_part_desc'><?php echo $row['new_part_desc'];?></textarea>
									</td>
							</tr>
							<tr>
									<td>Manufacturer</td>
									<td>:</td>
									<td align='left' colspan=2>
											<input type='text' name='manufacturer' value='<?php echo $row['manufacturer'];?>'>
									</td>
							</tr>
							<tr>
									<td>Location</td>
									<td>:</td>
									<td align='left' colspan=2>
											<input type='text' name='location' value='<?php echo $row['location'];?>'>
									</td>
							</tr>
							<tr>
									<td>Standard Time</td>
									<td>:</td>
									<td align='left' colspan=2>
											<input type='text' name='standard_time' value='<?php echo $row['standard_time'];?>'>Second
									</td>
							</tr>
							<tr>
									<td>Price</td>
									<td>:</td>
									<td align='left' colspan=2>
											$<input type='text' name='price' value='<?php echo $row['price'];?>'>
									</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>
									<input type="submit" name="Update" value="Update">
								</td>
							</tr>
						</table>	
							<?php
								}
								?>
					</td>
				</tr>
		</table>	
	</form>
	<iframe width=174 height=189 name="gToday:normal:calender/normal.js" id="gToday:normal:calender/normal.js" src="calender/ipopeng.htm" scrolling="no" frameborder="0" style="visibility:visible; z-index:999; position:absolute; top:-500px; left:-500px;"></iframe>
</body>
</html>