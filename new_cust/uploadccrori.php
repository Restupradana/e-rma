<!DOCTYPE html>
<html lang="en">
<head>
  <title>E-RMA : UPLOAD DATA CUST. - RMA PCBA</title>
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
		<li><a href="uploadccr.php"><h3><b>>>FRU RMA PCBA CARD <img src="../img/ingenico.png" width="100" height="45"></b></h3></a></li>
		<li><a href="rma_common.php">COMMON RMA</a></li>
      </ul><br>
	  <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
		<li><a href="yom_rpt1.php">RMA INGENICO</a></li>
		<li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
		<li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>

    <div class="col-sm-9">
	<h4><small>UPLOAD DATA FROM CUSTOMER</small></h4>	
		<div class="wrapperDiv">
			<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
				<b>FRU RMA PCBA CARD </b><img src="../img/ingenico.png" width="85" height="35"> (Upload excel file) : 
				<input type="file" name="uploadFile" value="" />
				<input type="submit" name="submit" value="Upload" />
			</form>
			N.B. - 
			<ul>
				<li>1. <a href="pcba.xlsx">sample PCBA excel file</a></li>
				<li>2. After download, change the cell values and upload it again.</li>
				<li>3. Do not increase or decrease number of columns of the excel file. Otherwise, although it will display the data from the excel file but it can't store data into database.</li>
			</ul>
				
			<?php
			if(isset($_POST['submit'])) {
				if(isset($_FILES['uploadFile']['name']) && $_FILES['uploadFile']['name'] != "") {
					$allowedExtensions = array("xls","xlsx");
					$ext = pathinfo($_FILES['uploadFile']['name'], PATHINFO_EXTENSION);
					if(in_array($ext, $allowedExtensions)) {
						$file_size = $_FILES['uploadFile']['size'] / 1024;
						if($file_size < 300) {
							$file = "uploads/".$_FILES['uploadFile']['name'];
							$isUploaded = copy($_FILES['uploadFile']['tmp_name'], $file);
							if($isUploaded) {
								include("db.php");
								include("Classes/PHPExcel/IOFactory.php");
								try {
									//Load the excel(.xls/.xlsx) file
									$objPHPExcel = PHPExcel_IOFactory::load($file);
								} catch (Exception $e) {
									die('Error loading file "' . pathinfo($file, PATHINFO_BASENAME). '": ' . $e->getMessage());
								}
									
								//An excel file may contains many sheets, so you have to specify which one you need to read or work with.
								$sheet = $objPHPExcel->getSheet(0);
								//It returns the highest number of rows
								$total_rows = $sheet->getHighestRow();
								//It returns the highest number of columns
								$highest_column = $sheet->getHighestColumn();
								
								echo '<h4>Data from excel file</h4>';
								echo '<table cellpadding="2" cellspacing="1" border="1" class="responsive">';
								
								$query = "insert into `tb_pcba` (`box_nr`, `terminal_macadd`, `item_erp`,`item_supplier`, `item_supplier_sn`, `revision`, `job_number`, `date_in`, `problem_code`) VALUES ";
								//Loop through each row of the worksheet
								for($row =2; $row <= $total_rows; $row++) {
									//Read a single row of data and store it as a array.
									//This line of code selects range of the cells like A1:D1
									$single_row = $sheet->rangeToArray('A' . $row . ':' . $highest_column . $row, NULL, TRUE, FALSE);
									echo "<tr>";
									//Creating a dynamic query based on the rows from the excel file
									$query .= "(";
									//Print each cell of the current row
									foreach($single_row[0] as $key=>$value) {
										echo "<td>".$value."</td>";
										$query .= "'".mysqli_real_escape_string($con, $value)."',";
									}
									$query = substr($query, 0, -1);
									$query .= "),";
									echo "</tr>";
								}
								$query = substr($query, 0, -1);
								echo '</table>';
								
								// At last we will execute the dynamically created query an save it into the database
								mysqli_query($con, $query);
								if(mysqli_affected_rows($con) > 0) {
									echo '<span class="msg">Database table updated!</span>';
								} else {
									echo '<span class="msg">Can\'t update database table! try again.</span>';
								}
								// Finally we will remove the file from the uploads folder (optional) 
								unlink($file);
							} else {
								echo '<span class="msg">File not uploaded!</span>';
							}
						} else {
							echo '<span class="msg">Maximum file size should not cross 50 KB on size!</span>';	
						}
					} else {
						echo '<span class="msg">This type of file not allowed!</span>';
					}
				} else {
					echo '<span class="msg">Select an excel file first!</span>';
				}
			}
			?>
	</div>
</body>