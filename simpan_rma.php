<?php 
include "koneksi.php"; 


$simpan="INSERT INTO checksheet SET 
        rma_no='$_POST[rma_no]', 
        model='$_POST[model]', 
        serial_no='$_POST[serial_no]',
	week_code ='$_POST[week_code]',
	reject_description ='$_POST[reject_description]',
	card_sn ='$_POST[card_sn]',
	tse_pn ='$_POST[tse_pn]',
	cust_pn ='$_POST[cust_pn]',
	action_repair ='$_POST[action_repair]',	
	verification ='$_POST[verification]',
	verification_date ='$_POST[verification_date]',	
	repair ='$_POST[repair]',
	repair_date ='$_POST[repair_date]',
	str ='$_POST[str]',
	str_date ='$_POST[str_date]',
	offline ='$_POST[offline]',
	offline_date ='$_POST[offline_date]',
	online ='$_POST[online]',
	online_date ='$_POST[online_date]',
	runin ='$_POST[runin]',
	runin_date ='$_POST[runin_date]',
	funcqa ='$_POST[funcqa]',
	funcqa_date ='$_POST[funcqa_date]',
	final ='$_POST[final]',
	final_date ='$_POST[final_date]',
	packing ='$_POST[packing]',
	packing_date ='$_POST[packing_date]'";
 
mysql_query($simpan); 
header('location:rma_data.php');
?>