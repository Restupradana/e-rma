<!DOCTYPE html>
<html>
<head>
	<style>
body {background-image: url('picture/backgrounds.jpg');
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
<body>
	<?php include 'header.php'; ?>
	<br><br>
	<form name="form1" method="get" action="">
	Search : <input type="text" name="q" id="q"/> <input type="submit" value="Search"/><br><br>
	</form>
<!-- menampilkan hasil pencarian -->
<?php
if(isset($_GET['q']) && $_GET['q']){
	include "koneksi.php";
	$q = $_GET['q'];
	$sql = "select * from tb_cust where SN like '%$q%' or MAC_address like '%$q%' or RMA_nr like '%$q%'";
	
	$result =mysql_query($sql);
	$result1=mysql_query("SELECT count(id) as total FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Functional Test'");
	$result2=mysql_query("SELECT count(id) as total2 FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Repair Terminal'");
	$result3=mysql_query("SELECT count(id) as total3 FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Repair Card'");
	$result4=mysql_query("SELECT count(id) as total4 FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Keyloading'");
	$result5=mysql_query("SELECT count(id) as total5 FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Pending Shipment'");
	$result6=mysql_query("SELECT count(id) as total6 FROM tb_cust WHERE RMA_nr like '%$q%' and status like 'Complete'");
	
//jumlah data
		?>
		
				
		<table border="1">
			<tr>
				<td rowspan='7' align='center'> <h1>Qty RMA<br><br>
				<?php
					$row=mysql_num_rows($result);
					echo "".$row." </h1> \n";
				?></td>
			</tr>
			<tr>
				<td> 
					Pending Functional Test 
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result1);
					echo " &nbsp; <b>".$row['total']." \n</b>";
				?>
				</td>
			</tr>
			<tr>
				<td> 
					Pending Repair Terminal 
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result2);
					echo " &nbsp; <b>".$row['total2']." \n</b>";
				?>
				</td>
			</tr>
			<tr>
				<td> 
					Pending Repair Card 
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result3);
					echo " &nbsp; <b>".$row['total3']." \n</b>";
				?>
				</td>
			</tr>
			<tr>
				<td> 
					Pending KeyLoading 
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result4);
					echo " &nbsp; <b>".$row['total4']." \n</b>";
				?>
				</td>
			</tr>
			<tr>
				<td> 
					Pending Shipment
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result5);
					echo " &nbsp; <b>".$row['total5']." \n</b>";
				?>
				</td>
			</tr>
			<tr>
				<td> 
					Complete
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result6);
					echo " &nbsp; <b>".$row['total6']." \n</b>";
				?>
				</td>
			</tr>
		</table>
		
		<?php
			if(mysql_num_rows($result) > 0){
		?>
		<br>
		<table width="98%" border="1">
						
			<tr>
				<th width="105">Date</th>
				<th width="50">Generic_article_nr</th>
				<th width="40">SN</th>
				<th width="73">MAC_address</th>
				<th width="53">RMA_counter</th>
				<th width="73">Fault_code</th>
				<th width="73">Comments_personalisation</th>
				<th width="53">RMA_nr</th>
				<th width="73">Rak_Position</th>
				<th width="73">Status</th>
				<th width="63">Action</th>	
			</tr>
		<?php
			while($row=mysql_fetch_array($result)){
		?>
			<tr>
				<td><?php echo $row['tanggal'];?></td>
				<td><?php echo ucwords($row['Generic_article_nr']);?></td>
        		<td><?php echo $row['SN'];?></td>
				<td><?php echo $row['MAC_address'];?></td>
				<td><?php echo $row['RMA_counter'];?></td>
				<td><?php echo $row['Fault_code'];?></td>
				<td><?php echo $row['Comments_personalisation'];?></td>
				<td><?php echo $row['RMA_nr'];?></td>
				<td><?php echo $row['rak'];?></td>
				<td><?php echo $row['status'];?></td>
				<td><a href='edit.php?id=<?php echo $row['id']; ?>'><b>UPDATE DATA</b></a></td>
    			</tr>
		<?php
			}
		?>
		</table>
		<?php
			}else{
				echo 'Data not found!';
				}
	}
?>
				<td>
		
</body>
</html>