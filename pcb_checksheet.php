<!DOCTYPE html>
<html>
<head>
<script language="JavaScript">
var gAutoPrint = true; // Tells whether to automatically call the print function
 
function printSpecial()
	{
		if (document.getElementById != null)
	{
	var html = '<HTML>\n<HEAD>\n';
 
	if (document.getElementsByTagName != null)
	{
	var headTags = document.getElementsByTagName("head");
	if (headTags.length > 0)
	html += headTags[0].innerHTML;
	}
 
	html += '\n</HE>\n<BODY>\n';
 
	var printReadyElem = document.getElementById("printReady");
 
	if (printReadyElem != null)
	{
	html += printReadyElem.innerHTML;
	}
	else
	{
	alert("Could not find the printReady function");
	return;
	}
 
	html += '\n</BO>\n</HT>';
 
	var printWin = window.open("","printSpecial");
	printWin.document.open();
	printWin.document.write(html);
	printWin.document.close();
	if (gAutoPrint)
	printWin.print();
	}
	else
	{
	alert("The print ready feature is only available if you are using an browser. Please update your browswer.");
	}
	}

$( document ).ready(function() {  
	document.getElementById("myForm").submit();
});

$(document).ready(function(){
            $('#myForm input').keydown(function(e){
             if(e.keyCode==13){       

                if($(':input:eq(' + ($(':input').index(this) + 1) + ')').attr('type')=='submit'){// check for submit button and submit form on enter press
                 return true;
                }

                $(':input:eq(' + ($(':input').index(this) + 1) + ')').focus();

               return false;
             }

            });
        });
</script>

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
    padding: 2px;
    font-size: 80%;	
}

tr:nth-child(even){background-color: #f2f2f2}

th {
    background-color: #4CAF50;
    color: white;
}
.barcode {
font-family: 'Libre Barcode 39', sans-serif;
font-size: 45px;
}

</style>	
<link href='https://fonts.googleapis.com/css?family=Libre Barcode 39' rel='stylesheet'>
</head>
<body>
	<?php include 'header.php'; ?>
	<br><br>
	<form name="myForm" method="get" action="" onsubmit="return validateForm()">
Search SN or MAC_Address: <input type="text" name="q" id="q" placeholder="Ex.: CKE8656 / 000819573C7F"/> <input type="submit" value="Search"/><br><br>

<!-- menampilkan hasil pencarian -->
<?php
if(isset($_GET['q']) && $_GET['q']){
	include "koneksi.php";
	
	$q = $_GET['q'];
	$sql = "select * from tb_cust where SN like '%$q%' or MAC_address like '%$q%'";
	$result = mysql_query($sql);
	if(mysql_num_rows($result) > 0){
		?>
		<p align="left"><a href="javascript:void(printSpecial())"><img src="picture/print.png" width="28" height="28" border="0"></a>
<div id="printReady"></p>
		<table border="1" width=30%>
			
		<?php
			while($row=mysql_fetch_array($result)){
		?>
			<tr>
				<td colspan =5 align=center><font size=40><?php echo $row['id'];?></font></td>
			</tr>
		</table>
		<table border="0" width=30%>
			<tr>
				<th colspan="5">PCB CHECKSHEET</th>	
			</tr>
			<tr>
				<td>RMA No.</td>
				<td>: &nbsp; <u><?php echo $row['RMA_nr'];?></u></td>
				<td align=center>&nbsp;</td>
				<td>Model</td>
				<td>:&nbsp; YOMANI</td>
			</tr>
			<tr>
				<td >SN</td>
				<td colspan="4">: &nbsp;<font class="barcode">*<?php echo $row['SN'];?>*</font> <br>&nbsp;&nbsp;&nbsp;<?php echo $row['SN'];?></td>
			</tr>
			<tr>
				<td >MAC Address</td>
				<td colspan="4">: &nbsp;<font class="barcode">*<?php echo $row['MAC_address'];?>*</font> <br>&nbsp;&nbsp;&nbsp;<?php echo $row['MAC_address'];?></td>
			</tr>
			<tr>
				<td >SN Main Card</td>
				<td colspan="4">: &nbsp;<font class="barcode">*<?php echo $row['sn_maincard'];?>*</font> <br>&nbsp;&nbsp;&nbsp;<?php echo $row['sn_maincard'];?></td>
			</tr>
			<tr>
				<td>Week Code</td>
				<td colspan="4">: &nbsp;</td>
			</tr>
			<tr>
				<td>Defect</td>
				<td colspan="4">: <?php echo $row['fct_defect'];?></td>
			</tr>
			<tr>
				<td>EC UPGRADE</td>
				<td colspan="4">
					<input type="checkbox" name="yes" value="yes">YES &nbsp;	
					<input type="checkbox" name="no" value="no">NO
				</td>
			</tr>
		</table>
		<table border=1 width=30%>
			<tr>
				
				<td colspan=4><b>RMA CHECKSHEET</b></td>
			</tr>
			<tr>
				
				<td colspan=4>
				<table border=1 width=100%>
					<tr>
						<td>&nbsp;</td>
						<td>Name</td>
						<td>Date</td>
					</tr>
					<tr>
						<td>Verification</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td>Repair</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td>Online</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td>Final Visual</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td> 
					</tr>
					<tr>
						<td>Packing</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
				</td>	
				
			</tr>
		</table>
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