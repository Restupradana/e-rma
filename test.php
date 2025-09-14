<?php
// koneksi menggunakan mysqli
$koneksi = new mysqli("localhost", "root", "", "db_rma");

// matikan error notice
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

$SN = "";
$bagianWhere = "";

if (isset($_GET['SN']) && !empty($_GET['SN'])) {
    $SN = $koneksi->real_escape_string($_GET['SN']);
    $bagianWhere = "SN = '$SN'";
} else {
    echo "<h4><font color='red'>Data Empty</font></h4>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>RMA</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#myForm input').keydown(function(e) {
            if (e.keyCode == 13) {
                let inputs = $(':input');
                let idx = inputs.index(this);
                if (inputs.eq(idx + 1).attr('type') == 'submit') return true;
                inputs.eq(idx + 1).focus();
                return false;
            }
        });
    });
    </script>
    <style>
        input[type=text], select, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        th {
            background-color: #FFFC17;
        }
    </style>
</head>
<body>

<form id="myForm" method="GET">
    <table>
        <tr>
            <td>Serial Number</td>
            <td><input type="text" name="SN" required></td>
            <td><input type="submit" name="submit" value="Cek"></td>
        </tr>
    </table>
</form>

<?php
if (!empty($bagianWhere)) {
    $query = "SELECT * FROM tb_cust WHERE $bagianWhere";
    $hasil = $koneksi->query($query);

    if ($hasil->num_rows > 0) {
        echo "<form method='POST' action='input_rma.php'>";
        echo "<table border='0'>
                <tr><th>Generic_article_nr</th><th>SN</th><th>MAC_address</th><th>RMA_counter</th><th>Fault_code</th><th>Comments_personalisation</th><th>RMA_nr</th></tr>";

        while ($data = $hasil->fetch_assoc()) {
            echo "<tr>
                    <td><input type='text' name='Generic_article_nr' value='{$data['Generic_article_nr']}' readonly></td>
                    <td><input type='text' name='SN' value='{$data['SN']}' readonly></td>
                    <td><input type='text' name='MAC_address' value='{$data['MAC_address']}' readonly></td>
                    <td><input type='text' name='RMA_counter' value='{$data['RMA_counter']}' readonly></td>
                    <td><input type='text' name='Fault_code' value='{$data['Fault_code']}' readonly></td>
                    <td><input type='text' name='Comments_personalisation' value='{$data['Comments_personalisation']}' readonly></td>
                    <td><input type='text' name='RMA_nr' value='{$data['RMA_nr']}' readonly></td>
                </tr>";
        }

        echo "</table><br><table border='0' width='55%'>";
        echo "
        <tr>
            <td>Manufacturer_part_number</td>
            <td><input type='text' name='Manufacturer_part_number' value='{$data['Manufacturer_part_number']}'></td>
        </tr>
        <tr>
            <td>Factory_test_to_results</td>
            <td><input type='text' name='Factory_test_to_results' value='{$data['Factory_test_to_results']}'></td>
        </tr>
        <tr>
            <td>Other_tests</td>
            <td><input type='text' name='Other_tests' value='{$data['Other_tests']}'></td>
        </tr>
        <tr>
            <td>PCBA_test_results</td>
            <td><input type='text' name='PCBA_test_results' value='{$data['PCBA_test_results']}'></td>
        </tr>
        <tr>
            <td>Action Repair/Change</td>
            <td><textarea name='Repair_actions_done' rows='5'>{$data['Repair_actions_done']}</textarea></td>
        </tr>
        <tr>
            <td>Hacking_inspected</td>
            <td><input type='text' name='Hacking_inspected' value='{$data['Hacking_inspected']}'></td>
        </tr>
        <tr>
            <td>Reception_date</td>
            <td><input type='text' name='Reception_date' value='{$data['Reception_date']}'></td>
        </tr>
        <tr>
            <td>Communication_of_the_RMA_report_to_WL</td>
            <td><input type='text' name='Communication_of_the_RMA_report_to_WL' value='{$data['Communication_of_the_RMA_report_to_WL']}'></td>
        </tr>
        <tr>
            <td>Comments_manufacturer</td>
            <td><textarea name='Comments_manufacturer' rows='5'>{$data['Comments_manufacturer']}</textarea></td>
        </tr>
        <tr>
            <td></td>
            <td align='center'><input type='submit' name='Submit' value='UPDATE DATA'></td>
        </tr>";
        echo "</table></form>";
    } else {
        echo "<p><i>Data tidak ditemukan untuk SN tersebut.</i></p>";
    }
}
?>

</body>
</html>
