<?php
include "koneksi.php";
$query=mysql_query("select * from tb_customer");

?>
<p>&nbsp;</p>
<table width="100%" border="1">
<tr>
	<th width="50">RMA_NO</th>
	<th width="40">RECEIVING_DATE</th>
	<th width="73">PN_CUSTOMER</th>
	<th width="73">PN_TSE</th>
	<th width="73">Model</th>
	<th width="73">SN_Machine</th>
	<th width="73">SN_Planar</th>
	<th width="73">Weekcode</th>
	<th width="73">Lot_ID</th>
	<th width="73">RMA_req_no</th>	
	<th width="73">DMC_no</th>
	<th width="73">Reported_fault</th>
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
while($row=mysql_fetch_array($query)){
	?>
	<tr>
		<td><?php echo ucwords($row['RMA_NO']);?></td>
        	<td><?php echo $row['RECEIVING_DATE'];?></td>
		<td><?php echo $row['PN_CUSTOMER'];?></td>
		<td><?php echo $row['PN_TSE'];?></td>
		<td><?php echo $row['Model'];?></td>
		<td><?php echo $row['SN_Machine'];?></td>
		<td><?php echo $row['SN_Planar'];?></td>
		<td><?php echo $row['Weekcode'];?></td>
		<td><?php echo $row['Lot_ID'];?></td>
		<td><?php echo $row['RMA_req_no'];?></td>
		<td><?php echo $row['DMC_no'];?></td>
		<td><?php echo $row['Reported_fault'];?></td>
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
		<td><?php echo $row['New_SN_Change_Planar'];?></td>
		<td><?php echo $row['New_Part_Number'];?></td>
		<td><?php echo $row['Packaging_Recycle'];?></td>
		<td><?php echo $row['Packaging_New'];?></td>
    	</tr>
	<?php
		}
	?>
</table>