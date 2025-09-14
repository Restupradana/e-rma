<!DOCTYPE html>
<html>
<head>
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
<body>
	<?php include 'header.php'; ?>
	<br>
	<?php
		include "koneksi.php";
		$id=$_GET['id'];
	
		$query=mysql_query("select * from tb_all_rma where id='$id'");
	?>
	<form action="update_rma.php" method="post">
		<table border="0" width="90%">
		<?php
			while($row=mysql_fetch_array($query)){
		?>
			<input type="hidden" name="id" value="<?php echo $id;?>"/>
			<tr>
				<th colspan="3" align="left">UPDATE DATA RMA</th>
			</tr>
			<tr>
				<td>RMA No</td>
				<td colspan="2"><input type="text" name="RMA_No" value="<?php echo $row['RMA_No'];?>" readonly/></td>
			</tr>
			<tr>
				<td>Receiving Date</td>
				<td colspan="2"><input type="text" name="RECEIVING_DATE" value="<?php
 							$tgl=date('d-m-Y');
 							echo $tgl;
 							?>" /></td>
			</tr>
			<tr>
				<td>TSE pn</td>
				<td colspan="2"><input type="text" name="TSE_pn" value="<?php echo $row['TSE_pn'];?>" /></td>
			</tr>
			<tr>
				<td>Customer pn</td>
				<td colspan="2"><input type="text" name="Customer_pn" value="<?php echo $row['Customer_pn'];?>" /></td>
			</tr>
			<tr>
				<td>Model</td>
				<td colspan="2"><input type="text" name="Model" value="<?php echo $row['Model'];?>" /></td>
			</tr>
			<tr>
				<td>Machine S/N</td>
				<td colspan="2"><input type="text" name="Machine_sn" value="<?php echo $row['Machine_sn'];?>" readonly/></td>
			</tr>
			<tr>
				<td>Planar S/N</td>
				<td colspan="2"><input type="text" name="Planar_sn" value="<?php echo $row['Planar_sn'];?>" /></td>
			</tr>
			<tr>
				<td>Weekcode</td>
				<td colspan="2"><input type="text" name="Weekcode" value="<?php echo $row['Weekcode'];?>" /></td>
			</tr>
			<tr>
				<td>LOT ID</td>
				<td colspan="2"><input type="text" name="lot_id" value="<?php echo $row['lot_id'];?>" /></td>
			</tr>
			<tr>
				<td>RMA Request No or Invoice #</td>
				<td colspan="2"><input type="text" name="RMA_req_no" value="<?php echo $row['RMA_req_no'];?>" /></td>
			</tr>
			<tr>
				<td>DMC No</td>
				<td colspan="2"><input type="text" name="DMC_no" value="<?php echo $row['DMC_no'];?>" /></td>
			</tr>
			<tr>
				<td>Reported Fault</td>
				<td align='left' colspan="2">
					<textarea rows='4' cols='45' name='Reported_Fault'><?php echo $row['Reported_Fault'];?></textarea>
				</td>	
			</tr>
			<tr>
				<td>IPL / Main FW Version</td>
				<td colspan="2"><input type="text" name="ipl" value="<?php echo $row['ipl'];?>" /></td>
			</tr>
			<tr>
				<td>Baud Rate & com setting </td>
				<td colspan="2"><input type="text" name="baud_rate" value="<?php echo $row['baud_rate'];?>" /></td>
			</tr>
			<tr>
				<td>Sensor Setting</td>
				<td colspan="2"><input type="text" name="sensor" value="<?php echo $row['sensor'];?>" /></td>
			</tr>
			<tr>
				<td>Knife Cut</td>
				<td colspan="2"><input type="text" name="knife" value="<?php echo $row['knife'];?>" /></td>
			</tr>
			<tr>
				<td>Hours on</td>
				<td colspan="2"><input type="text" name="hours" value="<?php echo $row['hours'];?>" /></td>
			</tr>
			<tr>
				<td>Visual Check</td>
				<td colspan="2"><input type="text" name="visual_check" value="<?php echo $row['visual_check'];?>" /></td>
			</tr>
			<tr>
				<td>Configuration Check</td>
				<td colspan="2"><input type="text" name="Configuration_check" value="<?php echo $row['Configuration_check'];?>" /></td>
			</tr>
			<tr>
				<td>Offline</td>
				<td colspan="2">
						<input type=radio name='offline' id='offline1' value='Pass'>Pass
						<input type=radio name='offline' id='offline2' value='Failed'>Failed
						<input type=radio name='offline' id='offline3' value='NA'>NA
				</td>
			</tr>
			<tr>
				<td>Online</td>
				<td colspan="2">
						<input type=radio name='online' id='online1' value='Pass'>Pass
						<input type=radio name='online' id='online2' value='Failed'>Failed
						<input type=radio name='online' id='online3' value='NA'>NA
				</td>
			</tr>
			<tr>
				<td>Dip Switch Condition</td>
				<td colspan="2"><input type="text" name="dip_switch_condition" value="<?php echo $row['dip_switch_condition'];?>" /></td>
			</tr>
			<tr>
				<td>Attach Picture</td>
				<td colspan="2"><input type="text" name="Attach_Picture" value="<?php echo $row['Attach_Picture'];?>" readonly/></td>
			</tr>
			<tr>
				<td>Repair Action</td>
				<td align='left' colspan="2">
					<textarea rows='4' cols='45' name='Repair_Action'><?php echo $row['Repair_Action'];?></textarea>
				</td>
			</tr>
			<tr>
				<td>EC Upgrade Items</td>
				<td colspan="2"><input type="text" name="EC_Upgrade_Items" value="<?php echo $row['EC_Upgrade_Items'];?>" /></td>
			</tr>
			<tr>
				<td>Visual Checking</td>
				<td colspan="2"><input type="text" name="Visual_Checking" value="<?php echo $row['Visual_Checking'];?>" /></td>
			</tr>
			<tr>
				<td>Functional Check</td>
				<td colspan="2"><input type="text" name="Functional_Check" value="<?php echo $row['Functional_Check'];?>" /></td>
			</tr>
			<tr>
				<td>Suspected Cause</td>
				<td colspan="2"><input type="text" name="Suspected_Cause" value="<?php echo $row['Suspected_Cause'];?>" /></td>
			</tr>
			<tr>
				<td>New SN Change Machine</td>
				<td colspan="2"><input type="text" name="New_SN_Change_Machine" value="<?php echo $row['New_SN_Change_Machine'];?>" /></td>
			</tr>
			<tr>
				<td>New SN Change Planar</td>
				<td colspan="2"><input type="text" size="30" name="New_SN_Change_Planar" value="<?php echo $row['New_SN_Change_Planar'];?>" /></td>
			</tr>
			<tr>
				<td>New Part Number</td>
				<td colspan="2"><input type="text" size="30" name="New_Part_Number" value="<?php echo $row['New_Part_Number'];?>" /></td>
			</tr>
			<tr>
				<td>Packaging Recycle</td>
				<td colspan="2"><input type="text" size="30" name="Packaging_Recycle" value="<?php echo $row['Packaging_Recycle'];?>" /></td>
			</tr>
			<tr>
				<td>Packaging New</td>
				<td colspan="2"><input type="text" size="30" name="Packaging_New" value="<?php echo $row['Packaging_New'];?>" /></td>
			</tr>
			<tr>
				<td>Repair By</td>
				<td colspan="2"><input type="text" size="30" name="verification_rma"/></td>
			</tr>
			<tr>
				<td>Offline test by</td>
				<td colspan="2"><input type="text" size="30" name="off_test"/></td>
			</tr>
			<tr>
				<td>online test by</td>
				<td colspan="2"><input type="text" size="30" name="on_test"/></td>
			</tr>
			<tr>
				<td>SN Main Card</td>
				<td colspan="2"><input type="text" name="sn_maincard" value="<?php echo $row['sn_maincard'];?>" /></td>
			</tr>
			<tr>
				<td>FCT Defect</td>
				<td colspan="2"><input type="text" size="50" name="fct_defect" value="<?php echo $row['fct_defect'];?>" /></td>
			</tr>
			<tr>
				<td>repair change Mainline</td>
				<td>1.<input type="text" size="30" name="repair_1" value="<?php echo $row['repair_1'];?>" /></td>
				<td>2.<input type="text" size="30" name="repair_2" value="<?php echo $row['repair_2'];?>" /></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td>3.<input type="text" size="30" name="repair_3" value="<?php echo $row['repair_3'];?>" /></td>
				<td>4.<input type="text" size="30" name="repair_4" value="<?php echo $row['repair_4'];?>" /></td>
				<td>5.<input type="text" size="30" name="repair_5" value="<?php echo $row['repair_5'];?>" /></td>
			</tr>	
			<tr>
				<td>PCBA Test Results</td>
				<td colspan="2"><input type="text" size="30" name="PCBA_test_results" value="<?php echo $row['PCBA_test_results'];?>" /></td>
			</tr>
			<tr>
				<td>repair change PCB</td>
				<td>1.<input type="text" size="30" name="repair_6" value="<?php echo $row['repair_6'];?>" /></td>
				<td>2.<input type="text" size="30" name="repair_7" value="<?php echo $row['repair_7'];?>" /></td>
			</tr>
			<tr>	
				<td>&nbsp;</td>
				<td>3.<input type="text" size="30" name="repair_8" value="<?php echo $row['repair_8'];?>" /></td>
				<td>4.<input type="text" size="30" name="repair_9" value="<?php echo $row['repair_9'];?>" /></td>
				<td>5.<input type="text" size="30" name="repair_10" value="<?php echo $row['repair_10'];?>" /></td>
			</tr>
				
			<tr>
				<td>&nbsp;</td>
				<td colspan="3"><input type="submit" value="Simpan" name="simpan" /></td>
			</tr>
		<?php
			}
		?>
		</table>
	</form>
</body>
</html>