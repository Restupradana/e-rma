
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>piecart</title>
	<!-- Bagian css -->
	<link rel="stylesheet" href="cartpie/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="cartpie/assets/css/ilmudetil.css">
	<script src="cartpie/assets/js/highcharts.js"></script>
	<script src="cartpie/assets/js/jquery-1.10.1.min.js"></script>
	
	<script>
		var chart; 
		$(document).ready(function() {
			  chart = new Highcharts.Chart(
			  {
				  
				 chart: {
					renderTo: 'mygraph',
					plotBackgroundColor: null,
					plotBorderWidth: null,
					plotShadow: false
				 },   
				 title: {
					text: 'All RMA COMMON STATUS'
				 },
				 tooltip: {
					formatter: function() {
						return '<b>'+
						this.point.name +'</b>: '+ Highcharts.numberFormat(this.percentage, 2) +' % ';
					}
				 },
				 
				
				 plotOptions: {
					pie: {
						allowPointSelect: true,
						cursor: 'pointer',
						dataLabels: {
							enabled: true,
							color: '#000000',
							connectorColor: 'green',
							formatter: function() 
							{
								return '<b>' + this.point.name + '</b>: ' + Highcharts.numberFormat(this.percentage, 2) +' % ';
							}
						}
					}
				 },
       
					series: [{
					type: 'pie',
					name: 'InLine Status',
					data: [
					<?php
					    include "cartpie/connection.php";
						$query = mysqli_query($con,"SELECT DISTINCT defect_cat FROM tb_all_rma");
					 
						while ($row = mysqli_fetch_array($query)) {
							$defect_cat = $row['defect_cat'];
						 
							$data = mysqli_fetch_array(mysqli_query($con,"SELECT defect_cat, COUNT(*) as total from tb_all_rma where defect_cat like '$defect_cat'"));
							$jumlah = $data['total'];
							
							?>
							[ 
								'<?php echo $defect_cat ?>', <?php echo $jumlah; ?>
							],
							<?php
						}
						?>
			 
					]
				}]
			  });
		});	
	</script>
	
        
</head>
<body>
<!--- Bagian Judul-->
<div id ="mygraph"></div>
<script src="cartpie/assets/js/highcharts.js"></script>
<script src="cartpie/assets/js/jquery-1.10.1.min.js"></script>
</body>
</html>
