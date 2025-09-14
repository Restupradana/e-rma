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


<?php
// Initialize the session
session_start();
include "koneksi.php";

$tanggal_awal=$_SESSION['tanggal_awal'];
$tanggal_akhir=$_SESSION['tanggal_akhir'];
$query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");

?>
<p>&nbsp;</p>
<button onclick="location.href='byperiod.php'"> BACK <button><br>
<table border="1">
<tr>
	<th>No</th>
	<th>Status</th>
	<th>SN</th>
	<th>MAC_address</th>
	<th>RMA_counter</th>
	<th>Blue_sticker</th>
	<th>Fault_nr</th>
	<th>Fault_code</th>
	<th>Tamper_msg</th>
	<th>Creation_date</th>	
	<th>Name_of_operator</th>
	<th>Comments_personalisation</th>
	<th>GO_AWL</th>
	<th>RMA_nr</th>
	<th>Manufacturer_part_number</th>
	<th>PCBA_test_results</th>
	<th>Repair_actions_done</th>
	<th>Reception_date</th>
	<th>Warranty</th>
</tr>
<?php
$no=0;
while ($row = mysqli_fetch_array($query)) {
	$no++;
	?>
	<tr>
		<td align='center'><?php echo $no;?></td>
		<td><?php echo $row['status'];?></td>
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
		<td><?php echo nl2br($row['Repair_actions_done']);?></td>
		<td><?php echo $row['Reception_date'];?></td>
		<td><?php echo $row['warranty'];?></td>
		
    	</tr>
	<?php
		}
	?>
</table>