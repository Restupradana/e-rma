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
	<form name="form1" method="get" action="rep_yomani.php">
	Search : <input type="text" name="q" id="q"/> <input type="submit" value="Search"/>
	<br>

<!-- menampilkan hasil pencarian -->
<?php
if(isset($_GET['q']) && $_GET['q']){
	$conn = mysql_connect("localhost", "root", "");
	mysql_select_db("db_rma");
	$q = $_GET['q'];
	$sql = "select * from tb_cust where RMA_nr like '%$q%'";
	$result = mysql_query($sql);
	if(mysql_num_rows($result) > 0){
		?>
		<table width="100%" border="0" class="datatable">
			<tr>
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
				<th width="73">Factory_test_2_results</th>
				<th width="73">PCBA_test_results</th>
				<th width="73">Other_tests</th>
				<th width="73">Repair_actions_done</th>
				<th width="73">Hacking_inspected</th>
				<th width="73">Reception_date</th>
				<th width="73">Communication_of_the_RMA_report_to_WL</th>
				<th width="73">Comments_manufacturer</th>	
			</tr>
		<?php
			while($row=mysql_fetch_array($result)){
		?>
			<tr>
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
		
		<?php
			}else{
				echo 'Data not found!';
				}
	}
?>
</body>
</html>