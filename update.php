<?php
include "koneksi.php"; // Pastikan koneksi disimpan dalam variabel $conn

// Fungsi untuk menghindari SQL Injection
function escape($conn, $value) {
    return mysqli_real_escape_string($conn, trim($value));
}

$id = escape($conn, $_POST['id']);
$Generic_article_nr = escape($conn, $_POST['Generic_article_nr']);
$SN = escape($conn, $_POST['SN']);
$MAC_address = escape($conn, $_POST['MAC_address']);
$Manufacturer_part_number = escape($conn, $_POST['Manufacturer_part_number']);
$verification_rma = escape($conn, $_POST['verification_rma']);
$verification_ml = escape($conn, $_POST['verification_ml']);
$sn_maincard = escape($conn, $_POST['sn_maincard']);
$Factory_test_to_results = escape($conn, $_POST['Factory_test_to_results']);
$fct_defect = escape($conn, $_POST['fct_defect']);
$PCBA_test_results = escape($conn, $_POST['PCBA_test_results']);
$Other_tests = escape($conn, $_POST['Other_tests']);
$Repair_actions_done = escape($conn, $_POST['Repair_actions_done']);
$Hacking_inspected = escape($conn, $_POST['Hacking_inspected']);
$Reception_date = escape($conn, $_POST['Reception_date']);
$Comments_manufacturer = escape($conn, $_POST['Comments_manufacturer']);
$weekcode = escape($conn, $_POST['weekcode']);
$model = escape($conn, $_POST['model']);
$visualcheck = escape($conn, $_POST['visualcheck']);
$complete_date = escape($conn, $_POST['complete_date']);
$warranty = escape($conn, $_POST['warranty']);
$repair_1 = escape($conn, $_POST['repair_1']);
$repair_2 = escape($conn, $_POST['repair_2']);
$repair_3 = escape($conn, $_POST['repair_3']);
$repair_4 = escape($conn, $_POST['repair_4']);
$repair_5 = escape($conn, $_POST['repair_5']);
$repair_6 = escape($conn, $_POST['repair_6']);
$repair_7 = escape($conn, $_POST['repair_7']);
$repair_8 = escape($conn, $_POST['repair_8']);
$repair_9 = escape($conn, $_POST['repair_9']);
$repair_10 = escape($conn, $_POST['repair_10']);
$status = escape($conn, $_POST['status']);
$rak = escape($conn, $_POST['rak']);

$query = "UPDATE tb_cust SET
    Generic_article_nr='$Generic_article_nr',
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
    WHERE id='$id'";

$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>
        alert('The Data Has Been Updated. Press OK To Continue');
        window.location.href = document.referrer;
    </script>";
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
