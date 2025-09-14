<?php 
function xlsBOF() {
echo pack("ssssss", 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);
return;
}

function xlsEOF() {
echo pack("ss", 0x0A, 0x00);
return;
}

function xlsWriteNumber($Row, $Col, $Value) {
echo pack("sssss", 0x203, 14, $Row, $Col, 0x0);
echo pack("d", $Value);
return;
}

function xlsWriteLabel($Row, $Col, $Value ) {
$L = strlen($Value);
echo pack("ssssss", 0x204, 8 + $L, $Row, $Col, 0x0, $L);
echo $Value;
return;
}

include "../koneksi.php";
$SN=$_GET['SN'];
$queabsdetail = "SELECT * FROM tb_cust where id='$id'";
$exequeabsdetail = mysql_query($queabsdetail);
while($res = mysql_fetch_array($exequeabsdetail)){

	$data['Generic_article_nr'][] = $res['Generic_article_nr'];
	$data['SN'][] = $res['SN'];
	$data['MAC_address'][] = $res['MAC_address'];
	$data['RMA_counter'][] = $res['RMA_counter'];
	$data['Blue_sticker'][] = $res['Blue_sticker'];
	$data['Fault_nr'][] = $res['Fault_nr'];
	$data['Fault_code'][] = $res['Fault_code'];
	$data['Factory_test_results'][] = $res['Factory_test_results'];	
	$data['Tamper_msg'][] = $res['Tamper_msg'];
	$data['Creation_date'][] = $res['Creation_date'];
	$data['Name_of_operator'][] = $res['Name_of_operator'];
	$data['Comments_personalisation'][] = $res['Comments_personalisation'];
	$data['GO_AWL'][] = $res['GO_AWL'];
	$data['Comment_AWL'][] = $res['Comment_AWL'];
	$data['RMA_nr'][] = $res['RMA_nr'];
	$data['Manufacturer_part_number'][] = $res['Manufacturer_part_number'];
	$data['Factory_test_2_results'][] = $res['Factory_test_2_results'];
	$data['PCBA_test_results'][] = $res['PCBA_test_results'];
	$data['Other_tests'][] = $res['Other_tests'];
	$data['Repair_actions_done'][] = $res['Repair_actions_done'];
	$data['Hacking_inspected'][] = $res['Hacking_inspected'];
	$data['Reception_date'][] = $res['Reception_date'];
	$data['Communication_of_the_RMA_report_to_WL'][] = $res['Communication_of_the_RMA_report_to_WL'];
	$data['Comments_manufacturer'][] = $res['Comments_manufacturer'];
} 

$jm = sizeof($data['id']);
header("Pragma: public" );
header("Expires: 0" );
header("Cache-Control: must-revalidate, post-check=0, pre-check=0" );
header("Content-Type: application/force-download" );
header("Content-Type: application/octet-stream" );
header("Content-Type: application/download" );;
header("Content-Disposition: attachment;filename=file_rma_rpt.xls " );
header("Content-Transfer-Encoding: binary " );
xlsBOF();
xlsWriteLabel(0,3,"Data RMA" );
xlsWriteLabel(2,0,"No" );
xlsWriteLabel(2,1,"Generic_article_nr" );
xlsWriteLabel(2,2,"SN" );
xlsWriteLabel(2,3,"MAC_address" );
xlsWriteLabel(2,4,"RMA_counter" );
xlsWriteLabel(2,5,"Blue_sticker" );
xlsWriteLabel(2,6,"Fault_nr" );	
xlsWriteLabel(2,7,"Fault_code" );
xlsWriteLabel(2,8,"Factory_test_results" );
xlsWriteLabel(2,9,"Tamper_msg" );
xlsWriteLabel(2,10,"Creation_date" );		
$xlsRow = 3;

for ($y=0; $y<$jm; $y++) {
	++$i;
	xlsWriteNumber($xlsRow,0,"$i" );
	xlsWriteLabel($xlsRow,1,$data['Generic_article_nr'][$y]);
	xlsWriteLabel($xlsRow,2,$data['SN'][$y]);
	xlsWriteLabel($xlsRow,3,$data['MAC_address'][$y]);
	xlsWriteLabel($xlsRow,4,$data['RMA_counter'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Blue_sticker'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Fault_nr'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Fault_code'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Factory_test_results'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Tamper_msg'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Creation_date'][$y]);
	$xlsRow++;
}
xlsEOF();
exit();