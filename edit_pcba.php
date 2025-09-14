<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="js/jquery-ui.css" type="text/css"/>
<script src="js/jquery-1.10.2.js" type="text/javascript"></script>
<script src="js/jquery-ui.js" type="text/javascript"></script>
<script>
  $(function() {
    $( "#datepicker" ).datepicker();
  });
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
		}

		th, td {
			padding: 8px;
			font-size: 90%;	
		}

		tr:nth-child(even){background-color: #f2f2f2}

		th {
			background-color: #4CAF50;
			color: white;
		}
</style>	

</head>
<body OnLoad="document.myform.repair_1.focus();">
	<?php include 'header.php'; ?>
	<br>
	<?php
		include "koneksi.php";
		$id=$_GET['id'];
	
		$query=mysql_query("select * from tb_pcba where id='$id'");
	?>
	<form name="myform" action="update_pcba_card.php" method="post" onsubmit="return validasi_input(this)">
		<table border="0">
		<?php
			while($row=mysql_fetch_array($query)){
		?>
			<input type="hidden" name="id" value="<?php echo $id;?>"/>
			<tr>
				<th colspan="3" align="left">UPDATE DATA RMA PCBA CARD</th>
			</tr>
			<tr>
				<td>Job_No</td>
				<td><input type="text" name="job_number" value="<?php echo $row['job_number'];?>" readonly/></td>
				<td>&nbsp;</td>
				<td><b>Status<b></td>
			</tr>
			<tr>
				<td>SN</td>
				<td><input type="text" name="item_supplier_sn" value="<?php echo $row['item_supplier_sn'];?>" readonly/></td>
				<td>&nbsp;</td>
				<td>
						<input type=radio name='status' id='status1' value='Functional Test'/>ML Test<br>
						<input type=radio name='status' id='status2' value='Repair Card'/>PCBA Repair <br>
						<input type=radio name='status' id='status3' value='Functional Test1'/>XJTAG<br>
						<input type=radio name='status' id='status4' value='Complete'/>Complete <br>
				</td>
			</tr>
			<tr>
				<td>Repair</td>
				<td align='left'>
					<select  name="repair_1" id="repair_1">
						<option><?php echo $row['repair_1'];?></option>
								<option>&nbsp;</option>
								<option>Change_Battery	</option>
								<option>Change_BGA_U3	</option>
								<option>Change_BGA_U4	</option>
								<option>Change BGA U8	</option>
								<option>Change BGA U9	</option>
								<option>Change BGA U12	</option>
								<option>Change BGA U13	</option>
								<option>Change BGA U14	</option>
								<option>Change BGA U17	</option>
								<option>Change B2	</option>
								<option>Change D47	</option>
								<option>Change D49	</option>
								<option>Change J1	</option>
								<option>Change J2	</option>
								<option>Change J3	</option>
								<option>Change J5	</option>
								<option>Change J7	</option>
								<option>Change J8	</option>
								<option>Change J9	</option>
								<option>Change L2	</option>
								<option>Change P1	</option>
								<option>Change P2	</option>
								<option>Change P123_P124	</option>
								<option>Change SW3	</option>
								<option>Change SW4	</option>
								<option>Change SW6	</option>
								<option>Change T2	</option>
								<option>Change TR1	</option>
								<option>Change U1	</option>
								<option>Change U2	</option>
								<option>Change U3	</option>
								<option>Change U4	</option>
								<option>Change U5	</option>
								<option>Change U7	</option>
								<option>Change U8	</option>
								<option>Change U9	</option>
								<option>Change U10	</option>
								<option>Change U11	</option>
								<option>Change U13	</option>
								<option>Change U14	</option>
								<option>Change U16	</option>
								<option>Change U17	</option>
								<option>Change U18	</option>
								<option>Change U21	</option>
								<option>Change V18	</option>
								<option>Change X3	</option>
					</select>
				</td>
			</tr>
			<td>&nbsp;</td>
			<tr>
				<td>&nbsp;</td>
				<td><input type="submit" value="Simpan" name="simpan"/></td>
				<td>&nbsp;</td>
			</tr>
		<?php
			}
		?>
		</table>
	</form>
	
</body>
</html>