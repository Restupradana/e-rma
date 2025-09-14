<!DOCTYPE html>
<html>
<head>
<script src="js/JsBarcode.all.min.js" media="print"></script>
<script language="JavaScript">
var gAutoPrint = true; // Tells whether to automatically call the print function
 
 function printDiv(divName){
			var printContents = document.getElementById(divName).innerHTML;
			var originalContents = document.body.innerHTML;

			document.body.innerHTML = printContents;

			window.print();

			document.body.innerHTML = originalContents;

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
				background-attachment: fixed;
				font-size:12px;
				font-family:Arial;}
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
		u {    
			border-bottom: 1px dotted #000;
			text-decoration: none;
		}

</style>	
</head>
<body>
	<?php include 'header.php'; ?>
	<br><br>
	<form name="myForm" method="get" action="" onsubmit="return validateForm()">
	Search RMA_nr or SN : <input type="text" name="q" id="q" placeholder="Ex.: 26264 / CCQ8191"/> <input type="submit" value="Search"/><br><br>

<!-- menampilkan hasil pencarian -->
	<?php
	if(isset($_GET['q']) && $_GET['q']){
		include "koneksi.php";
		
		$q = $_GET['q'];
		$sql = "select * from tb_pcbain where RMA_nr like '%$q%' or SN like '%$q%'";
		$result = mysql_query($sql);
		if(mysql_num_rows($result) > 0){
			?>
			<p align="left"><a href=""><img src="picture/print.png" width="28" height="28" border="0" onclick="printDiv('printReady')"></a>
	<div id="printReady"></p>
			
			<?php
				while($row=mysql_fetch_array($result)){
					$code = $row['SN'];
					$code1 = $row['MAC_address'];
			?>
				
			<table border="1" width="minimum">
				<tr>
					<th colspan="5"  width="510px">YOMANI MAIN CHECK SHEET</th>	
				</tr>
				<tr>
					<td>RMA No.</td>
					<td colspan=2>: <font size="3%"> &nbsp; <b><?php echo $row['RMA_nr'];?></b></font></td>
					<td>Received Date</td>
					<td colspan=2>:&nbsp; <?php
								$tgl=$row['Reception_date'];
								echo $tgl;
								?>
					</td>
				</tr>
				<tr>
					<td>Counter</td>
					<td colspan="4">:&nbsp; <?php echo $row['RMA_counter'];?></td>
				</tr>
				<tr>
					<td>SN</td>
					<td colspan=3>&nbsp;<center><svg id="barcode"></svg></td>
					<td><center>Warranty Status : <br><br><br><br>
					</td>
				</tr>
				<tr>
					<td>MAC Address</td>
					<td colspan=4>&nbsp;<center><svg id="barcode1"></svg></td>
				</tr>
				<tr>
					<td>Part Number</td>
					<td colspan="4">: <?php echo $row['Generic_article_nr'];?></td>
				</tr>
				<tr>
					<td>Week Code</td>
					<td colspan="2">: <?php echo $row['Week_Code'];?></td>
					<td align="center">Rev</td>
					<td colspan="2">: <?php echo $row['Rev_No'];?></td>
				</tr>
				<tr>
					<td>Fault No</td>
					<td colspan="4">: <?php echo $row['Fault_nr'];?></td>
					</td>
				</tr>
				<tr>
					<td>Fault Code</td>
					<td colspan="4">: <?php echo $row['Fault_code'];?></td>
					</td>
				</tr>
				<tr>
					<th colspan="3">Verification Process</th>
					<th colspan="1">Checked By</th>
					<th colspan="1">Date</th>
				</tr>
				<tr>
					<td colspan="1" width="50px">Visual Check 1</td>
					<td colspan="2" width="150px">:
					<input type="checkbox" name="yes" value="yes">OK &nbsp;	
					<input type="checkbox" name="no" value="no">NG
					</td>
					<td></td><td></td>
				</tr>
				<tr>
					<td colspan="1" width="50px">Battery Check</td>
					<td colspan="2" width="150px">:
					<input type="checkbox" name="yes" value="yes">OK &nbsp;	
					<input type="checkbox" name="no" value="no">NG
					<br><br>&nbsp;&nbsp;&nbsp;&nbsp;_ _ _ _ _ _ _ Volt
					</td>
					<td></td><td></td>
				</tr>
				<tr>
					<td>XJTAG 1</td>
					<td colspan="2">:
						<input type="checkbox" name="yes" value="yes">OK &nbsp;	
						<input type="checkbox" name="no" value="no">NG
					</td>
					<td></td><td></td>
				</tr>
			</table>
			<table border="1" width="minimum">
						<tr>
							<th width="260px">Defect</th>
							<th width="245px">Repair Action</th>
						</tr>
						<tr>
							<td>&nbsp;<br><br><br></td>
							<td>&nbsp;<br><br><br></td>
						</tr>
						<tr>
							<td>&nbsp;<br><br><br></td>
							<td>&nbsp;<br><br><br></td>
						</tr>
						<tr>
							<td>&nbsp;<br><br><br></td>
							<td>&nbsp;<br><br><br></td>
						</tr>
						<tr>
							<td>&nbsp;<br><br><br></td>
							<td>&nbsp;<br><br><br></td>
						</tr>
						<tr>
							<td>&nbsp;<br><br><br></td>
							<td>&nbsp;<br><br><br></td>
						</tr>
						<tr>
			</table>
			<table border="1" width="minimum">
				<tr>
					<th colspan="3" width="54%">Process A/F Repair</th>
					<th colspan="1" width="23%">Checked By</th>
					<th colspan="1" width="23%">Date</th>
				</tr>
				<tr>
					<td colspan="1" width="50px">XJTAG 2</td>
					<td colspan="2" width="150px">:
					<input type="checkbox" name="yes" value="yes">OK &nbsp;	
					<input type="checkbox" name="no" value="no">NG
					</td>
					<td></td><td></td>
				</tr>
				<tr>
					<td colspan="1" width="50px">ML Test</td>
					<td colspan="2" width="150px">:
					<input type="checkbox" name="yes" value="yes">OK &nbsp;	
					<input type="checkbox" name="no" value="no">NG
					</td>
					<td></td><td></td>
				</tr>
				<tr>
					<td>Visual Check 2</td>
					<td colspan="2">:
						<input type="checkbox" name="yes" value="yes">OK &nbsp;	
						<input type="checkbox" name="no" value="no">NG
					</td>
					<td></td><td></td>
				</tr>
				<tr>
					<td colspan="1">New MAC Address</td>
					<td colspan="4" width="437px">:
					</td>
				</tr>
				<tr>
					<td colspan="1">Notes</td>
					<td colspan="4">:
					</td>
				</tr>
			</table>
			<br><br>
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
	<script language="JavaScript">
    JsBarcode("#barcode", "<?php echo $code;?>", {
        format: "code128",
        lineColor: "#000",
        width: 1,
        height: 40,
		fontSize: 11,
        displayValue: true
    });
	    JsBarcode("#barcode1", "<?php echo $code1;?>", {
        format: "code128",
        lineColor: "#000",
        width: 1,
        height: 40,
		fontSize: 11,
        displayValue: true
    });
</script>
</body>
</html>