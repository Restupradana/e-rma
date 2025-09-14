<!DOCTYPE html>
<html>

<head>
    <script language="JavaScript">
        var gAutoPrint = true; // Tells whether to automatically call the print function

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;

        }

        $(document).ready(function() {
            document.getElementById("myForm").submit();
        });

        $(document).ready(function() {
            $('#myForm input').keydown(function(e) {
                if (e.keyCode == 13) {

                    if ($(':input:eq(' + ($(':input').index(this) + 1) + ')').attr('type') == 'submit') { // check for submit button and submit form on enter press
                        return true;
                    }

                    $(':input:eq(' + ($(':input').index(this) + 1) + ')').focus();

                    return false;
                }

            });
        });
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

        li a,
        .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover,
        .dropdown:hover .dropbtn {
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
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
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

        th,
        td {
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
    </style>
</head>

<body>
    <?php include 'header.php'; ?>
    <br><br>
    <form name="myForm" method="get" action="" onsubmit="return validateForm()">
        Search Machine_SN or RMA_No : <input type="text" name="q" id="q" placeholder="Ex.: 58-49426552 / 23279" /> <input type="submit" value="Search" /><br><br>

        <!-- menampilkan hasil pencarian -->
        <?php
        if (isset($_GET['q']) && $_GET['q']) {
            $conn = new mysqli("localhost", "root", "", "db_rma");

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $q = $conn->real_escape_string($_GET['q']);
            $sql = "SELECT * FROM tb_all_rma WHERE Machine_sn LIKE '%$q%' OR RMA_No LIKE '%$q%'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
        ?>
                <p align="left"><a href=""><img src="picture/print.png" width="28" height="28" border="0" onclick="printDiv('printReady')"></a>
                <div id="printReady">
                    </p>
                    <table border="1" width="minimum">

                        <?php
                        while ($row = $result->fetch_assoc()) {
                            //$code = $row['Machine_sn'];
                        ?>
                            <tr>
                                <td align=center colspan=4>
                                    <font size=40><?php echo $row['id']; ?></font>
                                </td>
                            </tr>
                            <tr>
                                <th colspan="5">RMA CHECKSHEET</th>
                            </tr>
                            <tr>
                                <td width="20%">RMA No.</td>
                                <td colspan=4>: &nbsp; <font size=5><?php echo $row['RMA_No']; ?></font>
                                </td>
                            </tr>
                            <tr>
                                <td>Cust P/N</td>
                                <td colspan=4>: &nbsp; <?php echo $row['Customer_pn']; ?></td>
                            </tr>
                            <tr>
                                <td>TEC P/N</td>
                                <td colspan=4>: &nbsp;<?php echo $row['TSE_pn']; ?></td>
                            </tr>
                            <tr>
                                <td>Model</td>
                                <td colspan=4>: &nbsp;<?php echo $row['Model']; ?></td>
                            </tr>
                            <tr>
                                <td colspan=8>Machine S/N &nbsp; :
                                    <br><br>
                                    <center><img src="barcode/barcode.php?text=<?php echo $row['Machine_sn']; ?>" alt="<?php echo $row['Machine_sn']; ?>" \>
                                        <br>
                                        <center><?php echo $row['Machine_sn']; ?>
                                </td>
                                </td>
                            </tr>
                            <tr>
                                <td colspan=3>WEEK CODE</td>
                                <td>: &nbsp;<?php echo $row['Weekcode']; ?></td>
                            </tr>
                            <tr>
                                <td colspan=3>Reported Fault</td>
                                <td>: &nbsp;<?php echo $row['Reported_Fault']; ?></td>
                            </tr>

                            <tr>
                                <td colspan=4><b>&nbsp;</b></td>
                            </tr>
                            <tr>

                                <td colspan=4>
                                    <table border=1 width=100%>
                                        <tr>
                                            <td width="20%">&nbsp;</td>
                                            <td width="40%">
                                                <center><b>NAME
                                            </td>
                                            <td width="40%">
                                                <center><b>DATE
                                            </td>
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
                                    </table>
                                    <br>
                                </td>

                            </tr>

                        <?php
                        }
                        ?>
                    </table>
                </div>
        <?php
            } else {
                echo 'Data not found!';
            }
            $conn->close();
        }
        ?>

</body>

</html>