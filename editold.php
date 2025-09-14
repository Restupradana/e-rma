<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="js/jquery-ui.css" type="text/css"/>
<script src="js/jquery-1.10.2.js" type="text/javascript"></script>
<script src="js/jquery-ui.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="js/sweetalert.css">
<script type="text/javascript" src="js/sweetalert.min.js"></script>
<script>
  $(function() {
    $( "#datepicker" ).datepicker();
  });
  
  function sweet() {
	  var x = document.forms["myForm"]["visualcheck"].value;
	  if (x == "BURN") {
		swal("---------- PERHATIAN ----------- UNIT INI DIKATEGORIKAN SEBAGAI SUSPICIOUS UNIT HUBUNGI SUPERIOR SEBELUM MELAKUKAN PROSES REPAIR");
		return false;
	  }
	}
	function resultCheck() {
			if (document.getElementById('noCheck').checked) {
				document.getElementById('ifYes').style.visibility = 'visible';
			}
			else document.getElementById('ifYes').style.visibility = 'hidden';

		}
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
			padding: 8px;
			font-size: 90%;	
		}

		tr:nth-child(even){background-color: #f2f2f2}

		th {
			background-color: #4CAF50;
			color: white;
		}
		blink {
        animation: blinker 0.6s linear infinite;
        color: #1c87c9;
       }
	   @keyframes blinker {  
        50% { opacity: 0; }
       }
	   .blink-one {
         animation: blinker-one 1s linear infinite;
       }
</style>	
</head>

<body>
	<?php include 'header.php'; ?>
	<br>
	<?php
		include "koneksi.php";
		$id=$_GET['id'];
	
		$query=mysql_query("select * from tb_cust where id='$id'");
		$min_tanggal=mysql_fetch_array(mysql_query("select min(Reception_date) as min_tanggal from tb_cust"));
	?>
	<form name="myForm" action="update.php" method="post" onsubmit="return sweet()">
		<table border="0">
		<?php
			while($row=mysql_fetch_array($query)){
		?>
			<input type="hidden" name="id" value="<?php echo $id;?>"/>
			<tr>
				<th colspan="2" align="left">UPDATE DATA RMA</th>
			</tr>
			<tr>
				<td>SN</td><td>
				<input type="text" name="SN" value="<?php echo $row['SN'];?>" readonly/> &nbsp; <blink><?php echo $row['RMA_counter'];?> </blink></td>
				<td>&nbsp;</td>
				<td><b>STATUS</b></td>
			</tr>
			<tr>
				<td>MAC Address</td>
				<td><input type="text" name="MAC_address" value="<?php echo $row['MAC_address'];?>" readonly/></td>
				<td>&nbsp;</td>
				<td rowspan="3">
						<input type=radio name='status' id='status1' value='Functional Test'checked="<?php if($row['status'] == 'Functional Test'){ echo 'selected'; } ?>"/>Pending Functional Test<br>
						<input type=radio name='status' id='status2' value='Repair Terminal' checked="<?php if ($row['status'] == 'Repair Terminal'){ echo true; } ?>"/>Pending Repair Terminal<br>
						<input type=radio name='status' id='status3' value='Repair Card' checked="<?php if ($row['status'] == 'Repair Card'){ echo true; } ?>"/>Pending Repair Card<br>
						<input type=radio name='status' id='status4' value='Keyloading' checked="<?php if ($row['status'] == 'Keyloading'){ echo true; } ?>"/>Pending KeyLoading<br>
						<input type=radio name='status' id='status5' value='Pending Shipment' checked="<?php if ($row['status'] == 'Pending Shipment'){ echo true; } ?>"/>Pending Shipment<br>
						<input type=radio name='status' id='status6' value='Complete' checked="<?php if ($row['status'] == 'Complete'){ echo true; } ?>"/>Complete <br>
						<input type=radio name='status' id='status6' value='Pending Disposition' checked="<?php if ($row['status'] == 'Pending Disposition'){ echo true; } ?>"/>Pending Disposition
				</td>	
			</tr>
			<tr>
				<td>Manufacturer Part Number</td>
				<td><input type="text" name="Manufacturer_part_number" value="<?php echo $row['Manufacturer_part_number'];?>" /></td>
			</tr>
			<tr>
				<td>Reception Date</td>
				<td colspan="2"><input type="text" name="Reception_date" size="15" value="<?php echo $row['tanggal'];?>" />
    				<a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.myForm.Reception_date);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    			</td>
			</tr>
			<tr>
				<td>Week Code</td>
				<td><input type="text" size="30" name="weekcode" value="<?php echo $row['weekcode'];?>" /></td>
				<td>&nbsp;</td>
				<td><b>RAK POSITION</b></td>
			</tr>
			<tr>
				<td>Model</td>
				<td>
					<select name="model">
						<option><?php echo $row['model'];?></option>
						<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT model from tb_cust";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							echo '<option value="'.$qtabel['model'].'">'.$qtabel['model'].'</option>';				
						}
						?>
					</select>
				</td>	
				<td>&nbsp;</td>
				<td rowspan="3" colspan="2">
						<input type=radio name='rak' id='rak1' value='A1'>A1 &nbsp;
						<input type=radio name='rak' id='rak2' value='A2'>A2 &nbsp;
						<input type=radio name='rak' id='rak3' value='A3'>A3 &nbsp;
						<input type=radio name='rak' id='rak4' value='A4'>A4 &nbsp;
						<input type=radio name='rak' id='rak5' value='A5'>A5 &nbsp;
						<input type=radio name='rak' id='rak6' value='A6'>A6 <br><br>
						<input type=radio name='rak' id='rak7' value='B1'>B1 &nbsp;
						<input type=radio name='rak' id='rak8' value='B2'>B2 &nbsp;
						<input type=radio name='rak' id='rak9' value='B3'>B3 &nbsp;
						<input type=radio name='rak' id='rak10' value='B4'>B4 &nbsp;
						<input type=radio name='rak' id='rak11' value='B5'>B5 &nbsp;
						<input type=radio name='rak' id='rak12' value='B6'>B6 <br><br>
						<input type=radio name='rak' id='rak13' value='pcb'>PCB Area <br><br>
						<input type=radio name='rak' id='rak14' value='fg'>Finish Good Area						
				</td>
			</tr>
			<tr>
				<td>Verification By (Mainline)</td>
				<td><input type="text" size="30" name="verification_ml" value="<?php echo $row['verification_ml'];?>"></td>
			</tr>
			<tr>
				<td>Visual Check</td>
				<td><select  name="visualcheck" id="visualcheck" onchange="sweet(this)">
						<option><?php echo $row['visualcheck'];?></option>
						<option>&nbsp;</option>
						<option>VISUAL_OK</option>
						<option>BENDING</option>
						<option>BLACK_DOT</option>
						<option>DENTED</option>
						<option>DIRTY</option>
						<option>FOREIGN_OBJECT</option>
						<option>GAP</option>
						<option>RUSTY</option>
						<option>SHINY</option>
						<option>SPOT_ON_OUTERTOP</option>
						<option>STAIN</option>
						<option>STUCK</option>
						<option>UNCLEAR</option>
						<option>BURN</option>
						<option>HOLES</option>
						<option>FOREIGN WIRE</option>
						<option>FOREIGN COMPONENT</option>
				</td>
			</tr>
			<tr>
				<td>SN Main Card</td>
				<td><input type="text" name="sn_maincard" value="<?php echo $row['sn_maincard'];?>" /></td>
			</tr>
			<tr>
				<td>Factory test 2 results</td>
				<td><select  name="Factory_test_to_results" id="Factory_test_to_results">
						<option><?php echo $row['Factory_test_to_results'];?></option>
						<option>&nbsp;</option>
						<option>FT_PASS	</option>
						<option>IK_ERROR	</option>
						<option>BUZZER_FAIL	</option>
						<option>CCR_FAIL	</option>
						<option>DISP_FAIL	</option>
						<option>DISPLAY_NO_TEXT	</option>
						<option>FT_LOAD_FAIL	</option>
						<option>IK_ERROR+TAMP	</option>
						<option>KEYBOARD_LED_OFF	</option>
						<option>KEYBOARD_NOT_FUNCTIONING	</option>
						<option>LEDS_NOT_BURNING	</option>
						<option>LOW_SOUND	</option>
						<option>MAC_FAIL	</option>
						<option>MCR_FAIL	</option>
						<option>NFC_FAIL	</option>
						<option>NO_SOUND	</option>
						<option>NUMB_KBD_FAIL	</option>
						<option>ONE_LED_NOT_BURNING	</option>
						<option>ORANGE_DISPLAY	</option>
						<option>PERSOW_SW_LOAD_F	</option>
						<option>PRT_FAIL	</option>
						<option>STRIPES_DISPLAY	</option>
						<option>TAMP_ACT	</option>
						<option>TAMPER_ON_KEYBOARD	</option>
						<option>TAMPER_ON_SECURE_BOX	</option>
						<option>UNDEFINED	</option>
						<option>WHITE_DISPLAY_CONNECT	</option>
						<option>WHITE_DISPLAY_NO_CONNECT	</option>
						<option>WRONG_BACK_GROUND_COLOR	</option>
				</td>	
			</tr>
			<tr>
				<td>Issue Reproduced?</td>
				<td colspan="2">
						<input type=radio name='fct_defect' id='fct_defect' value='YES'>YES
						<input type=radio name='fct_defect' id='fct_defect' value='NO'>NO
				</td>
				<td><input type="text" size="50" name="fct_defect" value="<?php echo $row['fct_defect'];?>" /></td>
			</tr>
			<tr>
				<td>Test Performed </td>
				<td><select  name="Other_tests" id="Other_tests">
						<option><?php echo $row['Other_tests'];?></option>
						<option>&nbsp;</option>
						<OPTION>XJTAG : PASS	</OPTION>
						<OPTION>XJTAG : CHECK T	</OPTION>
						<OPTION>XJTAG : CHECK CHAIN	</OPTION>
						<OPTION>XJTAG : RTC FAILED	</OPTION>
				</td>		
			</tr>
			<tr>
				<td>repair change Mainline</td>
				<td><select  name="repair_1" id="repair_1">
						<option><?php echo $row['repair_1'];?></option>
						<option>&nbsp;</option>
						<OPTION>CHANGE ANTENNA	</OPTION>
						<OPTION>CHANGE BATTERY	</OPTION>
						<OPTION>CHANGE CCR	</OPTION>
						<OPTION>CHANGE CONNECTION	</OPTION>
						<OPTION>CHANGE COVER WHITE	</OPTION>
						<OPTION>CHANGE DISPLAY NO TEXT MAINCARD	</OPTION>
						<OPTION>CHANGE ELASTOMER	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CCR	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CONNECTION	</OPTION>
						<OPTION>CHANGE GSM ANTENNA	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL ML	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL XR	</OPTION>
						<OPTION>CHANGE ITABIRIK SECURITY FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD ALFANUM	</OPTION>
						<OPTION>CHANGE KEYBOARD FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD NUMERIC	</OPTION>
						<OPTION>CHANGE LCD	</OPTION>
						<OPTION>CHANGE LCD PROTECTION FOIL	</OPTION>
						<OPTION>CHANGE LCD WINDOW	</OPTION>
						<OPTION>CHANGE LCD WINDOW ADHESIVE FILM FOR LCD	</OPTION>
						<OPTION>CHANGE LCD YOM II	</OPTION>
						<OPTION>CHANGE MAINCARD	</OPTION>
						<OPTION>CHANGE MAINCARD ML	</OPTION>
						<OPTION>CHANGE MAINCARD XR	</OPTION>
						<OPTION>CHANGE MCR	</OPTION>
						<OPTION>CHANGE NFC ANTENNA	</OPTION>
						<OPTION>CHANGE NFC FLEX SMT	</OPTION>
						<OPTION>CHANGE NFC LENS	</OPTION>
						<OPTION>CHANGE NFC MODULE BACK 	</OPTION>
						<OPTION>CHANGE NFC MODULE FRONT	</OPTION>
						<OPTION>CHANGE NFC MODULE SELF A	</OPTION>
						<OPTION>CHANGE PCB NUDE ITABIRIK SECURE BOX	</OPTION>
						<OPTION>CHANGE PWB YOM II	</OPTION>
						<OPTION>CHANGE PWB YOM III	</OPTION>
						<OPTION>CHANGE SCREW YOMANI	</OPTION>
						<OPTION>CHANGE SCREW YONEO	</OPTION>
						<OPTION>CHANGE STIKER NFC	</OPTION>
						<OPTION>CHANGE SUBCARD	</OPTION>
						<OPTION>CHANGE TOP GREY YOM III	</OPTION>
						<OPTION>CHANGE TOP GREY YOMANI II 	</OPTION>
						<OPTION>CHANGE TRANSELF ADHESIVE FEET	</OPTION>
				</td>
				<td><select  name="repair_2" id="repair_2">
						<option><?php echo $row['repair_2'];?></option>
						<option><?php echo $row['repair_1'];?></option>
						<option>&nbsp;</option>
						<OPTION>CHANGE ANTENNA	</OPTION>
						<OPTION>CHANGE BATTERY	</OPTION>
						<OPTION>CHANGE CCR	</OPTION>
						<OPTION>CHANGE CONNECTION	</OPTION>
						<OPTION>CHANGE COVER WHITE	</OPTION>
						<OPTION>CHANGE DISPLAY NO TEXT MAINCARD	</OPTION>
						<OPTION>CHANGE ELASTOMER	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CCR	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CONNECTION	</OPTION>
						<OPTION>CHANGE GSM ANTENNA	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL ML	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL XR	</OPTION>
						<OPTION>CHANGE ITABIRIK SECURITY FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD ALFANUM	</OPTION>
						<OPTION>CHANGE KEYBOARD FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD NUMERIC	</OPTION>
						<OPTION>CHANGE LCD	</OPTION>
						<OPTION>CHANGE LCD PROTECTION FOIL	</OPTION>
						<OPTION>CHANGE LCD WINDOW	</OPTION>
						<OPTION>CHANGE LCD WINDOW ADHESIVE FILM FOR LCD	</OPTION>
						<OPTION>CHANGE LCD YOM II	</OPTION>
						<OPTION>CHANGE MAINCARD	</OPTION>
						<OPTION>CHANGE MAINCARD ML	</OPTION>
						<OPTION>CHANGE MAINCARD XR	</OPTION>
						<OPTION>CHANGE MCR	</OPTION>
						<OPTION>CHANGE NFC ANTENNA	</OPTION>
						<OPTION>CHANGE NFC FLEX SMT	</OPTION>
						<OPTION>CHANGE NFC LENS	</OPTION>
						<OPTION>CHANGE NFC MODULE BACK 	</OPTION>
						<OPTION>CHANGE NFC MODULE FRONT	</OPTION>
						<OPTION>CHANGE NFC MODULE SELF A	</OPTION>
						<OPTION>CHANGE PCB NUDE ITABIRIK SECURE BOX	</OPTION>
						<OPTION>CHANGE PWB YOM II	</OPTION>
						<OPTION>CHANGE PWB YOM III	</OPTION>
						<OPTION>CHANGE SCREW YOMANI	</OPTION>
						<OPTION>CHANGE SCREW YONEO	</OPTION>
						<OPTION>CHANGE STIKER NFC	</OPTION>
						<OPTION>CHANGE SUBCARD	</OPTION>
						<OPTION>CHANGE TOP GREY YOM III	</OPTION>
						<OPTION>CHANGE TOP GREY YOMANI II 	</OPTION>
						<OPTION>CHANGE TRANSELF ADHESIVE FEET	</OPTION>
				</td>
				<td><select  name="repair_3" id="repair_3">
						<option><?php echo $row['repair_3'];?></option>
						<option>&nbsp;</option>
						<option><?php echo $row['repair_1'];?></option>
						<option>&nbsp;</option>
						<OPTION>CHANGE ANTENNA	</OPTION>
						<OPTION>CHANGE BATTERY	</OPTION>
						<OPTION>CHANGE CCR	</OPTION>
						<OPTION>CHANGE CONNECTION	</OPTION>
						<OPTION>CHANGE COVER WHITE	</OPTION>
						<OPTION>CHANGE DISPLAY NO TEXT MAINCARD	</OPTION>
						<OPTION>CHANGE ELASTOMER	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CCR	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CONNECTION	</OPTION>
						<OPTION>CHANGE GSM ANTENNA	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL ML	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL XR	</OPTION>
						<OPTION>CHANGE ITABIRIK SECURITY FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD ALFANUM	</OPTION>
						<OPTION>CHANGE KEYBOARD FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD NUMERIC	</OPTION>
						<OPTION>CHANGE LCD	</OPTION>
						<OPTION>CHANGE LCD PROTECTION FOIL	</OPTION>
						<OPTION>CHANGE LCD WINDOW	</OPTION>
						<OPTION>CHANGE LCD WINDOW ADHESIVE FILM FOR LCD	</OPTION>
						<OPTION>CHANGE LCD YOM II	</OPTION>
						<OPTION>CHANGE MAINCARD	</OPTION>
						<OPTION>CHANGE MAINCARD ML	</OPTION>
						<OPTION>CHANGE MAINCARD XR	</OPTION>
						<OPTION>CHANGE MCR	</OPTION>
						<OPTION>CHANGE NFC ANTENNA	</OPTION>
						<OPTION>CHANGE NFC FLEX SMT	</OPTION>
						<OPTION>CHANGE NFC LENS	</OPTION>
						<OPTION>CHANGE NFC MODULE BACK 	</OPTION>
						<OPTION>CHANGE NFC MODULE FRONT	</OPTION>
						<OPTION>CHANGE NFC MODULE SELF A	</OPTION>
						<OPTION>CHANGE PCB NUDE ITABIRIK SECURE BOX	</OPTION>
						<OPTION>CHANGE PWB YOM II	</OPTION>
						<OPTION>CHANGE PWB YOM III	</OPTION>
						<OPTION>CHANGE SCREW YOMANI	</OPTION>
						<OPTION>CHANGE SCREW YONEO	</OPTION>
						<OPTION>CHANGE STIKER NFC	</OPTION>
						<OPTION>CHANGE SUBCARD	</OPTION>
						<OPTION>CHANGE TOP GREY YOM III	</OPTION>
						<OPTION>CHANGE TOP GREY YOMANI II 	</OPTION>
						<OPTION>CHANGE TRANSELF ADHESIVE FEET	</OPTION>
				</td>
				<td><select  name="repair_4" id="repair_4">
						<option><?php echo $row['repair_4'];?></option>
						<option>&nbsp;</option>
						<option><?php echo $row['repair_1'];?></option>
						<option>&nbsp;</option>
						<OPTION>CHANGE ANTENNA	</OPTION>
						<OPTION>CHANGE BATTERY	</OPTION>
						<OPTION>CHANGE CCR	</OPTION>
						<OPTION>CHANGE CONNECTION	</OPTION>
						<OPTION>CHANGE COVER WHITE	</OPTION>
						<OPTION>CHANGE DISPLAY NO TEXT MAINCARD	</OPTION>
						<OPTION>CHANGE ELASTOMER	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CCR	</OPTION>
						<OPTION>CHANGE FFC MAIN INTO CONNECTION	</OPTION>
						<OPTION>CHANGE GSM ANTENNA	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL ML	</OPTION>
						<OPTION>CHANGE ITABIRIK BACKPANEL XR	</OPTION>
						<OPTION>CHANGE ITABIRIK SECURITY FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD ALFANUM	</OPTION>
						<OPTION>CHANGE KEYBOARD FRAME	</OPTION>
						<OPTION>CHANGE KEYBOARD NUMERIC	</OPTION>
						<OPTION>CHANGE LCD	</OPTION>
						<OPTION>CHANGE LCD PROTECTION FOIL	</OPTION>
						<OPTION>CHANGE LCD WINDOW	</OPTION>
						<OPTION>CHANGE LCD WINDOW ADHESIVE FILM FOR LCD	</OPTION>
						<OPTION>CHANGE LCD YOM II	</OPTION>
						<OPTION>CHANGE MAINCARD	</OPTION>
						<OPTION>CHANGE MAINCARD ML	</OPTION>
						<OPTION>CHANGE MAINCARD XR	</OPTION>
						<OPTION>CHANGE MCR	</OPTION>
						<OPTION>CHANGE NFC ANTENNA	</OPTION>
						<OPTION>CHANGE NFC FLEX SMT	</OPTION>
						<OPTION>CHANGE NFC LENS	</OPTION>
						<OPTION>CHANGE NFC MODULE BACK 	</OPTION>
						<OPTION>CHANGE NFC MODULE FRONT	</OPTION>
						<OPTION>CHANGE NFC MODULE SELF A	</OPTION>
						<OPTION>CHANGE PCB NUDE ITABIRIK SECURE BOX	</OPTION>
						<OPTION>CHANGE PWB YOM II	</OPTION>
						<OPTION>CHANGE PWB YOM III	</OPTION>
						<OPTION>CHANGE SCREW YOMANI	</OPTION>
						<OPTION>CHANGE SCREW YONEO	</OPTION>
						<OPTION>CHANGE STIKER NFC	</OPTION>
						<OPTION>CHANGE SUBCARD	</OPTION>
						<OPTION>CHANGE TOP GREY YOM III	</OPTION>
						<OPTION>CHANGE TOP GREY YOMANI II 	</OPTION>
						<OPTION>CHANGE TRANSELF ADHESIVE FEET	</OPTION>
				</td>
				<td><input type="text" size="30" name="repair_5" value="<?php echo $row['repair_5'];?>" /></td>
			</tr>	
			<tr>
				<td>PCBA Test Results</td>
				<td><input type="text" size="30" name="PCBA_test_results" value="<?php echo $row['PCBA_test_results'];?>" /></td>
			</tr>
			<tr>
				<td>repair change PCB</td>
				<td>
					<select  name="repair_6" id="repair_6">
								<option><?php echo $row['repair_6'];?></option>
								<option>&nbsp;</option>
								<option>Change Battery	</option>
								<option>Change BGA U3	</option>
								<option>Change BGA U4	</option>
								<option>Change BGA U8	</option>
								<option>Change BGA U9	</option>
								<option>Change BGA U12	</option>
								<option>Change BGA U13	</option>
								<option>Change BGA U14	</option>
								<option>Change BGA U17	</option>
								<option>Change B2	</option>
								<option>Change D47	</option>
								<option>Change D49	</option>
								<option>Change J1	</option>
								<option>Change J2	</option>
								<option>Change J3	</option>
								<option>Change J5	</option>
								<option>Change J7	</option>
								<option>Change J8	</option>
								<option>Change J9	</option>
								<option>Change L2	</option>
								<option>Change P1	</option>
								<option>Change P2	</option>
								<option>Change P123_P124	</option>
								<option>Change SW3	</option>
								<option>Change SW4	</option>
								<option>Change SW6	</option>
								<option>Change T2	</option>
								<option>Change TR1	</option>
								<option>Change U1	</option>
								<option>Change U2	</option>
								<option>Change U3	</option>
								<option>Change U4	</option>
								<option>Change U5	</option>
								<option>Change U7	</option>
								<option>Change U8	</option>
								<option>Change U9	</option>
								<option>Change U10	</option>
								<option>Change U11	</option>
								<option>Change U13	</option>
								<option>Change U14	</option>
								<option>Change U16	</option>
								<option>Change U17	</option>
								<option>Change U18	</option>
								<option>Change U21	</option>
								<option>Change V18	</option>
								<option>Change X3	</option>
					</select>			
				</td>
				<td>
					<select  name="repair_7" id="repair_7">
								<option><?php echo $row['repair_7'];?></option>
								<option>&nbsp;</option>
								<option>Change Battery	</option>
								<option>Change BGA U3	</option>
								<option>Change BGA U4	</option>
								<option>Change BGA U8	</option>
								<option>Change BGA U9	</option>
								<option>Change BGA U12	</option>
								<option>Change BGA U13	</option>
								<option>Change BGA U14	</option>
								<option>Change BGA U17	</option>
								<option>Change B2	</option>
								<option>Change D47	</option>
								<option>Change D49	</option>
								<option>Change J1	</option>
								<option>Change J2	</option>
								<option>Change J3	</option>
								<option>Change J5	</option>
								<option>Change J7	</option>
								<option>Change J8	</option>
								<option>Change J9	</option>
								<option>Change L2	</option>
								<option>Change P1	</option>
								<option>Change P2	</option>
								<option>Change P123_P124	</option>
								<option>Change SW3	</option>
								<option>Change SW4	</option>
								<option>Change SW6	</option>
								<option>Change T2	</option>
								<option>Change TR1	</option>
								<option>Change U1	</option>
								<option>Change U2	</option>
								<option>Change U3	</option>
								<option>Change U4	</option>
								<option>Change U5	</option>
								<option>Change U7	</option>
								<option>Change U8	</option>
								<option>Change U9	</option>
								<option>Change U10	</option>
								<option>Change U11	</option>
								<option>Change U13	</option>
								<option>Change U14	</option>
								<option>Change U16	</option>
								<option>Change U17	</option>
								<option>Change U18	</option>
								<option>Change U21	</option>
								<option>Change V18	</option>
								<option>Change X3	</option>
					</select>	
				</td>
				<td>
					<select  name="repair_8" id="repair_8">
								<option><?php echo $row['repair_8'];?></option>
								<option>&nbsp;</option>
								<option>Change Battery</option>
								<option>Change BGA U3</option>
								<option>Change BGA U4</option>
								<option>Change BGA U8</option>
								<option>Change BGA U9	</option>
								<option>Change BGA U12	</option>
								<option>Change BGA U13	</option>
								<option>Change BGA U14	</option>
								<option>Change BGA U17	</option>
								<option>Change B2	</option>
								<option>Change D47	</option>
								<option>Change D49	</option>
								<option>Change J1	</option>
								<option>Change J2	</option>
								<option>Change J3	</option>
								<option>Change J5	</option>
								<option>Change J7	</option>
								<option>Change J8	</option>
								<option>Change J9	</option>
								<option>Change L2	</option>
								<option>Change P1	</option>
								<option>Change P2	</option>
								<option>Change P123_P124	</option>
								<option>Change SW3	</option>
								<option>Change SW4	</option>
								<option>Change SW6	</option>
								<option>Change T2	</option>
								<option>Change TR1	</option>
								<option>Change U1	</option>
								<option>Change U2	</option>
								<option>Change U3	</option>
								<option>Change U4	</option>
								<option>Change U5	</option>
								<option>Change U7	</option>
								<option>Change U8	</option>
								<option>Change U9	</option>
								<option>Change U10	</option>
								<option>Change U11	</option>
								<option>Change U13	</option>
								<option>Change U14	</option>
								<option>Change U16	</option>
								<option>Change U17	</option>
								<option>Change U18	</option>
								<option>Change U21	</option>
								<option>Change V18	</option>
								<option>Change X3	</option>
					</select>
				</td>
				<td>
					<select  name="repair_9" id="repair_9">
								<option><?php echo $row['repair_9'];?></option>
								<option>&nbsp;</option>
								<option>Change Battery</option>
								<option>Change BGA U3</option>
								<option>Change BGA U4</option>
								<option>Change BGA U8</option>
								<option>Change BGA U9	</option>
								<option>Change BGA U12	</option>
								<option>Change BGA U13	</option>
								<option>Change BGA U14	</option>
								<option>Change BGA U17	</option>
								<option>Change B2	</option>
								<option>Change D47	</option>
								<option>Change D49	</option>
								<option>Change J1	</option>
								<option>Change J2	</option>
								<option>Change J3	</option>
								<option>Change J5	</option>
								<option>Change J7	</option>
								<option>Change J8	</option>
								<option>Change J9	</option>
								<option>Change L2	</option>
								<option>Change P1	</option>
								<option>Change P2	</option>
								<option>Change P123_P124	</option>
								<option>Change SW3	</option>
								<option>Change SW4	</option>
								<option>Change SW6	</option>
								<option>Change T2	</option>
								<option>Change TR1	</option>
								<option>Change U1	</option>
								<option>Change U2	</option>
								<option>Change U3	</option>
								<option>Change U4	</option>
								<option>Change U5	</option>
								<option>Change U7	</option>
								<option>Change U8	</option>
								<option>Change U9	</option>
								<option>Change U10	</option>
								<option>Change U11	</option>
								<option>Change U13	</option>
								<option>Change U14	</option>
								<option>Change U16	</option>
								<option>Change U17	</option>
								<option>Change U18	</option>
								<option>Change U21	</option>
								<option>Change V18	</option>
								<option>Change X3	</option>
					</select>
				</td>
				
				<td><input type="text" size="30" name="repair_10" value="<?php echo $row['repair_10'];?>" /></td>
			</tr>	
			<tr>
				<td>Action Repair/Change</td>
				<td align='left'>
					<textarea rows='5' cols='45' name='Repair_actions_done'><?php echo $row['Repair_actions_done'];?></textarea>
				</td>
			</tr>
			<tr>
				<td>Hacking Inspected</td>
				<td colspan="2"><input type=radio name='Hacking_inspected' id='Hacking_inspected' value='NA'>NA &nbsp; <input type=radio name='Hacking_inspected' id='Hacking_inspected' value='NDF'>NDF &nbsp; <input type=radio name='Hacking_inspected' id='Hacking_inspected' value='NG'>NG</td>
				<td><input type="text" size="30" name="Hacking_inspected" value="<?php echo $row['Hacking_inspected'];?>" /></td>
			</tr>
			<tr>
				<td>Complete date</td>
				<td colspan="2"><input type="text" name="complete_date" size="15" value="<?php $tgl=date('d-m-Y'); echo $tgl;?>" disabled>
    				<a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.myForm.complete_date);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    			</td>
			</tr>
			<tr>
				<td>Warranty Status</td>
				<td colspan="2">
						<input type=radio name='warranty' value='Warranty'>Warranty
						<input type=radio name='warranty' value='Out of Warranty'>Out of Warranty
				</td>
			</tr>
			<tr>
				<td>Comments Manufacturer</td>
				<td colspan="3">
						<input type=radio name='Comments_manufacturer' id='Comments_manufacturer' value='Physical Damage - WL Liability'>Physical Damage - WL Liability
						<input type=radio name='Comments_manufacturer' id='Comments_manufacturer' value='No Defect Found - WL Liability'>No Defect Found - WL Liability
						<input type=radio name='Comments_manufacturer' id='Comments_manufacturer' value='Part Defective - TEC Liability'>Part Defective - TEC Liability
				</td>
			</tr>
			
			<tr>
				<td>&nbsp;</td>
				<td><input type="submit" value="Simpan" name="simpan"/></td>
			</tr>
		<?php
			}
		?>
		</table>
	</form>
	<iframe width=174 height=189 name="gToday:normal:calender/normal.js" id="gToday:normal:calender/normal.js" src="calender/ipopeng.htm" scrolling="no" frameborder="0" style="visibility:visible; z-index:999; position:absolute; top:-500px; left:-500px;">
</iframe>
</body>
</html>