<?php
include "koneksi.php";
$query=mysql_query("select * from tb_pcbain ORDER BY id DESC");

?>
<p>&nbsp;</p>
<table width="100%" border="1">
<tr>
	<th colspan=2>Action</th>
	<th width="50">Generic_article_nr</th>
	<th width="40">SN</th>
	<th width="73">MAC_address</th>
	<th width="73">RMA_counter</th>
	<th width="73">Blue_sticker</th>
	<th width="73">Fault_nr</th>
	<th width="73">Fault_code</th>
	<th width="73">Factory_test_results</th>
	<th width="73">Tamper_msg</th>
	<th width="73">Creation_date</th>	
	<th width="73">Name_of_operator</th>
	<th width="73">Comments_personalisation</th>
	<th width="73">GO_AWL</th>
	<th width="73">Comment_AWL</th>	
	<th width="73">RMA_nr</th>
	<th width="73">Manufacturer_part_number</th>
	<th width="73">Factory_test_to_results</th>
	<th width="73">PCBA_test_results</th>
	<th width="73">Other_tests</th>
	<th width="73">Repair_actions_done</th>
	<th width="73">Hacking_inspected</th>
	<th width="73">Reception_date</th>
	<th width="73">Communication_of_the_RMA_report_to_WL</th>
	<th width="73">Comments_manufacturer</th>
</tr>
<?php
while($row=mysql_fetch_array($query)){
	?>
	<tr>
		<td><a href="editpcbain.php?id= <?php echo $row['id'];?>">Edit</a></td>
		<td><a href="deletepcbain.php?id= <?php echo $row['id'];?>">Delete</a></td>
		<td><?php echo ucwords($row['Generic_article_nr']);?></td>
        <td><?php echo $row['SN'];?></td>
		<td><?php echo $row['MAC_address'];?></td>
		<td><?php echo $row['RMA_counter'];?></td>
		<td><?php echo $row['Blue_sticker'];?></td>
		<td><?php echo $row['Fault_nr'];?></td>
		<td><?php echo $row['Fault_code'];?></td>
		<td><?php echo $row['Factory_test_results'];?></td>
		<td><?php echo $row['Tamper_msg'];?></td>
		<td><?php echo $row['Creation_date'];?></td>
		<td><?php echo $row['Name_of_operator'];?></td>
		<td><?php echo $row['Comments_personalisation'];?></td>
		<td><?php echo $row['GO_AWL'];?></td>
		<td><?php echo $row['Comment_AWL'];?></td>
		<td><?php echo $row['RMA_nr'];?></td>
		<td><?php echo $row['Manufacturer_part_number'];?></td>
		<td><?php echo $row['Factory_test_to_results'];?></td>
		<td><?php echo $row['PCBA_test_results'];?></td>
		<td><?php echo $row['Other_tests'];?></td>
		<td><?php echo $row['Repair_actions_done'];?></td>
		<td><?php echo $row['Hacking_inspected'];?></td>
		<td><?php echo $row['Reception_date'];?></td>
		<td><?php echo $row['Communication_of_the_RMA_report_to_WL'];?></td>
		<td><?php echo $row['Comments_manufacturer'];?></td>
		
    	</tr>
	<?php
		}
	?>
</table>