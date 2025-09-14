<?php
include "koneksi.php";
$query=mysql_query("select * from tb_cust where status like 'Repair Terminal'");

?>
<p>&nbsp;</p>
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