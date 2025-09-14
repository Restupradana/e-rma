<!DOCTYPE html>
<html>
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<head>
<title>DASHBOARD MANPOWER</title>
<script src="js/jquery-1.9.1.min.js" type="text/javascript"></script>
<script src="js/highcharts.js" type="text/javascript"></script>
<script src="js/exporting.js" type="text/javascript"></script>
<script type="text/javascript">
	var chart1; // globally available
$(document).ready(function() {
      chart1 = new Highcharts.Chart({
         chart: {
            renderTo: 'container',
            type: 'column'
         },   
         title: {
            text: 'RMA STATUS'
         },
         xAxis: {
            categories: ['STATUS']
         },
         yAxis: {
            title: {
               text: 'QTY RMA'
            }
         },
              series:             
				[
					<?php      
					//include 'koneksi.php';
					// file koneksi php
					$dbHost = "localhost";
					$dbUser = "root";  
					$dbPass = "123qwe";
					$dbDatabase = "db_rma";

					$db = mysql_connect("$dbHost", "$dbUser", "$dbPass") or die ("I cannot connect to the database because: " . mysql_error());
					mysql_select_db("$dbDatabase", $db) or die ("I cannot select the database '$dbname' because: " . mysql_error());
					
					if(isset($_GET['Reception_date']) && $_GET['Reception_date1']){
					$Reception_date = $_GET['Reception_date'];
					$Reception_date1 = $_GET['Reception_date1'];
					//file total process running mfg2
					$sql_jumlah   = "SELECT count(*) AS total FROM tb_cust where Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah = $data['total']; 
						  } 
					  
					$sql_jumlah   = "SELECT count(*) AS total1 FROM tb_cust where status like 'Repair Terminal' and Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah1 = $data['total1']; 
						  } 	  
					
					$sql_jumlah   = "SELECT count(*) AS total2 FROM tb_cust where status like 'Functional Test' and Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah2 = $data['total2']; 
						  }
						  
					$sql_jumlah   = "SELECT count(*) AS total3 FROM tb_cust where status like 'Keyloading' and Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah3 = $data['total3']; 
						  }	  
						  
					$sql_jumlah   = "SELECT count(*) AS total4 FROM tb_cust where status like 'Pending Shipment' and Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah4 = $data['total4']; 
						  } 
					
					$sql_jumlah   = "SELECT count(*) AS total5 FROM tb_cust where status like 'Complete' and Reception_date like '%$Reception_date%' and Reception_date like '%$Reception_date1'";        
					$query_jumlah = mysql_query( $sql_jumlah ) or die(mysql_error());
						while( $data = mysql_fetch_array( $query_jumlah ) ){
						   $jumlah5 = $data['total5']; 
						  } 	
					}	  
						  ?>
							{
								name: 'TOTAL RMA',
								data: [<?php echo "$jumlah"; ?>]
							},
							{
								name: 'Repair Terminal',
								data: [<?php echo "$jumlah1"; ?>]
							},
							{
								name: 'Functional Test',
								data: [<?php echo "$jumlah2"; ?>]
							},
							{
								name: 'Keyloading',
								data: [<?php echo "$jumlah3"; ?>]
							},
							{
								name: 'Pending Shipment',
								data: [<?php echo "$jumlah4"; ?>]
							},
							{
								name: 'Complete',
								data: [<?php echo "$jumlah5"; ?>]
							},
				]
});
});	
</script>
</head>
<body>
		<form method="GET">
			<label>MONTH</label>  
			<select  name="Reception_date" id="Reception_date">
								<option>&nbsp;</option>
								<option>JAN</option>
								<option>FEB</option>
								<option>MAR</option>
								<option>APR</option>
								<option>MAY</option>
								<option>JUN</option>
								<option>JUL</option>
								<option>AUG</option>
								<option>SEP</option>
								<option>OCT</option>
								<option>NOV</option>
								<option>DEC</option>
							</select >
			<label>YEAR</label>
			<select  name="Reception_date1" id="Reception_date1">
								<option>&nbsp;</option>
								<option>2010</option>
								<option>2011</option>
								<option>2012</option>
								<option>2013</option>
								<option>2014</option>
								<option>2015</option>
								<option>2016</option>
								<option>2017</option>
								<option>2018</option>
								<option>2019</option>
								<option>2020</option>
								<option>2021</option>
							</select >
			<input type="submit" value="FILTER">
		</form>
<!-- fungsi yang di tampilkan dibrowser  -->
<div id="container" style="max-width: 1024px; height: 500px; margin: 0 auto"></div>
<br>
</body>
</html>
