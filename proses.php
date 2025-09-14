<?php
include "excel_reader2.php";
$username = "root";
$password = "123qwe";
$database = "db_rma";
 
mysql_connect("localhost", $username, $password);
mysql_select_db($database);
 
// membaca file excel yang diupload
$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);

// membaca jumlah baris dari data excel
$baris = $data->rowcount($sheet_index=0);

// nilai awal counter untuk jumlah data yang sukses dan yang gagal diimport
$sukses = 0;
$gagal = 0;
 
for ($i=2; $i<=$hasildata; $i++)
{
  $RMA_NO = $data->val($i,2); 
  $RECEIVING_DATE = $data->val($i,3);
  $PN_CUSTOMER = $data->val($i,4);
  $PN_TSE = $data->val($i,5);
  $MODEL = $data->val($i,6);
 
$query = "INSERT INTO tb_customer  VALUES (null,'$RMA_NO','$RECEIVING_DATE','$PN_CUSTOMER', '$PN_TSE', '$MODEL')";
$hasil = mysql_query($query);
 
if ($hasildata) $sukses++;
else $gagal++;
 
echo "< pre>";
print_r($query);
echo "< /pre>";
 
}
echo "<h3>Proses import data selesai.</h3>";
echo "<p>Jumlah data yang sukses diimport : ".$sukses."<br>";
echo "Jumlah data yang gagal diimport : ".$gagal."</p>";
?>