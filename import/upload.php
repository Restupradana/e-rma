<?php

include "koneksi.php";
include "excel_reader2.php";
 

$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
$baris = $data->rowcount($sheet_index=0);

$sukses = 0;
$gagal = 0;

for ($i=2; $i<=$baris; $i++) //akan membaca data excel mulai dari baris dua. karena baris satu di excel untuk judul field
{
	$RMA_NO = $data->val($i, 2); //baca data di kolom ke dua yaitu untuk nama
	$RECEIVING_DATE = $data->val($i, 3); //baca data di kolom ke dua yaitu untuk npm
	$PN_CUSTOMER = $data->val($i, 4); //baca data di kolom ke dua yaitu untuk kelas
	$PN_TSE = $data->val($i, 5);
	$Model = $data->val($i, 6);
	$SN_Machine = $data->val($i, 7);
	$SN_Planar = $data->val($i, 8);
	$Weekcode = $data->val($i, 9);
	$Lot_ID = $data->val($i, 10);
	$RMA_req_no = $data->val($i, 11);
	$DMC_no = $data->val($i, 12);
	$Reported_fault = $data->val($i, 13);
	$visual_check = $data->val($i, 14);
	$Configuration_check = $data->val($i, 15);
	$offline = $data->val($i, 16);
	$online = $data->val($i, 17);
	$dip_switch_condition = $data->val($i, 18);
	$Attach_Picture = $data->val($i, 19);
	$Repair_Action = $data->val($i, 20);
	$EC_Upgrade_Items = $data->val($i, 21);
	$Visual_Checking = $data->val($i, 22);
	$Functional_Check = $data->val($i, 23);
	$Suspected_Cause = $data->val($i, 24);
	$New_SN_Change_Machine = $data->val($i, 25);
	$New_SN_Change_Planar = $data->val($i, 26);
	$New_Part_Number = $data->val($i, 27);
	$Packaging_Recycle = $data->val($i, 28);
	$Packaging_New = $data->val($i, 29);	
	
	if(!empty($RMA_NO)){ //cek salah satu inputan
	$query=mysql_query("INSERT INTO tb_customer (RMA_NO,RECEIVING_DATE,PN_CUSTOMER,PN_TSE,Model,SN_Machine,SN_Planar,Weekcode,Lot_ID,RMA_req_no,DMC_no,Reported_fault,visual_check,Configuration_check,offline,online,dip_switch_condition,Attach_Picture,Repair_Action,EC_Upgrade_Items,Visual_Checking,Functional_Check,Suspected_Cause,New_SN_Change_Machine,New_SN_Change_Planar,New_Part_Number,Packaging_Recycle,Packaging_New) VALUES ('$RMA_NO','$RECEIVING_DATE','$PN_CUSTOMER','$PN_TSE','$Model','$SN_Machine','$SN_Planar','$Weekcode','$Lot_ID','$RMA_req_no','$DMC_no','$Reported_fault','$visual_check','$Configuration_check','$offline','$online','$dip_switch_condition','$Attach_Picture','$Repair_Action','$EC_Upgrade_Items','$Visual_Checking','$Functional_Check','$Suspected_Cause','$New_SN_Change_Machine','$New_SN_Change_Planar','$New_Part_Number','$Packaging_Recycle','$Packaging_New')") or die(mysql_error());
	
	if ($query) $sukses++;
	else $gagal++;
  
  }
}
echo "<h3>Proses import data selesai. <a href='?pg=index.php'>Refresh</a></h3>";
echo "<p>Jumlah data yang sukses diimport : ".$sukses."<br>";
echo "Jumlah data yang gagal diimport : ".$gagal."</p>";
?>
 