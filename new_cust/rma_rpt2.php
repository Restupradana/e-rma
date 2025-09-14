<!DOCTYPE html>
<html lang="en">
<head>
  <title>E-RMA : REPORT - FRU RMA PCBA CARD INGENICO</title>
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
		<li><a href="rma_rpt2.php"><h3><b>>>FRU RMA PCBA CARD <img src="../img/ingenico.png" width="100" height="45"></b></a></h3></li>
		<li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>

    <div class="col-sm-9">
	<h4><small>DOWNLOAD REPORT</small></h4>		
      <h2>FRU RMA PCBA CARD <img src="../img/ingenico.png" width="130" height="60"></h2>
      <hr>
			<table width=100%>
				<tr>
					<td valign=top width=50%>
						<fieldset>
							<form name="form1" method="get" action="rep_rma_pcbain.php">
								Search : <input type="text" name="q" id="q"/> <input type="submit" value="Make Report"/><br>
							</form>	
								<?php
								if(isset($_GET['q']) && $_GET['q']){
								include "koneksi.php";
								
								$q = $_GET['q'];
								$sql = "select * from tb_all_rma where job_number like '%$q%'";
								$result = mysql_query($sql);
								if(mysql_num_rows($result) > 0){
									?>
									<table width="100%" border="0" class="datatable">
										<tr>
											<th width="50">BOX NR </th>
											<th width="50">TERMINAL MAC ADRESS</th>	
											<th width="40">ITEM ERP INGENICO</th>
											<th width="73">ITEM SUPPLIER</th>
											<th width="73">ITEM SUPPLIER  SERIAL Number</th>
											<th width="73">REVISION</th>
											<th width="73">JOB / RMA NUMBER</th>
											<th width="73">DATE IN</th>
											<th width="73">PROBLEM CODE</th>
											<th width="73">ANALYSE RESULT</th>
										</tr>
									<?php
										while($row=mysql_fetch_array($result)){
									?>
										<tr>
											<td><?php echo ucwords($row['box_nr']);?></td>
											<td><?php echo ucwords($row['terminal_macadd']);?></td>	
											<td><?php echo $row['item_erp'];?></td>
											<td><?php echo $row['item_supplier'];?></td>
											<td><?php echo $row['item_supplier_sn'];?></td>
											<td><?php echo $row['revision'];?></td>
											<td><?php echo $row['job_number'];?></td>
											<td><?php echo $row['date_in'];?></td>
											<td><?php echo $row['problem_code'];?></td>
											<td><?php echo $row['analis_result'];?></td>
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