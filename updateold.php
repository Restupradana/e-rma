<?php
include "koneksi.php";
$id=$_POST['id'];
$Generic_article_nr=$_POST['Generic_article_nr'];
$SN=$_POST['SN'];
$MAC_address=$_POST['MAC_address'];
$Manufacturer_part_number=$_POST['Manufacturer_part_number'];
$verification_rma=$_POST['verification_rma'];
$verification_ml=$_POST['verification_ml'];
$sn_maincard=$_POST['sn_maincard'];
$Factory_test_to_results=$_POST['Factory_test_to_results'];
$fct_defect=$_POST['fct_defect'];
$PCBA_test_results=$_POST['PCBA_test_results'];
$Other_tests=$_POST['Other_tests'];	
$Repair_actions_done=$_POST['Repair_actions_done'];
$Hacking_inspected=$_POST['Hacking_inspected'];	
$Reception_date=$_POST['Reception_date'];
$Comments_manufacturer=$_POST['Comments_manufacturer'];
$weekcode=$_POST['weekcode'];
$model=$_POST['model'];
$visualcheck=$_POST['visualcheck'];
$complete_date=$_POST['complete_date'];
$warranty=$_POST['warranty'];
$repair_1=$_POST['repair_1'];
$repair_2=$_POST['repair_2'];
$repair_3=$_POST['repair_3'];
$repair_4=$_POST['repair_4'];
$repair_5=$_POST['repair_5'];
$repair_6=$_POST['repair_6'];
$repair_7=$_POST['repair_7'];
$repair_8=$_POST['repair_8'];
$repair_9=$_POST['repair_9'];
$repair_10=$_POST['repair_10'];
$status=$_POST['status'];
$rak=$_POST['rak'];


$query=mysql_query("update tb_cust set Generic_article_nr='$Generic_article_nr', 
					SN='$SN', 
                    MAC_address='$MAC_address', 
					Manufacturer_part_number='$Manufacturer_part_number', 
					verification_ml='$verification_ml',  
					sn_maincard='$sn_maincard',
					Factory_test_to_results='$Factory_test_to_results', 
					fct_defect='$fct_defect',
					PCBA_test_results='$PCBA_test_results',
					Other_tests='$Other_tests', 
					Repair_actions_done='$Repair_actions_done', 
					Hacking_inspected='$Hacking_inspected', 
					Reception_date='$Reception_date',  
					Comments_manufacturer='$Comments_manufacturer', 
					weekcode='$weekcode',
					model='$model',
					visualcheck='$visualcheck',
					complete_date='$complete_date',
					warranty='$warranty',
					repair_1='$repair_1', 
					repair_2='$repair_2', 
					repair_3='$repair_3', 
					repair_4='$repair_4', 
					repair_5='$repair_5', 
					repair_6='$repair_6', 
					repair_7='$repair_7', 
					repair_8='$repair_8', 
					repair_9='$repair_9', 
					repair_10='$repair_10',
					status='$status',
					rak='$rak'	
					where id='$id'");
				
if($query){
	header ('location:rma_yom.php');
?> 
<?php
}else{
echo "Gagal update data";
echo mysql_error();
}
?>