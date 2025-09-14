<?php
include "koneksi.php";
$query=mysql_query("select * from tb_all_rma");

?>
<p>&nbsp;</p>
<table width="100%" border="1">
<tr>
	<th colspan=2>Action</th>
	<th width="50">RMA No.</th>
	<th width="40">PO Number</th>
	<th width="73">Customer_pn</th>
	<th width="73">TSE Part Number</th>
	<th width="73">Model</th>
	<th width="73">Machine Serial Number</th>
	<th width="73">Planar Serial Number</th>
	<th width="73">Weekcode</th>
	<th width="73">Qty</th>
	<th width="73">LOT ID</th>	
	<th width="73">DMC No</th>
	<th width="73">Reject Code</th>
	<th width="73">Reported Fault</th>
	<th width="73">Need to upgrade</th>	
	<th width="73">Ship to Address</th>
	<th width="73">Bill to Address</th>
	<th width="73">TEC Reply</th>
	<th width="73">Proceed Repair </th>
</tr>
<?php
while($row=mysql_fetch_array($query)){
	?>
	<tr>
		<td><a href="edit_all_rma.php?id= <?php echo $row['id'];?>">Edit</a></td>
		<td><a href="delete_rma.php?id= <?php echo $row['id'];?>">Delete</a></td>
		<td><?php echo ucwords($row['RMA_No']);?></td>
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
    	</tr>
	<?php
		}
	?>
</table>