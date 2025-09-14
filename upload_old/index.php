<?php
$conn = mysqli_connect("localhost","root","","db_tbup");
require_once('vendor/php-excel-reader/excel_reader2.php');
require_once('vendor/SpreadsheetReader.php');

if (isset($_POST["import"]))
{
    
    
  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
  
  if(in_array($_FILES["file"]["type"],$allowedFileType)){

        $targetPath = 'uploads/'.$_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
        
        $Reader = new SpreadsheetReader($targetPath);
        
        $sheetCount = count($Reader->sheets());
        for($i=0;$i<$sheetCount;$i++)
        {
            
            $Reader->ChangeSheet($i);
            
            foreach ($Reader as $Row)
            {
          
                $id2 = "";
                if(isset($Row[0])) {
                    $id2 = mysqli_real_escape_string($conn,$Row[0]);
                }
                
				$hw_config = "";
                if(isset($Row[1])) {
                    $hw_config = mysqli_real_escape_string($conn,$Row[1]);
                }
				
				$Implementation_date = "";
                if(isset($Row[2])) {
                    $Implementation_date = mysqli_real_escape_string($conn,$Row[2]);
                }
				
				$description = "";
                if(isset($Row[3])) {
                    $description = mysqli_real_escape_string($conn,$Row[3]);
                }
				
				$Implementation_status = "";
                if(isset($Row[4])) {
                    $Implementation_status = mysqli_real_escape_string($conn,$Row[4]);
                }
				
				$terminal_sn = "";
                if(isset($Row[5])) {
                    $terminal_sn = mysqli_real_escape_string($conn,$Row[5]);
                }
				
				$model_N = "";
                if(isset($Row[6])) {
                    $model_N = mysqli_real_escape_string($conn,$Row[6]);
                }
				
				$eti_sbsi = "";
                if(isset($Row[7])) {
                    $eti_sbsi = mysqli_real_escape_string($conn,$Row[7]);
                }
				$link = "";
                if(isset($Row[8])) {
                    $link = mysqli_real_escape_string($conn,$Row[8]);
                }
				$new_PN = "";
                if(isset($Row[9])) {
                    $new_PN = mysqli_real_escape_string($conn,$Row[9]);
                }
				$new_part_desc = "";
                if(isset($Row[10])) {
                    $new_part_desc = mysqli_real_escape_string($conn,$Row[10]);
                }
				$manufacturer = "";
                if(isset($Row[11])) {
                    $manufacturer = mysqli_real_escape_string($conn,$Row[11]);
                }
				$location = "";
                if(isset($Row[12])) {
                    $location = mysqli_real_escape_string($conn,$Row[12]);
                }
				$standard_time = "";
                if(isset($Row[13])) {
                    $standard_time = mysqli_real_escape_string($conn,$Row[13]);
                }
				$price = "";
                if(isset($Row[14])) {
                    $price = mysqli_real_escape_string($conn,$Row[14]);
                }
				$id3 = "";
                if(isset($Row[15])) {
                    $id3 = mysqli_real_escape_string($conn,$Row[15]);
                }
				
                
                if (!empty($id2) || !empty($description)) {
                    $query = "insert into tb_yomani(id2,hw_config,Implementation_date,description,Implementation_status,terminal_sn,model_N,eti_sbsi,link,new_PN,new_part_desc,manufacturer,location,standard_time,price,id3) values('".$id2."','".$hw_config."','".$Implementation_date."','".$description."','".$Implementation_status."','".$terminal_sn."','".$model_N."','".$eti_sbsi."','".$link."','".$new_PN."','".$new_part_desc."','".$manufacturer."','".$location."','".$standard_time."','".$price."','".$id3."')";
                    $result = mysqli_query($conn, $query);
                
                    if (! empty($result)) {
                        $type = "success";
                        $message = "Excel Data Imported into the Database";
                    } else {
                        $type = "error";
                        $message = "Problem in Importing Excel Data";
                    }
                }
             }
        
         }
  }
  else
  { 
        $type = "error";
        $message = "Invalid File Type. Upload Excel File.";
  }
}
?>

<!DOCTYPE html>
<html>    
<head>
<style>    
body {
	font-family: Arial;
	width: 98%;
}

.outer-container {
	background: #F0F0F0;
	border: #e0dfdf 1px solid;
	padding: 40px 20px;
	border-radius: 2px;
}

.btn-submit {
	background: #333;
	border: #1d1d1d 1px solid;
    border-radius: 2px;
	color: #f0f0f0;
	cursor: pointer;
    padding: 5px 20px;
    font-size:0.9em;
}

