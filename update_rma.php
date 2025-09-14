<?php 
include "koneksi.php";

$id = $_POST['id'] ?? '';
$RMA_No = $_POST['RMA_No'] ?? '';
$RECEIVING_DATE = $_POST['RECEIVING_DATE'] ?? '';
$Customer_pn = $_POST['Customer_pn'] ?? '';
$TSE_pn = $_POST['TSE_pn'] ?? '';
$Model = $_POST['Model'] ?? '';
$Machine_sn = $_POST['Machine_sn'] ?? '';
$Planar_sn = $_POST['Planar_sn'] ?? '';
$Weekcode = $_POST['Weekcode'] ?? '';
$lot_id = $_POST['lot_id'] ?? '';
$RMA_req_no = $_POST['RMA_req_no'] ?? '';
$DMC_no = $_POST['DMC_no'] ?? '';
$Reported_Fault = $_POST['Reported_Fault'] ?? '';
$visual_check = $_POST['visual_check'] ?? '';
$Configuration_check = $_POST['Configuration_check'] ?? '';
$offline = $_POST['offline'] ?? '';
$online = $_POST['online'] ?? '';
$dip_switch_condition = $_POST['dip_switch_condition'] ?? '';
$Attach_Picture = $_POST['Attach_Picture'] ?? '';
$Repair_Action = $_POST['Repair_Action'] ?? '';
$EC_Upgrade_Items = $_POST['EC_Upgrade_Items'] ?? '';
$Visual_Checking = $_POST['Visual_Checking'] ?? '';
$Functional_Check = $_POST['Functional_Check'] ?? '';
$Suspected_Cause = $_POST['Suspected_Cause'] ?? '';
$New_SN_Change_Machine = $_POST['New_SN_Change_Machine'] ?? '';
$New_SN_Change_Planar = $_POST['New_SN_Change_Planar'] ?? '';
$New_Part_Number = $_POST['New_Part_Number'] ?? '';
$warranty = $_POST['warranty'] ?? '';
$Liability = $_POST['Liability'] ?? '';
$Packaging_Recycle = $_POST['Packaging_Recycle'] ?? '';
$Packaging_New = $_POST['Packaging_New'] ?? '';
$sn_maincard = $_POST['sn_maincard'] ?? '';
$fct_defect = $_POST['fct_defect'] ?? '';
$repair_by = $_POST['repair_by'] ?? '';
$off_test = $_POST['off_test'] ?? '';
$on_test = $_POST['on_test'] ?? '';
$ipl = $_POST['ipl'] ?? '';
$baud_rate = $_POST['baud_rate'] ?? '';
$sensor = $_POST['sensor'] ?? '';
$knife = $_POST['knife'] ?? '';
$hours = $_POST['hours'] ?? '';
$repair_1 = $_POST['repair_1'] ?? '';
$repair_2 = $_POST['repair_2'] ?? '';
$repair_3 = $_POST['repair_3'] ?? '';
$repair_4 = $_POST['repair_4'] ?? '';
$repair_5 = $_POST['repair_5'] ?? '';
$PCBA_test_results = $_POST['PCBA_test_results'] ?? '';
$repair_6 = $_POST['repair_6'] ?? '';
$repair_7 = $_POST['repair_7'] ?? '';
$repair_8 = $_POST['repair_8'] ?? '';
$repair_9 = $_POST['repair_9'] ?? '';
$repair_10 = $_POST['repair_10'] ?? '';
$visual_by = $_POST['visual_by'] ?? '';
$status = $_POST['status'] ?? '';
$defect_cat = $_POST['defect_cat'] ?? '';

// Gunakan mysqli_query (asumsi $conn adalah koneksi mysqli dari koneksi.php)
$query = mysqli_query($conn, "UPDATE new_tb_all_rma SET
    RMA_No='$RMA_No',
    RECEIVING_DATE='$RECEIVING_DATE',
    Customer_pn='$Customer_pn',
    TSE_pn='$TSE_pn',
    Model='$Model',
    Machine_sn='$Machine_sn',
    Planar_sn='$Planar_sn',
    Weekcode='$Weekcode',
    RMA_req_no='$RMA_req_no',
    DMC_no='$DMC_no',
    Reported_Fault='$Reported_Fault',
    visual_check='$visual_check',
    Configuration_check='$Configuration_check',
    offline='$offline',
    online='$online',
    dip_switch_condition='$dip_switch_condition',
    Attach_Picture='$Attach_Picture',
    Repair_Action='$Repair_Action',
    EC_Upgrade_Items='$EC_Upgrade_Items',
    Visual_Checking='$Visual_Checking',
    Functional_Check='$Functional_Check',
    Suspected_Cause='$Suspected_Cause',
    New_SN_Change_Machine='$New_SN_Change_Machine',
    New_SN_Change_Planar='$New_SN_Change_Planar',
    New_Part_Number='$New_Part_Number',
    warranty='$warranty',
    Liability='$Liability',
    Packaging_Recycle='$Packaging_Recycle',
    Packaging_New='$Packaging_New',
    sn_maincard='$sn_maincard',
    fct_defect='$fct_defect',
    repair_by='$repair_by',
    off_test='$off_test',
    on_test='$on_test',
    ipl='$ipl',
    baud_rate='$baud_rate',
    sensor='$sensor',
    knife='$knife',
    hours='$hours',
    repair_1='$repair_1',
    repair_2='$repair_2',
    repair_3='$repair_3',
    repair_4='$repair_4',
    repair_5='$repair_5',
    PCBA_test_results='$PCBA_test_results',
    repair_6='$repair_6',
    repair_7='$repair_7',
    repair_8='$repair_8',
    repair_9='$repair_9',
    repair_10='$repair_10',
    visual_by='$visual_by',
    status='$status',
    defect_cat='$defect_cat'
WHERE id='$id'");

if ($query) {
    header('Location: rma_all.php');
    exit();
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}
?>
