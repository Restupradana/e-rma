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
	Search By JOB/RMA No. or Item Supplier SN: <input type="text" placeholder="Insert RMA No. / Supplier SN name="q" id="q"/> <input type="submit" value="Search"/><br><br>
	</form>
<!-- menampilkan hasil pencarian -->
<?php
if(isset($_GET['q']) && $_GET['q']){
	include "koneksi.php";
	$q = $_GET['q'];
	$sql = "select * from tb_pcba where job_number like '%$q%' or item_supplier_sn like '%$q%'";
	
	$result =mysql_query($sql);
	$result1=mysql_query("SELECT count(id) as total FROM tb_pcba WHERE job_number like '%$q%' and status like 'Functional Test'");
	$result2=mysql_query("SELECT count(id) as total2 FROM tb_pcba WHERE job_number like '%$q%' and status like 'Repair Card'");
	$result3=mysql_query("SELECT count(id) as total3 FROM tb_pcba WHERE job_number like '%$q%' and status like 'Functional Test1'");
	$result4=mysql_query("SELECT count(id) as total4 FROM tb_pcba WHERE job_number like '%$q%' and status like 'Complete'");
	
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
					ML Test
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
					PCBA Repair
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
					XJTAG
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
					Complete 
				</td>
				<td align="left"> =
				<?php
					$row=mysql_fetch_array($result4);
					echo " &nbsp; <b>".$row['total4']." \n</b>";
				?>
				</td>
			</tr>
		</table>
		
		<?php
			
			
	
//tampil data	
	if(mysql_num_rows($result) > 0){
		?>
		<br>
		<table width="80%" border="1">
						
			<tr>
				<th width="50">ITEM ERP INGENICO</th>
				<th width="40">ITEM SUPPLIER  SERIAL Number</th>
				<th width="73">REVISION</th>
				<th width="73">JOB / RMA NUMBER</th>
				<th width="73">DATE IN</th>
				<th width="73">PROBLEM CODE</th>
				<th width="73">Action</th>	
			</tr>
		<?php
			while($row=mysql_fetch_array($result)){
		?>
			<tr>
				<td><?php echo ucwords($row['item_erp']);?></td>
        		<td><?php echo $row['item_supplier_sn'];?></td>
				<td><?php echo $row['revision'];?></td>
				<td><?php echo $row['job_number'];?></td>
				<td><?php echo $row['revision'];?></td>
				<td><?php echo $row['problem_code'];?></td>
				<td><a href='edit_pcba.php?id=<?php echo $row['id']; ?>'><b>UPDATE DATA</b></a></td>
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
</body>
</html>