.tutorial-table {
    margin-top: 40px;
    font-size: 0.8em;
	border-collapse: collapse;
	width: 100%;
}

.tutorial-table th {
    background: #f0f0f0;
    border-bottom: 1px solid #dddddd;
	padding: 8px;
	text-align: left;
}

.tutorial-table td {
    background: #FFF;
	border-bottom: 1px solid #dddddd;
	padding: 8px;
	text-align: left;
}

#response {
    padding: 10px;
    margin-top: 10px;
    border-radius: 2px;
    display:none;
}

.success {
    background: #c7efd9;
    border: #bbe2cd 1px solid;
}

.error {
    background: #fbcfcf;
    border: #f3c6c7 1px solid;
}

div#response.display-block {
    display: block;
}
.button {
		  display: inline-block;
		  border-radius: 4px;
		  background-color: yellow;
		  border: none;
		  color: black;
		  text-align: center;
		  font-size: 18px;
		  padding: 10px;
		  width: 200px;
		  transition: all 0.5s;
		  cursor: pointer;
		  margin: 5px;
		}
</style>
</head>

<body bgcolor='#66ffd9'>
    <h2>Import TB-Up Configuration (YOMANI II & III)</h2>
	<a href='../tbyom.php'><button class="button" style="vertical-align:middle"><span>HOME</span></button></a>
	<a href='index.php'><button class="button" style="vertical-align:middle"><span>YOMANI II & III</span></button></a>
	<a href='yomani_mu.php'><button class="button" style="vertical-align:middle"><span>YOMANI MU</span></button></a>
	<a href='#'><button class="button" style="vertical-align:middle"><span>YOMOVA</span></button></a>
	<a href='#'><button class="button" style="vertical-align:middle"><span>YONEO</span></button></a>
	<a href='tbup.php'><button class="button" style="vertical-align:middle"><span>VALINA</span></button></a>
	<br> <br>
    <div class="outer-container">
        <form action="" method="post"
            name="frmExcelImport" id="frmExcelImport" enctype="multipart/form-data">
            <div>
                <label>Choose Excel
                    File</label> <input type="file" name="file"
                    id="file" accept=".xls,.xlsx">
                <button type="submit" id="submit" name="import"
                    class="btn-submit">Import</button>
        
            </div>
        
        </form>
        
    </div>
    <div id="response" class="<?php if(!empty($type)) { echo $type . " display-block"; } ?>"><?php if(!empty($message)) { echo $message; } ?></div>
    
         
<?php
    $sqlSelect = "SELECT * FROM tb_yomani";
    $result = mysqli_query($conn, $sqlSelect);

if (mysqli_num_rows($result) > 0)
{
?>
        
    <table class='tutorial-table' border=1>
        <thead>
            <tr>
                <th>ID</th>
				<th><b>TB Conf</b></th>
                <th><b>Implementation Date</b></th>
				<th><b>Description</b></th>
				<th><b>Terminal S/N</b></th>
				<th><b>Model N°</b></th>
				<th><b>ETI / SBSI</b></th>
				<th><b>New PN</b></th>
				<th><b>New Part Description</b></th>
				<th><b>Manufacturer</b></th> 
				<th><b>Location</b></th> 
				<th><b>Standard Time</b></th> 
				<th><b>Price</b></th> 
            </tr>
        </thead>
<?php
    while ($row = mysqli_fetch_array($result)) {
?>                  
        <tbody>
        <tr>
			<td><?php echo $row['id2']; ?></td>
			<td><?php echo $row['hw_config']; ?></td>
            <td><?php echo $row['Implementation_date']; ?></td>
			<td><?php echo $row['description']; ?></td>
			<td><?php echo $row['terminal_sn']; ?></td>
			<td><?php echo $row['model_N']; ?></td>
			<td><?php echo $row['eti_sbsi']; ?></td>
			<td><?php echo $row['new_PN']; ?></td>
			<td><?php echo $row['new_part_desc']; ?></td>
			<td><?php echo $row['manufacturer']; ?></td>
			<td><?php echo $row['location']; ?></td>
			<td><?php echo $row['standard_time']; ?></td>
			<td><?php echo $row['price']; ?></td>
			<td><a href="updatedata.php?id=<?php echo $row['id'] ?>"</a>Update</td>
        </tr>
<?php
    }
?>
        </tbody>
    </table>
<?php 
} 
?>

</body>
</html>