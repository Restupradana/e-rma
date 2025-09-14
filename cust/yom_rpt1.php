<!DOCTYPE html>
<html lang="en">
<head>
  <title>E-RMA : REPORT - RMA INGENICO</title>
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
      <h3><center>TIE RMA<br>MONITORING STATUS</center></h3>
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
		<li><a href="yom_rpt1.php"><h3><b>>>RMA<img src="../img/ingenico.png" width="100" height="45"></b><h3></a></li>
		<li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
		<li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>

    <div class="col-sm-9">
	<h4><small>DOWNLOAD REPORT</small></h4>		
      <h2><b>RMA</b><img src="../img/ingenico.png" width="130" height="60"></h2>
      <hr>
			<table width=100%>
				<tr>
					<td valign=top width=50%>
						<fieldset>
							<form name="form1" method="get" action="rep_yomani.php">
								Search : <input type="text" name="q" id="q"/> <input type="submit" value="Make Report"/>
								<br>
							</form>
							<!-- menampilkan hasil pencarian -->
							<?php
							if(isset($_GET['q']) && $_GET['q']){
								$conn = mysql_connect("localhost", "root", "");
								mysql_select_db("db_rma");
								$q = $_GET['q'];
								$sql = "select * from tb_cust where SN like '%$q%' or MAC_address like '%$q%' or RMA_nr like '%$q%'";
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
											<th width="73">Weekcode</th>
											<th width="73">Communication_of_the_RMA_report_to_WL</th>
											<th width="73">Warranty</th>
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
											<td><?php echo $row['weekcode'];?></td>
											<td><?php echo $row['Communication_of_the_RMA_report_to_WL'];?></td>
											<td><?php echo $row['warranty'];?></td>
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
						</fieldset>	
					</td>
				</tr>
				</table>
	</div>	
    </div>
  </div>
</div>

<footer class="container-fluid">
  <p>TEC INDONESIA</p>
</footer>

</body>
</html>