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
<h3>Pending Shipment</h3>
<?php
include "koneksi.php";
$query=mysql_query("select * from tb_cust where status like 'Pending Shipment'");

?>
<table width="100%" border="1">
<tr>
	<th width="40">No</th>
	<th width="40">SN</th>
	<th width="73">MAC_address</th>
	<th width="73">RMA_counter</th>
	<th width="73">Blue_sticker</th>
	<th width="73">Fault_nr</th>
	<th width="73">Fault_code</th>
	<th width="73">Tamper_msg</th>
	<th width="73">Creation_date</th>	
	<th width="73">Name_of_operator</th>
	<th width="73">Comments_personalisation</th>
	<th width="73">GO_AWL</th>
	<th width="73">RMA_nr</th>
	<th width="73">Manufacturer_part_number</th>
	<th width="73">PCBA_test_results</th>
	<th width="73">Repair_actions_done</th>
	<th width="73">Reception_date</th>
</tr>
<?php
$no=0;
while($row=mysql_fetch_array($query)){
	$no++;
	?>
	<tr>
		<td align='center'><?php echo $no;?></td>
        <td><?php echo $row['SN'];?></td>
		<td><?php echo $row['MAC_address'];?></td>
		<td align='center'><?php echo $row['RMA_counter'];?></td>
		<td align='center'><?php echo $row['Blue_sticker'];?></td>
		<td align='center'><?php echo $row['Fault_nr'];?></td>
		<td><?php echo $row['Fault_code'];?></td>
		<td><?php echo $row['Tamper_msg'];?></td>
		<td><?php echo $row['Creation_date'];?></td>
		<td><?php echo $row['Name_of_operator'];?></td>
		<td><?php echo $row['Comments_personalisation'];?></td>
		<td align='center'><?php echo $row['GO_AWL'];?></td>
		<td><?php echo $row['RMA_nr'];?></td>
		<td><?php echo $row['Manufacturer_part_number'];?></td>
		<td align='center'><?php echo $row['PCBA_test_results'];?></td>
		<td><?php echo $row['Repair_actions_done'];?></td>
		<td><?php echo $row['Reception_date'];?></td>
		
    	</tr>
	<?php
		}
	?>
</table>