<?php  
  
include "Db_config.php";

$data = new Connection();
$conn = new mysqli($data->dbHost, $data->dbUsername, $data->dbPassword);  
mysqli_select_db($conn, $data->dbName);  

$RMA_No=$_GET['RMA_No'];

$setSql = "SELECT * FROM ".$data->userTbl." where RMA_No ='$RMA_No'";  
$setRec = mysqli_query($conn, $setSql); 

$columnHeader = '';  
$columnHeader = "Id" . "\t" . "RMA_No" . "\t" . "PO_Number" . "\t" . "Customer_pn" . "\t" . "TSE_pn". "\t" . "Model". "\t" . "Machine_sn". "\t" . "Planar_sn". "\t" . "Weekcode". "\t" . "Qty". "\t" . "lot_id". "\t" . "DMC_no". "\t" . "Reject_code". "\t" . "Reported_Fault". "\t" . "ipl". "\t" . "baud_rate". "\t" . "sensor". "\t" . "hours". "\t" . "upgrade". "\t" . "Ship_to_Address". "\t" . "Bill_to_Address". "\t" . "TEC_Reply". "\t" . "Proceed_Repair". "\t" . "RMA_req_no". "\t" . "visual_check". "\t" . "Configuration_check". "\t" . "offline". "\t" . "online". "\t" . "dip_switch_condition". "\t" . "Attach_Picture". "\t" . "Repair_Action". "\t" . "EC_Upgrade_Items". "\t " . "Visual_Checking". "\t " . "Functional_Check". "\t " ."Suspected_Cause". "\t " ."New_SN_Change_Machine". "\t " ."New_SN_Change_Planar". "\t " ."New_Part_Number". "\t " ."Packaging_Recycle". "\t " ."Packaging_New";  
  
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