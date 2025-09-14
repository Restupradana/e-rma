<?php

include "koneksi.php";
include "excel_reader2.php";
 

$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
$baris = $data->rowcount($sheet_index=0);

$sukses = 0;
$gagal = 0;

for ($i=2; $i<=$baris; $i++) //akan membaca data excel mulai dari baris dua. karena baris satu di excel untuk judul field
{
	$RMA_No = $data->val($i, 2); 
	$PO_Number = $data->val($i, 3); 
	$Customer_pn = $data->val($i, 4); 
	$TSE_pn = $data->val($i, 5);
	$Model = $data->val($i, 6);
	$Machine_sn = $data->val($i, 7);
	$Planar_sn = $data->val($i, 8);
	$Weekcode = $data->val($i, 9);
	$Qty = $data->val($i, 10);
	$lot_id = $data->val($i, 11);
	$DMC_no = $data->val($i, 12);
	$Reject_code = $data->val($i, 13);
	$Reported_Fault = $data->val($i, 14);
	$upgrade = $data->val($i, 15);
	$Ship_to_Address = $data->val($i, 16);
	$Bill_to_Address = $data->val($i, 17);
	$TEC_Reply = $data->val($i, 18);
	$Proceed_Repair = $data->val($i, 19);	
	
	if(!empty($RMA_No)){ //cek salah satu inputan
	$query=mysql_query("INSERT INTO tb_all_rma (RMA_No,PO_Number,Customer_pn,TSE_pn,Model,Machine_sn,Planar_sn,Weekcode,Qty,lot_id,DMC_no,Reject_code,Reported_Fault,upgrade,Ship_to_Address,Bill_to_Address,TEC_Reply,Proceed_Repair) VALUES ('$RMA_No','$PO_Number','$Customer_pn','$TSE_pn','$Model','$Machine_sn','$Planar_sn','$Weekcode','$Qty','$lot_id','$DMC_no','$Reject_code','$Reported_Fault','$upgrade','$Ship_to_Address','$Bill_to_Address','$TEC_Reply','$Proceed_Repair')") or die(mysql_error());
	
	if ($query) $sukses++;
	else $gagal++;
  
  }
}
echo "<h3>Proses import data selesai. <a href='?pg=index.php'>Refresh</a></h3>";
echo "<p>Jumlah data yang sukses diimport : ".$sukses."<br>";
echo "Jumlah data yang gagal diimport : ".$gagal."</p>";
?>
 