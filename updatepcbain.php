<?php
include "koneksi.php"; // koneksi menggunakan $conn (mysqli)

// Ambil semua input dan hindari SQL injection
function escape($conn, $value) {
    return mysqli_real_escape_string($conn, trim($value));
}

$id = escape($conn, $_POST['id']);
$SN = escape($conn, $_POST['SN']);
$MAC_address = escape($conn, $_POST['MAC_address']);
$Manufacturer_part_number = escape($conn, $_POST['Manufacturer_part_number']);
$model = escape($conn, $_POST['model']);
$Reception_date = escape($conn, $_POST['Reception_date']);
$Week_Code = escape($conn, $_POST['Week_Code']);
$Rev_No = escape($conn, $_POST['Rev_No']);
$Verification_by_ml = escape($conn, $_POST['Verification_by_ml']);
$Visual_check1val1 = escape($conn, $_POST['Visual_check1val1']);
$Visual_check1val2 = escape($conn, $_POST['Visual_check1val2']);
$Visual_check1val3 = escape($conn, $_POST['Visual_check1val3']);
$Battery_check = escape($conn, $_POST['Battery_check']);
$Battery_voltage = escape($conn, $_POST['Battery_voltage']);
$XJTAG1 = escape($conn, $_POST['XJTAG1']);
$XJTAG1val1 = escape($conn, $_POST['XJTAG1val1']);
$XJTAG1val2 = escape($conn, $_POST['XJTAG1val2']);
$XJTAG1val3 = escape($conn, $_POST['XJTAG1val3']);
$XJTAG1val4 = escape($conn, $_POST['XJTAG1val4']);
$XJTAG1val5 = escape($conn, $_POST['XJTAG1val5']);
$XJTAG1val6 = escape($conn, $_POST['XJTAG1val6']);
$repair_1 = escape($conn, $_POST['repair_1']);
$repair_2 = escape($conn, $_POST['repair_2']);
$repair_3 = escape($conn, $_POST['repair_3']);
$repair_4 = escape($conn, $_POST['repair_4']);
$repair_5 = escape($conn, $_POST['repair_5']);
$repair_6 = escape($conn, $_POST['repair_6']);
$XJTAG2 = escape($conn, $_POST['XJTAG2']);
$Mainline_test = escape($conn, $_POST['Mainline_test']);
$New_MAC_add_status = escape($conn, $_POST['New_MAC_add_status']);
$New_MAC_add_val = escape($conn, $_POST['New_MAC_add_val']);
$Visual_check2_stat = escape($conn, $_POST['Visual_check2_stat']);
$complete_date = escape($conn, $_POST['complete_date']);
$warranty = escape($conn, $_POST['warranty']);
$Comments_manufacturer = escape($conn, $_POST['Comments_manufacturer']);
$status = escape($conn, $_POST['status']);
$rak = escape($conn, $_POST['rak']);

$query = "UPDATE tb_pcbain SET
    SN='$SN', 
    MAC_address='$MAC_address', 
    Manufacturer_part_number='$Manufacturer_part_number', 
    model='$model',
    Reception_date='$Reception_date',
    Week_Code='$Week_Code',
    Rev_No='$Rev_No',
    Verification_by_ml='$Verification_by_ml',
    Visual_check1val1='$Visual_check1val1',
    Visual_check1val2='$Visual_check1val2',
    Visual_check1val3='$Visual_check1val3',
    Battery_check='$Battery_check',
    Battery_voltage='$Battery_voltage',
    XJTAG1='$XJTAG1',
    XJTAG1val1='$XJTAG1val1',
    XJTAG1val2='$XJTAG1val2',
    XJTAG1val3='$XJTAG1val3',
    XJTAG1val4='$XJTAG1val4',
    XJTAG1val5='$XJTAG1val5',
    XJTAG1val6='$XJTAG1val6',
    repair_1='$repair_1',
    repair_2='$repair_2',
    repair_3='$repair_3',
    repair_4='$repair_4',
    repair_5='$repair_5',
    repair_6='$repair_6',
    XJTAG2='$XJTAG2',
    Mainline_test='$Mainline_test',
    New_MAC_add_status='$New_MAC_add_status',
    New_MAC_add_val='$New_MAC_add_val',
    Visual_check2_stat='$Visual_check2_stat',
    complete_date='$complete_date',
    warranty='$warranty',
    Comments_manufacturer='$Comments_manufacturer',
    status='$status',
    rak='$rak'
    WHERE id='$id'";

$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>
        alert('The Data Has Been Updated. Press OK To Continue'); 
        window.location.href = document.referrer; // kembali ke halaman sebelumnya
    </script>";
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
