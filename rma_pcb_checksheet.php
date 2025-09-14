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
</style>	
</head>
<body>
	<?php include 'header.php'; ?>
	<br><br>
	<form name="myForm" method="get" action="" onsubmit="return validateForm()">
	Search Machine_SN or RMA_No : <input type="text" name="q" id="q" placeholder="Ex.: 58-57234302 / 26541"/> <input type="submit" value="Search"/><br><br>

<!-- menampilkan hasil pencarian -->
	<?php
	if(isset($_GET['q']) && $_GET['q']){
		include "koneksi.php";
		
		$q = $_GET['q'];
		$sql = "select * from tb_all_rma where Machine_sn like '%$q%' or RMA_No like '%$q%'";
		$result = mysql_query($sql);
		if(mysql_num_rows($result) > 0){
			?>
			<p align="left"><a href=""><img src="picture/print.png" width="28" height="28" border="0" onclick="printDiv('printReady')"></a>
	<div id="printReady"></p>
			<table border="1" width="400px">
				
			<?php
				while($row=mysql_fetch_array($result)){
					$code = $row['Machine_sn'];
					$code1 = $row['sn_maincard'];
			?>
				<tr>
					<td colspan =5 align=center><font size=40><?php echo $row['id'];?></font></td>
				</tr>
			
				<tr>
					<th colspan="5">PCB CHECKSHEET</th>	
				</tr>
				<tr>
					<td>RMA No.</td>
					<td>: &nbsp; <u><?php echo $row['RMA_No'];?></u></td>
					<td align=center>&nbsp;</td>
					<td>Tgl</td>
					<td>:&nbsp; <?php
								$tgl=date('d-m-Y');
								echo $tgl;
								?>
					</td>
				</tr>
				<tr>
					<td >SN</td>
					<td colspan=4><center><svg id="barcode"></svg></td>
				</tr>
				<tr>
					<td>Model</td>
					<td colspan="4">: &nbsp;</td>
				</tr>
				<tr>
					<td >SN Main Card</td>
					<td colspan=4><center><svg id="barcode1"></svg></td>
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
					<td colspan="4">EC UPGRADE</td>
					<td colspan="4">
						<input type="checkbox" name="yes" value="yes">YES &nbsp;	
						<input type="checkbox" name="no" value="no">NO
					</td>
				</tr>
			
			
				<tr>
					
					<td colspan=5><b>RMA CHECKSHEET</b></td>
				</tr>
				<tr>
					
					<td colspan=5>
					<table border=1 width=100%>
						<tr>
							<td width=20%>&nbsp;</td>
							<td width=40%><center><b>NAME</td>
							<td width=40%><center><b>DATE</td>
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
					<br>
					</td>	
				</tr>
			<?php
				}
			?>
			</table>
	</div>
			<?php
				
				}else{
					echo 'Data not found!';
					}
		}
	?>
</body>
<script language="JavaScript">
    JsBarcode("#barcode", "<?php echo $code;?>", {
        format: "code128",
        lineColor: "#000",
        width: 1,
        height: 30,
		fontSize: 13,
        displayValue: true
    });
	JsBarcode("#barcode1", "<?php echo $code1;?>", {
        format: "code128",
        lineColor: "#000",
        width: 1,
        height: 30,
		fontSize: 13,
        displayValue: true
    });
</script>
</html>