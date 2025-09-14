<!DOCTYPE html>
<html lang="en">
<head>
  <title>E-RMA : REPORT - RMA COMMON</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <style>
    /* Set height of the grid so .sidenav can be 100% (adjust if needed) */
    .row.content {height: 1500px}
    
    /* Set gray background color and 100% height */
    .sidenav {
      background-color: #f1f1f1;
      height: 100%;
    }
    
    /* Set black background color, white text and some padding */
    footer {
      background-color: #555;
      color: white;
      padding: 15px;
    }
    
    /* On small screens, set height to 'auto' for sidenav and grid */
    @media screen and (max-width: 767px) {
      .sidenav {
        height: auto;
        padding: 15px;
      }
      .row.content {height: auto;} 
    }
	.img-responsive {
	max-width: 60px; 
	display:block; 
	height: auto;
	float: left;
	margin: 5px;
	}
	table {
    			border-collapse: collapse;
    			width: 100%;
			}

		th, td {
    			padding: 4px;
    			font-size: 100%;	
			}

		tr:nth-child(even){background-color: #f2f2f2}

		th {
    			background-color: #4CAF50;
    			color: white;
			}	
	li a:hover {
			background-color: #111111;
			}
			
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row content">
    <div class="col-sm-3 sidenav">
      <h3><center>TIE RMA <br>MONITORING STATUS</center></h3>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">HOME</a></li>
		<li><a href="index.php">RMA INGENICO</a></li>
		<li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
		<li><a href="common.php">COMMON RMA</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
		<li><a href="byrma.php">BY RMA NO</a></li>
		<li><a href="byperiod.php">BASED ON PERIOD</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
		<li><a href="yomani1.php">RMA INGENICO</a></li>
		<li><a href="uploadccr.php">FRU RMA PCBA CARD INGENICO</a></li>
		<li><a href="rma_common.php">COMMON RMA</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
		<li><a href="yom_rpt1.php">RMA INGENICO</a></li>
		<li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
		<li><a href="rma_rpt1.php"><h3><b>>>COMMON RMA</b></h3></a></li>
      </ul><br>
    </div>

    <div class="col-sm-9">
	<h4><small>DOWNLOAD REPORT</small></h4>		
      <h2>RMA COMMON</h2>
      <hr>
			<table width=100%>
				<tr>
					<td valign=top width=50%>
						<fieldset>
							<form name="form1" method="get" action="rep_rma.php">
								Search : <input type="text" name="q" id="q"/> <input type="submit" value="Make Report"/><br>
							</form>	
								<?php
								if(isset($_GET['q']) && $_GET['q']){
								$conn = mysql_connect("localhost", "root", "");
								mysql_select_db("db_rma");
								$q = $_GET['q'];
								$sql = "select * from tb_all_rma where RMA_No like '%$q%'";
								$result = mysql_query($sql);
								if(mysql_num_rows($result) > 0){
									?>
									<table width="100%" border="0" class="datatable">
										<tr>
											<th width="50">RMA_No</th>
											<th width="50">Receiving Date</th>	
											<th width="40">PO_Number</th>
											<th width="73">Customer_pn</th>
											<th width="73">TSE_pn</th>
											<th width="73">Model</th>
											<th width="73">Machine_sn</th>
											<th width="73">Planar_sn</th>
											<th width="73">Weekcode</th>
											<th width="73">Qty</th>
											<th width="73">lot_id</th>	
											<th width="73">DMC_no</th>
											<th width="73">Reject_code</th>
											<th width="73">Reported_Fault</th>
											<th width="73">upgrade</th>	
											<th width="73">Ship_to_Address</th>
											<th width="73">Bill_to_Address</th>
											<th width="73">TEC_Reply</th>
											<th width="73">Proceed_Repair</th>
											<th width="73">RMA_req_no</th>
											<th width="73">visual_check</th>
											<th width="73">Configuration_check</th>
											<th width="73">offline</th>
											<th width="73">online</th>
											<th width="73">dip_switch_condition</th>
											<th width="73">Attach_Picture</th>
											<th width="73">Repair_Action</th>
											<th width="73">EC_Upgrade_Items</th>
											<th width="73">Visual_Checking</th>
											<th width="73">Functional_Check</th>
											<th width="73">Suspected_Cause</th>
											<th width="73">New_SN_Change_Machine</th>
											<th width="73">New_SN_Change_Planar</th>
											<th width="73">New_Part_Number</th>
											<th width="73">Packaging_Recycle</th>
											<th width="73">Packaging_New</th>	
										</tr>
									<?php
										while($row=mysql_fetch_array($result)){
									?>
										<tr>
											<td><?php echo ucwords($row['RMA_No']);?></td>
											<td><?php echo ucwords($row['RECEIVING_DATE']);?></td>	
											<td><?php echo $row['PO_Number'];?></td>
											<td><?php echo $row['Customer_pn'];?></td>
											<td><?php echo $row['TSE_pn'];?></td>
											<td><?php echo $row['Model'];?></td>
											<td><?php echo $row['Machine_sn'];?></td>
											<td><?php echo $row['Planar_sn'];?></td>
											<td><?php echo $row['Weekcode'];?></td>
											<td><?php echo $row['Qty'];?></td>
											<td><?php echo $row['lot_id'];?></td>
											<td><?php echo $row['DMC_no'];?></td>
											<td><?php echo $row['Reject_code'];?></td>
											<td><?php echo $row['Reported_Fault'];?></td>
											<td><?php echo $row['upgrade'];?></td>
											<td><?php echo $row['Ship_to_Address'];?></td>
											<td><?php echo $row['Bill_to_Address'];?></td>
											<td><?php echo $row['TEC_Reply'];?></td>
											<td><?php echo $row['Proceed_Repair'];?></td>
											<td><?php echo $row['RMA_req_no'];?></td>
											<td><?php echo $row['visual_check'];?></td>
											<td><?php echo $row['Configuration_check'];?></td>
											<td><?php echo $row['offline'];?></td>
											<td><?php echo $row['online'];?></td>
											<td><?php echo $row['dip_switch_condition'];?></td>
											<td><?php echo $row['Attach_Picture'];?></td>
											<td><?php echo $row['Repair_Action'];?></td>
											<td><?php echo $row['EC_Upgrade_Items'];?></td>
											<td><?php echo $row['Visual_Checking'];?></td>
											<td><?php echo $row['Functional_Check'];?></td>
											<td><?php echo $row['Suspected_Cause'];?></td>
											<td><?php echo $row['New_SN_Change_Machine'];?></td>
											<td><?php echo $row['New_Part_Number'];?></td>
											<td><?php echo $row['Packaging_Recycle'];?></td>
											<td><?php echo $row['Packaging_New'];?></td>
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
						</fieldset>	
					</td>
				</tr>
				</table>
	</div>	
    </div>
  </div>
</div>

<footer class="container-fluid">
  <p>@2025 TEC INDONESIA</p>
</footer>

</body>
</html>