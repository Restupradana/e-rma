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
    width: 70%;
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
	<form name="form1" method="get" action="rep_rma.php">
		Search : <input type="text" name="q" id="q"/> <input type="submit" value="Search"/><br><br>
	<?php
	if(isset($_GET['q']) && $_GET['q']){
	$conn = mysql_connect("localhost", "root", "");
	mysql_select_db("db_rma");
	$q = $_GET['q'];
	$sql = "select * from tb_all_rma where RMA_No like '%$q%'";
	$result = mysql_query($sql);
	if(mysql_num_rows($result) > 0){
		?>
		<table width="100%" border="0" class="datatable">
			<tr>
				<th width="50">RMA_No</th>
				<th width="50">Receiving Date</th>	
				<th width="40">PO_Number</th>
				<th width="73">Customer_pn</th>
				<th width="73">TSE_pn</th>
				<th width="73">Model</th>
				<th width="73">Machine_sn</th>
				<th width="73">Planar_sn</th>
				<th width="73">Weekcode</th>
				<th width="73">Qty</th>
				<th width="73">lot_id</th>	
				<th width="73">DMC_no</th>
				<th width="73">Reject_code</th>
				<th width="73">Reported_Fault</th>
				<th width="73">upgrade</th>	
				<th width="73">Ship_to_Address</th>
				<th width="73">Bill_to_Address</th>
				<th width="73">TEC_Reply</th>
				<th width="73">Proceed_Repair</th>
				<th width="73">RMA_req_no</th>
				<th width="73">visual_check</th>
				<th width="73">Configuration_check</th>
				<th width="73">offline</th>
				<th width="73">online</th>
				<th width="73">dip_switch_condition</th>
				<th width="73">Attach_Picture</th>
				<th width="73">Repair_Action</th>
				<th width="73">EC_Upgrade_Items</th>
				<th width="73">Visual_Checking</th>
				<th width="73">Functional_Check</th>
				<th width="73">Suspected_Cause</th>
				<th width="73">New_SN_Change_Machine</th>
				<th width="73">New_SN_Change_Planar</th>
				<th width="73">New_Part_Number</th>
				<th width="73">Packaging_Recycle</th>
				<th width="73">Packaging_New</th>	
			</tr>
		<?php
			while($row=mysql_fetch_array($result)){
		?>
			<tr>
				<td><?php echo ucwords($row['RMA_No']);?></td>
				<td><?php echo ucwords($row['RECEIVING_DATE']);?></td>	
        		<td><?php echo $row['PO_Number'];?></td>
				<td><?php echo $row['Customer_pn'];?></td>
				<td><?php echo $row['TSE_pn'];?></td>
				<td><?php echo $row['Model'];?></td>
				<td><?php echo $row['Machine_sn'];?></td>
				<td><?php echo $row['Planar_sn'];?></td>
				<td><?php echo $row['Weekcode'];?></td>
				<td><?php echo $row['Qty'];?></td>
				<td><?php echo $row['lot_id'];?></td>
				<td><?php echo $row['DMC_no'];?></td>
				<td><?php echo $row['Reject_code'];?></td>
				<td><?php echo $row['Reported_Fault'];?></td>
				<td><?php echo $row['upgrade'];?></td>
				<td><?php echo $row['Ship_to_Address'];?></td>
				<td><?php echo $row['Bill_to_Address'];?></td>
				<td><?php echo $row['TEC_Reply'];?></td>
				<td><?php echo $row['Proceed_Repair'];?></td>
				<td><?php echo $row['RMA_req_no'];?></td>
				<td><?php echo $row['visual_check'];?></td>
				<td><?php echo $row['Configuration_check'];?></td>
				<td><?php echo $row['offline'];?></td>
				<td><?php echo $row['online'];?></td>
				<td><?php echo $row['dip_switch_condition'];?></td>
				<td><?php echo $row['Attach_Picture'];?></td>
				<td><?php echo $row['Repair_Action'];?></td>
				<td><?php echo $row['EC_Upgrade_Items'];?></td>
				<td><?php echo $row['Visual_Checking'];?></td>
				<td><?php echo $row['Functional_Check'];?></td>
				<td><?php echo $row['Suspected_Cause'];?></td>
				<td><?php echo $row['New_SN_Change_Machine'];?></td>
				<td><?php echo $row['New_Part_Number'];?></td>
				<td><?php echo $row['Packaging_Recycle'];?></td>
				<td><?php echo $row['Packaging_New'];?></td>
    			</tr>
			
		<?php
			}
		?>
				<tr>
				<td><a href="export_rma.php?RMA_No= <?php echo $row['RMA_No'];?>">Export to Excel <img src="excel-icon.jpeg" width="18" height="18" border="0"></a></td>
			</tr>
		</table>
		
		<?php
			}else{
				echo 'Data not found!';
				}
	}
?>
</body>
</html>