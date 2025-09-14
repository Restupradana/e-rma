<!DOCTYPE html>
<html>
<head>
	<title>RMA</title>
	<meta http-equiv="Content-Type" content="text/html;">
   	<script language="javaScript" type="text/javascript" src="libs/calendar.js"></script>
   	<link href="calendar.css" rel="stylesheet" type="text/css">
	<script src="libs/jquery.min.js"></script>
        <script type='text/javascript'>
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
			function showText(num)
				{
					if(num==0)
					document.getElementById('remarks').style.display='none';

					else
					document.getElementById('remarks').style.display='block';

					return;
				}
	
        </script>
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
				width: 100%;
			}

			th, td {
				padding: 4px;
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
	<ul>
  		<li><a href="index.php">HOME</a></li>
		<li><a href="rma_data.php">INPUT DATA</a></li>
	</ul>
	</ul>
	<br>
	<form name="myForm" id="myForm" method="post" action="simpan_rma.php" onsubmit="return validateForm()"> 
	<table>
      		<th height="40" colspan="3"><div align="center"><b>DATA RMA</b></div></th> 
		<tr>
		<td>
  			<table width="540" border="0" align="center" cellpadding="0" cellspacing="0"> 
			
				<tr> 
      				<td height="30">RMA No</td> 
      				<td align="left">: 
      				<input name="rma_no" type="text" id="rma_no" ></td> 
    			</tr> 
			
    			<tr> 
      				<td height="30">Model </td> 
      				<td align="left">: 
						<select  name="model" id="model">
							<option>&nbsp;</option>
							<option>	PB Dot Head	</option>
							<option>	PB Dot Head	</option>
							<option>	DB Viking	</option>
							<option>	IRT	</option>
							<option>	Journal	</option>
							<option>	PTPB All In One	</option>
							<option>	PTPB Entry Level	</option>
							<option>	Snowhaven	</option>
							<option>	Sunlight	</option>
							<option>	EVA CVS	</option>
							<option>	 LVDT	</option>
							<option>	2st Bunch	</option>
							<option>	Dor Jounal	</option>
							<option>	DORNOCH	</option>
							<option>	DT-283	</option>
							<option>	ENDORSER	</option>
							<option>	Leap	</option>
							<option>	Leo	</option>
							<option>	N40CDT	</option>
							<option>	SCOTSCRAIG	</option>
							<option>	SCUBA	</option>
							<option>	ST1	</option>
							<option>	Stirling	</option>
							<option>	Stirling Mini	</option>
							<option>	U8	</option>
							<option>	USTPB	</option>
							<option>	AUGUSTA	</option>
							<option>	BOBBY	</option>
							<option>	BOBBY FO	</option>
							<option>	DUAL SAM	</option>
							<option>	EAGLE	</option>
							<option>	JPOS	</option>
							<option>	K8 & PRINT ENGINE	</option>
							<option>	PARK II	</option>
							<option>	PONY	</option>
							<option>	SAM FO	</option>
							<option>	SAM / Linerless SAM	</option>
							<option>	SCCO6	</option>
							<option>	Biscayne	</option>
							<option>	Bryce	</option>
							<option>	DENALI ENTRY	</option>
							<option>	DENALI PREMIUM	</option>
							<option>	Everglade	</option>
							<option>	PEARL	</option>
							<option>	Redwood	</option>
							<option>	TRUMAN	</option>
							<option>	CRABTREE	</option>
							<option>	IGUACU	</option>
							<option>	IMPACT 3/4	</option>
							<option>	INIGO	</option>
							<option>	KERMIT	</option>
							<option>	MACARENA	</option>
							<option>	MAMBO	</option>
							<option>	MARK V	</option>
							<option>	Montoya	</option>
							<option>	ZOOT	</option>
							<option>	B-415	</option>
							<option>	B-419	</option>
							<option>	B-452	</option>
							<option>	B-850	</option>
							<option>	B-EP	</option>
							<option>	B-EX	</option>
							<option>	B-SA4	</option>
							<option>	B-SP2D	</option>
							<option>	B-SX4/5	</option>
							<option>	B-SX6/8	</option>
							<option>	KP3000	</option>
							<option>	GENT	</option>
							<option>	KB1	</option>
							<option>	LIEGE	</option>
							<option>	ST-A10 BRUGGE-1	</option>
							<option>	ST-A20 BRUGGE-2	</option>
							<option>	ST-B10 Cordoba	</option>
							<option>	ST-B20 Brussel	</option>
							<option>	ST-C10	</option>
							<option>	BAMBOO	</option>
							<option>	CCR Card	</option>
							<option>	Comm Card GSM 2G	</option>
							<option>	Comm Card GSM 3G-EU	</option>
							<option>	Comm Card GSM 3G-US	</option>
							<option>	PCBA_YOMANI MAIN	</option>
							<option>	Printer	</option>
							<option>	Xenta BU	</option>
							<option>	Xenta MU	</option>
							<option>	Xenta NFC	</option>
							<option>	Xenta PCI PTS	</option>
							<option>	Xenta Printer	</option>
							<option>	Yomani MU	</option>
							<option>	YOMANI NFC	</option>
							<option>	YOMANI NFC 2	</option>
							<option>	YOMANI Terminal	</option>
							<option>	YOMANI Terminal 2	</option>
							<option>	YOMANI TERMINAL 3	</option>
							<option>	YONEO	</option>
							<option>	Yomova CounterTop	</option>
							<option>	Yomova CT Top RTC	</option>
							<option>	Yomova Main ATS1	</option>
							<option>	Yomova Main ATS2	</option>
							<option>	Yomova Portable	</option>
							<option>	Yomova Portable RTC	</option>
					</td>		

    			</tr> 
    			<tr> 
      				<td height="30">Serial Number</td> 
      				<td align="left">: 
      				<input name="serial_no" type="text" id="serial_no"></td> 
    			</tr> 
			<tr> 
      				<td height="30">Week Code</td> 
      				<td align="left">: 
      				<input name="week_code" type="text" id="week_code"></td> 
    			</tr> 
			<tr>
				<td height="30">Reject Description</td>
				<td align="left">
					<textarea rows="5" cols="25" name="reject_description" id="reject_description"></textarea>
				</td>
			</tr>
    			
  		</table> 
		</td>
		<td>
			<table border=0>
				<tr> 
      					<td height="30" rowspan="6">&nbsp;</td> 
    				</tr>
				<tr>
					<td>Card S/N</td>
					<td align="left">: 
      					<input name="card_sn" type="text" id="card_sn"></td>
				</tr>
				<tr>
					<td>TSE P/N</td>
					<td align="left">: 
      					<input name="tse_pn" type="text" id="tse_pn"></td>
				</tr>
				<tr>
					<td>CUST P/N</td>
					<td align="left">: 
      					<input name="cust_pn" type="text" id="cust_pn"></td>
				</tr>
				<tr>
				<td height="30">Action Repair/Change</td>
				<td align="left">
					<textarea rows="7" cols="25" name="action_repair" id="action_repair"></textarea>
				</td>
				<tr>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
			</tr>
			</table>
		</td>
		<td>
			<table>
				<tr>
					<td>&nbsp;</td>
					<td align="center">Name</td>
					<td align="left">Date<td>
				</tr>
				<tr>
					<td>Verification</td>
					<td align="left">: 
      					<input name="verification" type="text" id="verification"></td>
					<td align="left">
      					<input type="text" size="6" name="verification_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'verification_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Repair</td>
					<td align="left">: 
      					<input name="repair" type="text" id="repair"></td>
					<td align="left">
					<input type="text" size="6" name="repair_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'repair_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Structural Insp.</td>
					<td align="left">: 
      					<input name="str" type="text" id="str"></td>
					<td align="left">
					<input type="text" size="6" name="str_date" id="str_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'str_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Offline</td>
					<td align="left">: 
      					<input name="offline" type="text" id="offline"></td>
					<td align="left">
					<input type="text" size="6" name="offline_date" id="offline_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'offline_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Online</td>
					<td align="left">: 
      					<input name="online" type="text" id="online"></td>
					<td align="left">
					<input type="text" size="6" name="online_date" id="online_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'online_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Run In/Burn In</td>
					<td align="left">: 
      					<input name="runin" type="text" id="runin"></td>
					<td align="left">
					<input type="text" size="6" name="runin_date" id="runin_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'runin_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>QA Functional</td>
					<td align="left">: 
      					<input name="funcqa" type="text" id="funcqa"></td>
					<td align="left">
					<input type="text" size="6" name="funcqa_date" id="funcqa_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'funcqa_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>
				<tr>
					<td>Final Visual</td>
					<td align="left">: 
      					<input name="final" type="text" id="final"></td>
					<td align="left">
					<input type="text" size="6" name="final_date" id="final_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'final_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>	
				<tr>
					<td>Packing</td>
					<td align="left">: 
      					<input name="packing" type="text" id="packing"></td>
					<td align="left">
					<input type="text" size="6" name="packing_date" id="packing_date"><a href="#" onClick="setYears(1947, 2017);
       					showCalender(this, 'packing_date');">
      					<img src="picture/calender.png"></a></td>
				</tr>		
			</table>
		</td>
		</tr>
		<tr> 
      			<td>&nbsp;</td> 
      			<td height="50" align="center"><input type="submit" name="Submit" value="Simpan"></td> 
    		</tr>
	</table>
	<table id="calenderTable">
        <tbody id="calenderTableHead">
          <tr>
	    <td align="center">
			    <a href="#" onClick="closeCalender();"><font color="#003333" size="1">X</font></a>
			</td>	
            <td colspan="4" align="center">
	          <select onChange="showCalenderBody(createCalender(document.getElementById('selectYear').value,
	           this.selectedIndex, false));" id="selectMonth">
	              <option value="0">Jan</option>
	              <option value="1">Feb</option>
	              <option value="2">Mar</option>
	              <option value="3">Apr</option>
	              <option value="4">May</option>
	              <option value="5">Jun</option>
	              <option value="6">Jul</option>
	              <option value="7">Aug</option>
	              <option value="8">Sep</option>
	              <option value="9">Oct</option>
	              <option value="10">Nov</option>
	              <option value="11">Dec</option>
	          </select>
            </td>
            <td colspan="2" align="center">
		<select onChange="showCalenderBody(createCalender(this.value, 
				document.getElementById('selectMonth').selectedIndex, false));" id="selectYear">
		</select>
	    </td>
            		
	</tr>
       </tbody>
       <tbody id="calenderTableDays">
         <tr style="">
           <td>Sun</td><td>Mon</td><td>Tue</td><td>Wed</td><td>Thu</td><td>Fri</td><td>Sat</td>
         </tr>
       </tbody>
       <tbody id="calender"></tbody>
    </table>	
	</form>

</body>
</html>