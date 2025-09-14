<?php
error_reporting(E_ALL & ~E_DEPRECATED);
include "koneksi.php";
include "excel_reader2.php";

// mengambil data dengan kode terbaru/terbesar
define('HOST','localhost');
define('USER','root');
define('PASS','');
define('DB1', 'db_rma');
 
// Buat Koneksinya
$db1 = new mysqli(HOST, USER, PASS, DB1);
$query = mysqli_query($db1, "SELECT max(id) as kodeTerbesar FROM tb_pcbain");
$data = mysqli_fetch_array($query);
$id_data = $data['kodeTerbesar'];

 
//$model = $_POST['model'];
$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
$baris = $data->rowcount($sheet_index=0);

$success = 0;
$error = 0;

for ($i=2; $i<=$baris; $i++) //akan membaca data excel mulai dari baris dua. karena baris satu di excel untuk judul field
{	
	$id_data++;
	$Generic_article_nr = $data->val($i, 2); 
	$SN = $data->val($i, 3); 
	$MAC_address = $data->val($i, 4); 
	$RMA_counter = $data->val($i, 5);
	$Blue_sticker = $data->val($i, 6);
	$Fault_nr = $data->val($i, 7);
	$Fault_code = $data->val($i, 8);
	$Factory_test_results = $data->val($i, 9);
	$Tamper_msg = $data->val($i, 10);
	$Creation_date = $data->val($i, 11);
	$Name_of_operator = $data->val($i, 12);
	$Comments_personalisation = $data->val($i, 13);
	$GO_AWL = $data->val($i, 14);
	$Comment_AWL = $data->val($i, 15);
	$RMA_nr = $data->val($i, 16);
	$Manufacturer_part_number = $data->val($i, 17);
	$Factory_test_to_results = $data->val($i, 18);
	$PCBA_test_results = $data->val($i, 19);
	$Other_tests = $data->val($i, 20);
	$Repair_actions_done = $data->val($i, 21);
	$Hacking_inspected = $data->val($i, 22);
	$Reception_date = $data->val($i, 23);
	$Communication_of_the_RMA_report_to_WL = $data->val($i, 24);
	$Comments_manufacturer = $data->val($i, 25);
	
	$query=mysql_query("INSERT INTO tb_pcbain 
	(id,Generic_article_nr,SN,MAC_address,RMA_counter,Blue_sticker,Fault_nr,Fault_code,Factory_test_results,Tamper_msg,Creation_date,
	Name_of_operator,Comments_personalisation,GO_AWL,Comment_AWL,RMA_nr,Manufacturer_part_number,Factory_test_to_results,PCBA_test_results,
	Other_tests,Repair_actions_done,Hacking_inspected,Reception_date,Communication_of_the_RMA_report_to_WL,Comments_manufacturer) 
	VALUES 
	('$id_data','$Generic_article_nr','$SN','$MAC_address','$RMA_counter','$Blue_sticker','$Fault_nr','$Fault_code','$Factory_test_results',
	'$Tamper_msg','$Creation_date','$Name_of_operator','$Comments_personalisation','$GO_AWL','$Comment_AWL','$RMA_nr','$Manufacturer_part_number',
	'$Factory_test_to_results','$PCBA_test_results','$Other_tests','$Repair_actions_done','$Hacking_inspected','$Reception_date',
	'$Communication_of_the_RMA_report_to_WL','$Comments_manufacturer')") 
	or die(mysql_error());
	
	if ($query) $success++;
	else $error++;
	echo "<h3><a href='?pg=uploadccr.php'>Refresh</a></h3>";
}
//$input    ="INSERT INTO tb_cust (model)
//            VALUES ('$model')";
//    $query_input =mysql_query($input);
echo "<h3>Proses import data selesai. <a href='?pg=uploadccr.php'>Refresh</a></h3>";
echo "<p>Jumlah data yang sukses diimport : ".$success."<br>";
echo "upload data : ".$error."</p>";
?>
 