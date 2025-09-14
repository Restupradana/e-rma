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
	
	function scanenter()
		{
		  $(":input").keypress(function(event){
    if (event.which == '10' || event.which == '13') {
        event.preventDefault();
    }
		});}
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
        animation: blinker 0.9s linear infinite;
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

<body onkeypress="scanenter()">
	<?php include 'header.php'; ?>
	<br>
	<?php
		include "koneksi.php";
		$id=$_GET['id'];
	
		$query=mysql_query("select * from tb_pcbain where id='$id'");
		$min_tanggal=mysql_fetch_array(mysql_query("select min(Reception_date) as min_tanggal from tb_pcbain"));
	?>
	

	<form name="myForm" action="updatepcbain.php" method="post" onsubmit="return sweet()">
		<table border="0">
		<?php
			while($row=mysql_fetch_array($query)){
	
			//Radio Button Function STATUS
			$XJTAG1ck = "";
			$Pending_Repair_Card = "";
			$XJTAG2ck = "";
			$Mainline_Test = "";
			$Pending_Shipment = "";
			$Complete = "";
			$Pending_Disposition = "";
			
			$status = $row['status'];
			
			if($status == "XJTAG 1"){
				$XJTAG1ck = "Checked";
			}else if($status == "Pending Repair Card"){
				$Pending_Repair_Card = "Checked";
			}else if($status == "XJTAG 2"){
				$XJTAG2ck = "Checked";
			}else if($status == "Main Line Test"){
				$Mainline_Test = "Checked";
			}else if($status == "Pending Shipment"){
				$Pending_Shipment = "Checked";
			}else if($status == "Complete"){
				$Complete = "Checked";
			}else if($status == "Pending Disposition"){
				$Pending_Disposition = "Checked";
			}else{
				$XJTAG1ck = "";
				$Pending_Repair_Card = "";
				$XJTAG2ck = "";
				$Mainline_Test = "";
				$Pending_Shipment = "";
				$Complete = "";
				$Pending_Disposition = "";
			}
			
			
			//Radio Button Function RAK Position
			$A1 = ""; $A2 = ""; $A3 = ""; $A4 = ""; $A5 = ""; $A6 = "";
			$B1 = ""; $B2 = "";	$B3 = ""; $B4 = "";	$B5 = ""; $B6 = "";
			$PCB_Area = ""; $Finished_Good = ""; $Completeds = "";
			
			$rak = $row['rak'];
			
			if($rak == "A1"){
				$A1 = "Checked";
			}else if($rak == "A2"){
				$A2 = "Checked";
			}else if($rak == "A3"){
				$A3 = "Checked";
			}else if($rak == "A4"){
				$A4 = "Checked";
			}else if($rak == "A5"){
				$A5 = "Checked";
			}else if($rak == "A6"){
				$A6 = "Checked";
			}else if($rak == "B1"){
				$B1 = "Checked";
			}else if($rak == "B2"){
				$B2 = "Checked";
			}else if($rak == "B3"){
				$B3 = "Checked";
			}else if($rak == "B4"){
				$B4 = "Checked";
			}else if($rak == "B5"){
				$B5 = "Checked";
			}else if($rak == "B6"){
				$B6 = "Checked";
			}else if($rak == "PCB_Area"){
				$PCB_Area = "Checked";
			}else if($rak == "Finished_Good"){
				$Finished_Good = "Checked";
			}else{
				$Completeds = "Checked";
			}
			
			
			//Radio Button Function Hacking_inspected
			$hckNA = ""; $hckNDF = ""; $hckNG = "";
			
			$Hacking_inspected = $row['Hacking_inspected'];
			
			if($Hacking_inspected == "NDF"){
				$hckNDF = "Checked";
			}else if($Hacking_inspected == "NG"){
				$hckNG = "Checked";
			}else if($Hacking_inspected == "NA"){
				$hckNA = "Checked";
			}else{
				$hckNA = ""; $hckNDF = ""; $hckNG = "";
			}
		
		
			//Radio Button Function Warranty
			$ok_warranty = ""; $out_warranty = "";
			
			$warranty = $row['warranty'];
			
			if($warranty == "Warranty"){
				$ok_warranty = "Checked";
			}else if($warranty == "Out of Warranty"){
				$out_warranty = "Checked";
			}else{
				$ok_warranty = ""; $out_warranty = "";
			}
			
			
			//Radio Button Function Battery Check
			$ok_battery = ""; $ng_battery = "";
			
			$Battery_check = $row['Battery_check'];
			
			if($Battery_check == "OK"){
				$ok_battery = "Checked";
			}else if($Battery_check == "NG"){
				$ng_battery = "Checked";
			}else{
				$ok_battery = ""; $ng_battery = "";
			}
			
			//Radio Button Function XJTAG1 BF
			$ok_xjtag1bf = ""; $ng_xjtag1bf = "";
			
			$XJTAG1 = $row['XJTAG1'];
			
			if($XJTAG1 == "OK"){
				$ok_xjtag1bf = "Checked";
			}else if($XJTAG1 == "NG"){
				$ng_xjtag1bf = "Checked";
			}else{
				$ok_xjtag1bf = ""; $ng_xjtag1bf = "";
			}
			
			//Radio Button Function XTAG1 AF
			$ok_xjtag2af = ""; $ng_xjtag2af = "";
			
			$XJTAG2 = $row['XJTAG2'];
			
			if($XJTAG2 == "OK"){
				$ok_xjtag2af = "Checked";
			}else if($XJTAG2 == "NG"){
				$ng_xjtag2af = "Checked";
			}else{
				$ok_xjtag2af = ""; $ng_xjtag2af = "";
			}
		
			//Radio Button Function Mainline Test
			$ok_mltest = ""; $ng_mltest = "";
			
			$Mainline_test = $row['Mainline_test'];
			
			if($Mainline_test == "OK"){
				$ok_mltest = "Checked";
			}else if($Mainline_test == "NG"){
				$ng_mltest = "Checked";
			}else{
				$ok_mltest = ""; $ng_mltest = "";
			}
			
			//Radio Button Function New MAC Add Status
			$ok_newmac = ""; $ng_newmac = "";
			
			$New_MAC_add_status = $row['New_MAC_add_status'];
			
			if($New_MAC_add_status == "OK"){
				$ok_newmac = "Checked";
			}else if($New_MAC_add_status == "NG"){
				$ng_newmac = "Checked";
			}else{
				$ok_newmac = ""; $ng_newmac = "";
			}
			
			//Radio Button Function Visual Check 2
			$ok_vischeck2 = ""; $ng_vischeck2 = "";
			
			$Visual_check2_stat = $row['Visual_check2_stat'];
			
			if($Visual_check2_stat == "OK"){
				$ok_vischeck2 = "Checked";
			}else if($Visual_check2_stat == "NG"){
				$ng_vischeck2 = "Checked";
			}else{
				$ok_vischeck2 = ""; $ng_vischeck2 = "";
			}
			
			
			//Radio Button Function Comments_manufacturer
			$physicaldmg = ""; $nodefect = ""; $partdefect = "";
			
			$Comments_manufacturer = $row['Comments_manufacturer'];
			
			if($Comments_manufacturer == "Physical Damage - WL Liability"){
				$physicaldmg = "Checked";
			}else if($Comments_manufacturer == "No Defect Found - WL Liability"){
				$nodefect = "Checked";
			}else if($Comments_manufacturer == "Part Defective - TEC Liability"){
				$partdefect = "Checked";
			}else{
				$physicaldmg = ""; $nodefect = ""; $partdefect = "";
			}
			
			//Autofill Model
			$models = "";
			$manufacturernr = $row['Manufacturer_part_number'];;
			
			if($manufacturernr == "7137120020"){
				$models = "PCBA_YOMANI KEYB_037-120020-X";
			}else if($manufacturernr == "7140120010"){
				$models = "YOMANI II XR MAIN BK";
			}else if($manufacturernr == "7140120011"){
				$models = "YOMANI II ML MAIN BK";
			}else if($manufacturernr == "7142120011"){
				$models = "PCBA KIRUNA MAIN WITHOUT LCD";
			}else if($manufacturernr == "7149120010"){
				$models = "PCBA_EVA CVS MAIN_049-120010";
			}else if($manufacturernr == "7150120010"){
				$models = "PCBA_YOMANI III MAIN_050-120010";
			}else{
				$models = "UNKNOWN MODEL";
			}
			
		?>
			<input type="hidden" name="id" value="<?php echo $id;?>"/>
			<tr>
				<th colspan="5" align="center">UPDATE DATA RMA MAIN CARD</th>
			</tr>
			<tr>
				<td>SN</td><td>
				<input type="text" name="SN" value="<?php echo strtoupper($row['SN']);?>" readonly /> &nbsp; <b><blink><?php echo $row['RMA_counter'];?> </blink></b></td>
				<td>&nbsp;</td>
				<td><b>STATUS</b></td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>MAC Address</td>
				<td><input type="text" name="MAC_address" value="<?php echo strtoupper($row['MAC_address']);?>" readonly /></td>
				<td>&nbsp;</td>
				<td rowspan="3">
				
				<div class="form-check form-check-inline">
				  <input <?php echo $XJTAG1ck; ?> class="form-check-input" type="radio" name="status" value="XJTAG 1">
				  <label class="form-check-label" for="matchtype">XJTAG 1</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $Pending_Repair_Card; ?> class="form-check-input" type="radio" name="status"  value="Pending Repair Card">
				  <label class="form-check-label" for="matchtype">Pending Repair Card</label>
				</div>
				  <input <?php echo $XJTAG2ck; ?> class="form-check-input" type="radio" name="status" value="XJTAG 2">
				  <label class="form-check-label" for="matchtype">XJTAG 2</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $Mainline_Test; ?> class="form-check-input" type="radio" name="status"  value="Main Line Test">
				  <label class="form-check-label" for="matchtype">Main Line Test</label>
				</div>
				  <input <?php echo $Pending_Shipment; ?> class="form-check-input" type="radio" name="status" value="Pending Shipment">
				  <label class="form-check-label" for="matchtype">Pending Shipment</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $Complete; ?> class="form-check-input" type="radio" name="status"  value="Complete">
				  <label class="form-check-label" for="matchtype">Complete</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $Pending_Disposition; ?> class="form-check-input" type="radio" name="status"  value="Pending Disposition">
				  <label class="form-check-label" for="matchtype">Pending Disposition</label>
				</div>
				</td>	
			</tr>
			<tr>
				<td>Manufacturer Part Number</td>
				<td colspan=2><input type="text" name="Manufacturer_part_number" value="<?php echo $row['Manufacturer_part_number'];?>" />
				</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Model</td>
				<td colspan=4><input size="35" type="text" name="model" value="<?php echo $models;?>" /></td>				
			</tr>
			<tr>
				<td>Reception Date</td>
				<td colspan="2"><input type="text" name="Reception_date" size="20" value="<?php echo $row['Reception_date'];?>" />
    				<a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.myForm.Reception_date);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    			</td>
				<td><b>RAK POSITION</b></td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Week Code</td>
				<td><input type="text" size="20" name="Week_Code" value="<?php echo $row['Week_Code'];?>" /></td>
				<td>&nbsp;</td>
				<td rowspan="2" colspan="2">
				
				<div class="form-check form-check-inline">
				  <input <?php echo $A1; ?> class="form-check-input" type="radio" name="rak" value="A1">
				  <label class="form-check-label" for="matchtype">A1</label>&nbsp;
				  <input <?php echo $A2; ?> class="form-check-input" type="radio" name="rak"  value="A2">
				  <label class="form-check-label" for="matchtype">A2</label>&nbsp;
				  <input <?php echo $A3; ?> class="form-check-input" type="radio" name="rak" value="A3">
				  <label class="form-check-label" for="matchtype">A3</label>&nbsp;
				  <input <?php echo $A4; ?> class="form-check-input" type="radio" name="rak"  value="A4">
				  <label class="form-check-label" for="matchtype">A4</label>&nbsp;
				  <input <?php echo $A5; ?> class="form-check-input" type="radio" name="rak" value="A5">
				  <label class="form-check-label" for="matchtype">A5</label>&nbsp;
				  <input <?php echo $A6; ?> class="form-check-input" type="radio" name="rak"  value="A6">
				  <label class="form-check-label" for="matchtype">A6</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $B1; ?> class="form-check-input" type="radio" name="rak" value="B1">
				  <label class="form-check-label" for="matchtype">B1</label>&nbsp;
				  <input <?php echo $B2; ?> class="form-check-input" type="radio" name="rak"  value="B2">
				  <label class="form-check-label" for="matchtype">B2</label>&nbsp;
				  <input <?php echo $B3; ?> class="form-check-input" type="radio" name="rak" value="B3">
				  <label class="form-check-label" for="matchtype">B3</label>&nbsp;
				  <input <?php echo $B4; ?> class="form-check-input" type="radio" name="rak"  value="B4">
				  <label class="form-check-label" for="matchtype">B4</label>&nbsp;
				  <input <?php echo $B5; ?> class="form-check-input" type="radio" name="rak" value="B5">
				  <label class="form-check-label" for="matchtype">B5</label>&nbsp;
				  <input <?php echo $B6; ?> class="form-check-input" type="radio" name="rak"  value="B6">
				  <label class="form-check-label" for="matchtype">B6</label>
				</div>
				<div class="form-check form-check-inline">
				  <input <?php echo $PCB_Area; ?> class="form-check-input" type="radio" name="rak" value="PCB_Area">
				  <label class="form-check-label" for="matchtype">PCB Area</label>&nbsp;&nbsp;&nbsp;
				  <input <?php echo $Finished_Good; ?> class="form-check-input" type="radio" name="rak"  value="Finished_Good">
				  <label class="form-check-label" for="matchtype">Finished Good Area</label>&nbsp;
				  <input <?php echo $Completeds; ?> class="form-check-input" type="radio" name="rak"  value="">
				  <label class="form-check-label" for="matchtype">NONE</label>&nbsp;
				</div>				
				</td>
			</tr>
			<tr>
				<td>Rev No.</td>
				<td><input type="text" size="20" name="Rev_No" value="<?php echo $row['Rev_No'];?>" /></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>Verification By (Mainline)</td>
				<td><input type="text" size="20" name="Verification_by_ml" value="<?php echo $row['Verification_by_ml'];?>"></td>
				<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Visual Check</td>
				<td colspan=4><input type="text" size="35" name="Visual_check1val1" value="<?php echo $row['Visual_check1val1'];?>">&nbsp;
				<input type="text" size="35" name="Visual_check1val2" value="<?php echo $row['Visual_check1val2'];?>">&nbsp;
				<input type="text" size="35" name="Visual_check1val3" value="<?php echo $row['Visual_check1val3'];?>"></td>
			</tr>
			<tr>
				<td>Battery Check</td>
				<td>
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_battery; ?> class="form-check-input" type="radio" name="Battery_check" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_battery; ?> class="form-check-input" type="radio" name="Battery_check"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td>
				<td colspan=3><input type="text" size="15" name="Battery_voltage" placeholder="Input Battery Voltage" value="<?php echo $row['Battery_voltage'];?>"/> Volt</td>
			</tr>
			<tr>
				<td>XJTAG 1 (B/F Repair)</td>
				<td>
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_xjtag1bf; ?> class="form-check-input" type="radio" name="XJTAG1" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_xjtag1bf; ?> class="form-check-input" type="radio" name="XJTAG1"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td>
				<td><select  name="XJTAG1val1" id="XJTAG1val1">
						<OPTION><?php echo $row['XJTAG1val1']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
				<td><select  name="XJTAG1val2" id="XJTAG1val2">
						<OPTION><?php echo $row['XJTAG1val2']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
				<td><select  name="XJTAG1val3" id="XJTAG1val3">
						<OPTION><?php echo $row['XJTAG1val3']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td><td>&nbsp;</td>
				<td><select  name="XJTAG1val4" id="XJTAG1val4">
						<OPTION><?php echo $row['XJTAG1val4']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
				<td><select  name="XJTAG1val5" id="XJTAG1val5">
						<OPTION><?php echo $row['XJTAG1val5']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
				<td><select  name="XJTAG1val6" id="XJTAG1val6">
						<OPTION><?php echo $row['XJTAG1val6']; ?></OPTION>
						<OPTION>Power Up</OPTION>
						<OPTION>4.8V (TP78)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>5.009V (TP74)</OPTION>
						<OPTION>3.3V (TP88)</OPTION>
						<OPTION>1.8V (TP89)</OPTION>
						<OPTION>1.0V (TP90)</OPTION>
						<OPTION>1.2V (TP81)</OPTION>
						<OPTION>VUP (TP77)</OPTION>
						<OPTION>VREG (TP76)</OPTION>
						<OPTION>ETH_LED_LINK (TP9)</OPTION>
						<OPTION>ETH_LED_ACT (TPII)</OPTION>
						<OPTION>3.3V-ANA (TP2)</OPTION>
						<OPTION>VDD_1.2 (TP52)</OPTION>
						<OPTION>3.3V (TP57)</OPTION>
						<OPTION>CCR_BL_A (TP37)</OPTION>
						<OPTION>DIS_BL_A (TP35)</OPTION>
						<OPTION>SDA (TP97)</OPTION>
						<OPTION>MCR_BL-A 9TP51)</OPTION>
						<OPTION>KBD_BL_A (P6-17)</OPTION>
						<OPTION>Battery Current</OPTION>
						<OPTION>Battery Voltage</OPTION>
						<OPTION>Vbat (TP53)</OPTION>
						<OPTION>Test USB</OPTION>
						<OPTION>4.8V TP78 (USB)</OPTION>
						<OPTION>Buzzer Frequency</OPTION>
						<OPTION>Buzzer Amplitude</OPTION>
						<OPTION>Check Chain</OPTION>
						<OPTION>Connection Test</OPTION>
						<OPTION>DDR</OPTION>
						<OPTION>Ethernet</OPTION>
						<OPTION>RS232</OPTION>
						<OPTION>Q2 On</OPTION>
						<OPTION>Q2 Off</OPTION>
						<OPTION>Q3 On</OPTION>
						<OPTION>Q3 Off</OPTION>
						<OPTION>Q5 On</OPTION>
						<OPTION>Q5 Off</OPTION>
						<OPTION>Q8 On</OPTION>
						<OPTION>Q8 Off</OPTION>
						<OPTION>PN512</OPTION>
						<OPTION>TDA8026</OPTION>
						<OPTION>NAND Flash</OPTION>
						<OPTION>Register Operations</OPTION>
						<OPTION>Read Tamper A0</OPTION>
						<OPTION>Read Tamper A1</OPTION>
						<OPTION>Read Tamper B0</OPTION>
						<OPTION>Read Tamper C0</OPTION>
						<OPTION>Read Tamper D0</OPTION>
						<OPTION>Read Tamper D1</OPTION>
						<OPTION>OTP</OPTION>
				</td>
			</tr>	
				<td>PCB Repair</td>
				<td>&nbsp;</td>
				<td>
					<select  name="repair_1" id="repair_1">
								<option><?php echo $row['repair_1']; ?></option>
					<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT repair_6 from tb_pcbain";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							$qtabelnew = "";
							$qtabels = $qtabel['repair_6'];
							
							if($qtabels == "Remove Capacitor" || ($qtabels == "Change Change Connector") || ($qtabels == "Change Battery") || ($qtabels == "Reset Button") ||
							($qtabels == "Change Capacitor") || ($qtabels == "Change U16") || ($qtabels == "Change SAM") || ($qtabels == "Change U13") || ($qtabels == "Change U8") ||
							($qtabels == "Change U9") || ($qtabels == "Change U52") || ($qtabels == "Change U57") || ($qtabels == "Change 24") || ($qtabels == "Change FL 14") ||
							($qtabels == "Change R57") || ($qtabels == "Change R50") || ($qtabels == "Change U7") || ($qtabels == "Change U9") || ($qtabels == "Change X3") ||
							($qtabels == "Change U10") || ($qtabels == "Change Buzzer") || ($qtabels == "Change D49") || ($qtabels == "Change C110") || ($qtabels == "Change P6") ||
							($qtabels == "Change P10")){
								$qtabelnew = "";
							}else{
								$qtabelnew = $qtabels;
							}
							echo '<option value="'.$qtabelnew.'">'.$qtabelnew.'</option>';				
						}
					?>
								<option disabled>===============</option>
								<option>Remove Capacitor</option>
								<option>Change Connector</option>
								<option>Change Battery</option>
								<option>Reset Button</option>
								<option>Change Capacitor</option>
								<option>Change U16</option>
								<option>Change SAM</option>
								<option>Change U13</option>
								<option>Change U8</option>
								<option>Change U9</option>
								<option>Change U52</option>
								<option>Change U57</option>
								<option>Change P24</option>
								<option>Change FL 14</option>
								<option>Change R57</option>
								<option>Change R50</option>
								<option>Change U7</option>
								<option>Change U9</option>
								<option>Change X3</option>
								<option>Change U10</option>
								<option>Change Buzzer</option>
								<option>Change D49</option>
								<option>Change C110</option>
								<option>Change P6</option>
								<option>Change P10</option>
					</select>			
				</td>
				<td>
					<select  name="repair_2" id="repair_2">
								<option><?php echo $row['repair_2']; ?></option>
					<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT repair_6 from tb_pcbain";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							$qtabelnew = "";
							$qtabels = $qtabel['repair_6'];
							
							if($qtabels == "Remove Capacitor" || ($qtabels == "Change Change Connector") || ($qtabels == "Change Battery") || ($qtabels == "Reset Button") ||
							($qtabels == "Change Capacitor") || ($qtabels == "Change U16") || ($qtabels == "Change SAM") || ($qtabels == "Change U13") || ($qtabels == "Change U8") ||
							($qtabels == "Change U9") || ($qtabels == "Change U52") || ($qtabels == "Change U57") || ($qtabels == "Change 24") || ($qtabels == "Change FL 14") ||
							($qtabels == "Change R57") || ($qtabels == "Change R50") || ($qtabels == "Change U7") || ($qtabels == "Change U9") || ($qtabels == "Change X3") ||
							($qtabels == "Change U10") || ($qtabels == "Change Buzzer") || ($qtabels == "Change D49") || ($qtabels == "Change C110") || ($qtabels == "Change P6") ||
							($qtabels == "Change P10")){
								$qtabelnew = "";
							}else{
								$qtabelnew = $qtabels;
							}
							echo '<option value="'.$qtabelnew.'">'.$qtabelnew.'</option>';				
						}
					?>
								<option disabled>===============</option>
								<option>Remove Capacitor</option>
								<option>Change Connector</option>
								<option>Change Battery</option>
								<option>Reset Button</option>
								<option>Change Capacitor</option>
								<option>Change U16</option>
								<option>Change SAM</option>
								<option>Change U13</option>
								<option>Change U8</option>
								<option>Change U9</option>
								<option>Change U52</option>
								<option>Change U57</option>
								<option>Change P24</option>
								<option>Change FL 14</option>
								<option>Change R57</option>
								<option>Change R50</option>
								<option>Change U7</option>
								<option>Change U9</option>
								<option>Change X3</option>
								<option>Change U10</option>
								<option>Change Buzzer</option>
								<option>Change D49</option>
								<option>Change C110</option>
								<option>Change P6</option>
								<option>Change P10</option>
					</select>	
				</td>
				<td>
					<select  name="repair_3" id="repair_3">
								<option><?php echo $row['repair_3']; ?></option>
					<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT repair_6 from tb_pcbain";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							$qtabelnew = "";
							$qtabels = $qtabel['repair_6'];
							
							if($qtabels == "Remove Capacitor" || ($qtabels == "Change Change Connector") || ($qtabels == "Change Battery") || ($qtabels == "Reset Button") ||
							($qtabels == "Change Capacitor") || ($qtabels == "Change U16") || ($qtabels == "Change SAM") || ($qtabels == "Change U13") || ($qtabels == "Change U8") ||
							($qtabels == "Change U9") || ($qtabels == "Change U52") || ($qtabels == "Change U57") || ($qtabels == "Change 24") || ($qtabels == "Change FL 14") ||
							($qtabels == "Change R57") || ($qtabels == "Change R50") || ($qtabels == "Change U7") || ($qtabels == "Change U9") || ($qtabels == "Change X3") ||
							($qtabels == "Change U10") || ($qtabels == "Change Buzzer") || ($qtabels == "Change D49") || ($qtabels == "Change C110") || ($qtabels == "Change P6") ||
							($qtabels == "Change P10")){
								$qtabelnew = "";
							}else{
								$qtabelnew = $qtabels;
							}
							echo '<option value="'.$qtabelnew.'">'.$qtabelnew.'</option>';				
						}
					?>
								<option disabled>===============</option>
								<option>Remove Capacitor</option>
								<option>Change Connector</option>
								<option>Change Battery</option>
								<option>Reset Button</option>
								<option>Change Capacitor</option>
								<option>Change U16</option>
								<option>Change SAM</option>
								<option>Change U13</option>
								<option>Change U8</option>
								<option>Change U9</option>
								<option>Change U52</option>
								<option>Change U57</option>
								<option>Change P24</option>
								<option>Change FL 14</option>
								<option>Change R57</option>
								<option>Change R50</option>
								<option>Change U7</option>
								<option>Change U9</option>
								<option>Change X3</option>
								<option>Change U10</option>
								<option>Change Buzzer</option>
								<option>Change D49</option>
								<option>Change C110</option>
								<option>Change P6</option>
								<option>Change P10</option>
					</select>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td><td>&nbsp;</td>
				<td>
					<select  name="repair_4" id="repair_4">
								<option><?php echo $row['repair_4']; ?></option>
					<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT repair_6 from tb_pcbain";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							$qtabelnew = "";
							$qtabels = $qtabel['repair_6'];
							
							if($qtabels == "Remove Capacitor" || ($qtabels == "Change Change Connector") || ($qtabels == "Change Battery") || ($qtabels == "Reset Button") ||
							($qtabels == "Change Capacitor") || ($qtabels == "Change U16") || ($qtabels == "Change SAM") || ($qtabels == "Change U13") || ($qtabels == "Change U8") ||
							($qtabels == "Change U9") || ($qtabels == "Change U52") || ($qtabels == "Change U57") || ($qtabels == "Change 24") || ($qtabels == "Change FL 14") ||
							($qtabels == "Change R57") || ($qtabels == "Change R50") || ($qtabels == "Change U7") || ($qtabels == "Change U9") || ($qtabels == "Change X3") ||
							($qtabels == "Change U10") || ($qtabels == "Change Buzzer") || ($qtabels == "Change D49") || ($qtabels == "Change C110") || ($qtabels == "Change P6") ||
							($qtabels == "Change P10")){
								$qtabelnew = "";
							}else{
								$qtabelnew = $qtabels;
							}
							echo '<option value="'.$qtabelnew.'">'.$qtabelnew.'</option>';				
						}
					?>
								<option disabled>===============</option>
								<option>Remove Capacitor</option>
								<option>Change Connector</option>
								<option>Change Battery</option>
								<option>Reset Button</option>
								<option>Change Capacitor</option>
								<option>Change U16</option>
								<option>Change SAM</option>
								<option>Change U13</option>
								<option>Change U8</option>
								<option>Change U9</option>
								<option>Change U52</option>
								<option>Change U57</option>
								<option>Change P24</option>
								<option>Change FL 14</option>
								<option>Change R57</option>
								<option>Change R50</option>
								<option>Change U7</option>
								<option>Change U9</option>
								<option>Change X3</option>
								<option>Change U10</option>
								<option>Change Buzzer</option>
								<option>Change D49</option>
								<option>Change C110</option>
								<option>Change P6</option>
								<option>Change P10</option>
					</select>
				</td>
				<td>
					<select  name="repair_5" id="repair_5">
								<option><?php echo $row['repair_5']; ?></option>
					<?php
						error_reporting(0);
						include "koneksi.php";
						$query = "select DISTINCT repair_6 from tb_pcbain";
						$hasil = mysql_query($query);
						while ($qtabel = mysql_fetch_assoc($hasil))
						{
							$qtabelnew = "";
							$qtabels = $qtabel['repair_6'];
							
							if($qtabels == "Remove Capacitor" || ($qtabels == "Change Change Connector") || ($qtabels == "Change Battery") || ($qtabels == "Reset Button") ||
							($qtabels == "Change Capacitor") || ($qtabels == "Change U16") || ($qtabels == "Change SAM") || ($qtabels == "Change U13") || ($qtabels == "Change U8") ||
							($qtabels == "Change U9") || ($qtabels == "Change U52") || ($qtabels == "Change U57") || ($qtabels == "Change 24") || ($qtabels == "Change FL 14") ||
							($qtabels == "Change R57") || ($qtabels == "Change R50") || ($qtabels == "Change U7") || ($qtabels == "Change U9") || ($qtabels == "Change X3") ||
							($qtabels == "Change U10") || ($qtabels == "Change Buzzer") || ($qtabels == "Change D49") || ($qtabels == "Change C110") || ($qtabels == "Change P6") ||
							($qtabels == "Change P10")){
								$qtabelnew = "";
							}else{
								$qtabelnew = $qtabels;
							}
							echo '<option value="'.$qtabelnew.'">'.$qtabelnew.'</option>';				
						}
					?>
								<option disabled>===============</option>
								<option>Remove Capacitor</option>
								<option>Change Connector</option>
								<option>Change Battery</option>
								<option>Reset Button</option>
								<option>Change Capacitor</option>
								<option>Change U16</option>
								<option>Change SAM</option>
								<option>Change U13</option>
								<option>Change U8</option>
								<option>Change U9</option>
								<option>Change U52</option>
								<option>Change U57</option>
								<option>Change P24</option>
								<option>Change FL 14</option>
								<option>Change R57</option>
								<option>Change R50</option>
								<option>Change U7</option>
								<option>Change U9</option>
								<option>Change X3</option>
								<option>Change U10</option>
								<option>Change Buzzer</option>
								<option>Change D49</option>
								<option>Change C110</option>
								<option>Change P6</option>
								<option>Change P10</option>
					</select>
				</td>
				<td><input type="text" size="18" name="repair_6" placeholder="New Job Repair Here" value="<?php echo $row['repair_6'];?>"/></td>
			</tr>	
			<tr>
				<td>XJTAG 2 (A/F Repair)</td>
				<td>
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_xjtag2af; ?> class="form-check-input" type="radio" name="XJTAG2" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_xjtag2af; ?> class="form-check-input" type="radio" name="XJTAG2"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Main Line Test</td>
				<td>
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_mltest; ?> class="form-check-input" type="radio" name="Mainline_test" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_mltest; ?> class="form-check-input" type="radio" name="Mainline_test"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>New MAC Address</td>
				<td>
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_newmac; ?> class="form-check-input" type="radio" name="New_MAC_add_status" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_newmac; ?> class="form-check-input" type="radio" name="New_MAC_add_status"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td>
				<td><input type="text" size="18" name="New_MAC_add_val" onkeypress="scanenter()" placeholder="Input MAC Address Here"
					value="<?php echo $row['New_MAC_add_val'];?>"/></td>
				<td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Visual Check 2</td>
				<td colspan="4">
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_vischeck2; ?> class="form-check-input" type="radio" name="Visual_check2_stat" value="OK">
				  <label class="form-check-label" for="matchtype">OK</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $ng_vischeck2; ?> class="form-check-input" type="radio" name="Visual_check2_stat"  value="NG">
				  <label class="form-check-label" for="matchtype">NG</label>
				</div>
				</td>
			</tr>
			<tr>
				<td>Complete Date</td>
				<td colspan="2"><input type="text" name="complete_date" size="15" value="<?php echo $row['complete_date'];?>" />
    				<a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.myForm.complete_date);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    			</td>
				<td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Warranty Status</td>
				<td colspan="4">
				<div class="form-check form-check-inline">
				  <input <?php echo $ok_warranty; ?> class="form-check-input" type="radio" name="warranty" value="Warranty">
				  <label class="form-check-label" for="matchtype">Warranty</label>&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $out_warranty; ?> class="form-check-input" type="radio" name="warranty"  value="Out of Warranty">
				  <label class="form-check-label" for="matchtype">Out Of Warranty</label>
				</div>
				</td>
			</tr>
			<tr>
				<td>Comments Manufacturer</td>
				<td colspan="3">
				<div class="form-check form-check-inline">
				  <input <?php echo $physicaldmg; ?> class="form-check-input" type="radio" name="Comments_manufacturer" value="Physical Damage - WL Liability">
				  <label class="form-check-label" for="matchtype">Physical Damage - WL Liability</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $nodefect; ?> class="form-check-input" type="radio" name="Comments_manufacturer"  value="No Defect Found - WL Liability">
				  <label class="form-check-label" for="matchtype">No Defect Found - WL Liability</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				  <input <?php echo $partdefect; ?> class="form-check-input" type="radio" name="Comments_manufacturer"  value="Part Defective - TEC Liability">
				  <label class="form-check-label" for="matchtype">Part Defective - TEC Liability</label>
				</div>
				</td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="4"><input type="submit" value="SAVE DATA" name="simpan"/></td>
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