<!DOCTYPE html>  
 <html>  
      <head>  
           <title>RMA DASHBOARD</title>  
           <script type="text/javascript" src="loader.js"></script>  
           <script type="text/javascript">  
           google.charts.load('current', {'packages':['corechart']});  
           google.charts.setOnLoadCallback(drawChart);  
           function drawChart()  
           {  
                var data = google.visualization.arrayToDataTable([  
                          ['Browsername', 'total'],  
                         <?php
					    include "connection.php";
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
                     ]);  
                var options = {  
                      title: 'COMMON RMA STATUS (IN-LINE)',  
                      //is3D:true,  
                      pieHole: 0.4  
                     };  
                var chart = new google.visualization.PieChart(document.getElementById('piechart'));  
                chart.draw(data, options);  
           }  
           </script>  
      </head>  
      <body>  
           <div>   
                <div id="piechart" style="width: 600px; height: 320px;"></div>  
           </div>  
      </body>  
 </html> 