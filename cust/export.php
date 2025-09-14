<?php  
  
include "Db_config.php";

$data = new Connection();
$conn = new mysqli($data->dbHost, $data->dbUsername, $data->dbPassword);  
mysqli_select_db($conn, $data->dbName);  

$id=$_GET['id'];
$Generic_article_nr=$_GET['Generic_article_nr'];
$SN=$_GET['SN'];
$MAC_address=$_GET['MAC_address'];
$RMA_nr=$_GET['RMA_nr'];

$setSql = "SELECT * FROM ".$data->userTbl." where RMA_nr='$RMA_nr'";  
$setRec = mysqli_query($conn, $setSql); 

$columnHeader = '';  
$columnHeader = "Id" . "\t" . "Generic_article_nr" . "\t" . "SN" . "\t" . "MAC_address" . "\t" . "RMA_counter". "\t" . "Blue_sticker". "\t" . "Fault_nr". "\t" . "Fault_code". "\t" . "Factory_test_results". "\t" . "Tamper_msg". "\t" . "Creation_date". "\t" . "Name_of_operator". "\t" . "Comments_personalisation". "\t" . "GO_AWL". "\t" . "Comment_AWL". "\t" . "RMA_nr". "\t" . "Manufacturer_part_number". "\t" . "Factory_test_2_results". "\t" . "PCBA_test_results". "\t" . "Other_tests". "\t" . "Repair_actions_done". "\t" . "Hacking_inspected". "\t" . "Reception_date". "\t" . "Communication_of_the_RMA_report_to_WL". "\t" . "Comments_manufacturer";  
  
$setData = '';  
  
while ($rec = mysqli_fetch_row($setRec)) {  
    $rowData = '';  
    foreach ($rec as $value) {  
        $value = '"' . $value . '"' . "\t";  
        $rowData .= $value;  
    }  
    $setData .= trim($rowData) . "\n";  
}  
  
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Export_To_Excel.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
  
echo ucwords($columnHeader) . "\n" . $setData . "\n";  
  
?>