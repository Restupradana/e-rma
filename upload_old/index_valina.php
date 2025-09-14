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
                
                if (!empty($id2) || !empty($description)) {
                    $query = "insert into tb_yomani(id2,hw_config,Implementation_date,description,Implementation_status,terminal_sn,model_N,eti_sbsi) values('".$id2."','".$hw_config."','".$Implementation_date."','".$description."','".$Implementation_status."','".$terminal_sn."','".$model_N."','".$eti_sbsi."')";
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
	width: 550px;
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
</style>
</head>

<body>
    <h2>Import Excel File into MySQL Database using PHP</h2>
    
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
    $sqlSelect = "SELECT * FROM tb_data";
    $result = mysqli_query($conn, $sqlSelect);

if (mysqli_num_rows($result) > 0)
{
?>
        
    <table class='tutorial-table'>
        <thead>
            <tr>
                <th>ID</th>
                <th><b>Implementation Date</b></th>
				<th><b>Description</b></th>
				<th><b>Terminal S/N</b></th>
				<th><b>Model N°</b></th>
				<th><b>ETI / SBSI</b></th>

            </tr>
        </thead>
<?php
    while ($row = mysqli_fetch_array($result)) {
?>                  
        <tbody>
        <tr>
			 <td><?php echo $row['id2']; ?></td>
            <td><?php echo $row['Implementation_date']; ?></td>
			<td><?php echo $row['description']; ?></td>
			<td><?php echo $row['terminal_sn']; ?></td>
			<td><?php echo $row['model_N']; ?></td>
			<td><?php echo $row['eti_sbsi']; ?></td>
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