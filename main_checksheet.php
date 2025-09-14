<!DOCTYPE html>
<html>
<head>
    <script src="js/jquery-3.6.0.min.js"></script> <!-- Pastikan jquery ter-load dulu -->
    <script src="js/JsBarcode.all.min.js" media="print"></script>
    <script language="JavaScript">
        var gAutoPrint = true;

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }

        $(document).ready(function () {
            $('#myForm input').keydown(function (e) {
                if (e.keyCode == 13) {
                    var inputs = $('#myForm :input');
                    var idx = inputs.index(this);
                    if (inputs.eq(idx + 1).attr('type') == 'submit') {
                        return true; // submit form
                    }
                    inputs.eq(idx + 1).focus();
                    return false;
                }
            });
        });

        function validateForm() {
            var q = document.getElementById('q').value.trim();
            if (q === '') {
                alert('Please enter SN or MAC Address.');
                return false;
            }
            return true;
        }
    </script>
    <style>
        body {
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #333;
        }

        li {
            float: left;
        }

        li a, .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover, .dropdown:hover .dropbtn {
            background-color: red;
        }

        li.dropdown {
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
        }

        th, td {
            padding: 2px;
            font-size: 80%;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        .barcode {
            font-family: '3 of 9 Barcode', sans-serif;
            font-size: 30px;
        }
    </style>
    <link href="https://fonts.cdnfonts.com/css/3-of-9-barcode" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    <br><br>
    <form id="myForm" name="myForm" method="get" action="" onsubmit="return validateForm()">
        Search SN or MAC_Address: 
        <input type="text" name="q" id="q" placeholder="Ex.:CJZ5249 / 000819554244" />
        <input type="submit" value="Search" />
        <br><br>
    </form>

    <!-- menampilkan hasil pencarian -->
    <?php
    if (isset($_GET['q']) && $_GET['q']) {
        include "koneksi.php";
        $q = "%{$_GET['q']}%";

        // Prepared statement untuk mencegah SQL Injection
        $stmt = mysqli_prepare($conn, "SELECT * FROM tb_cust WHERE SN LIKE ? OR MAC_address LIKE ?");
        mysqli_stmt_bind_param($stmt, "ss", $q, $q);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            echo '<p align="left">
                    <a href="javascript:void(0)" onclick="printDiv(\'printReady\')">
                        <img src="picture/print.png" width="28" height="28" border="0" alt="Print"/>
                    </a>
                  </p>';
            echo '<div id="printReady">';
            echo '<table border="1" width="350px">';
            
            $barcodeSN = '';
            $barcodeMAC = '';

            while ($row = mysqli_fetch_assoc($result)) {
                $barcodeSN = htmlspecialchars($row['SN']);
                $barcodeMAC = htmlspecialchars($row['MAC_address']);
                ?>
                <tr>
                    <td align="center" colspan="4"><font size="40"><?php echo htmlspecialchars($row['id']); ?></font></td>
                </tr>
                <tr>
                    <th colspan="5">MAINLINE CHECKSHEET</th>
                </tr>
                <tr>
                    <td>RMA No.</td>
                    <td colspan="4">: &nbsp; <u><?php echo htmlspecialchars($row['RMA_nr']); ?></u></td>
                </tr>
                <tr>
                    <td>Model</td>
                    <td colspan="4">:&nbsp; YOMANI</td>
                </tr>
                <tr>
                    <td>Serial Number</td>
                    <td colspan="4">&nbsp;<svg id="barcode"></svg></td>
                </tr>
                <tr>
                    <td>MAC Address</td>
                    <td colspan="4">&nbsp;<svg id="barcode1"></svg></td>
                </tr>
                <tr>
                    <td colspan="3"><u>RMA Counter</u></td>
                    <td>:<?php echo htmlspecialchars($row['RMA_counter']); ?></td>
                </tr>
                <tr>
                    <td colspan="3"><u>Fault Code</u></td>
                    <td>:<?php echo htmlspecialchars($row['Fault_code']); ?></td>
                </tr>
                <tr>
                    <td colspan="3"><u>Comments Personalization</u></td>
                    <td>:<?php echo htmlspecialchars($row['Comments_personalisation']); ?></td>
                </tr>
                <tr>
                    <td colspan="4"><b>RMA CHECKSHEET</b></td>
                </tr>
                <tr>
                    <td colspan="4">
                        <table border="1" width="100%">
                            <tr>
                                <td width="25%">&nbsp;</td>
                                <td>Name</td>
                                <td>Date</td>
                            </tr>
                            <tr>
                                <td>Verification</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Repair</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Online</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Final Visual</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Packing</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="3" align="center">Original MacAdd Label</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            <?php
            }
            echo '</table></div>';
            ?>
            <script>
                JsBarcode("#barcode", "<?php echo $barcodeSN; ?>", {
                    format: "code128",
                    lineColor: "#000",
                    width: 1,
                    height: 30,
                    fontSize: 13,
                    displayValue: true
                });
                JsBarcode("#barcode1", "<?php echo $barcodeMAC; ?>", {
                    format: "code128",
                    lineColor: "#000",
                    width: 1,
                    height: 30,
                    fontSize: 13,
                    displayValue: true
                });
            </script>
            <?php
        } else {
            echo 'Data not found!';
        }
        mysqli_stmt_close($stmt);
    }
    ?>
</body>
</html>
