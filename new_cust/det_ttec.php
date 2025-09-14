<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-RMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="tabel.css" />
    <script src="../js/jquery.min.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        .row.content {height: 1500px}
        .sidenav {
            background-color: #f1f1f1;
            height: 100%;
        }
        footer {
            background-color: #ff3333;
            color: white;
            padding: 15px;
        }
        @media screen and (max-width: 767px) {
            .sidenav {
                height: auto;
                padding: 15px;
            }
            .row.content {height: auto;} 
        }
        table.center {
            width: 100%; 
            margin-left: 15%; 
            margin-right: 15%;
            text-align: center; 
        }   
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row content">
        <div class="col-sm-3 sidenav">
            <h3><center>TIE RMA <br>MONITORING STATUS</center></h3>
            <ul class="nav nav-pills nav-stacked">
                <li class="active"><a href="#">HOME</a></li>
                <li><a href="index.php">RMA WORLDLINE</a></li>
                <li><a href="common.php"><h3>>>OTHERS RMA</h3></a>
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="dieb.php">DIEBOLD</a></li>
                        <li><a href="hone.php">HONEYWELL</a></li>
                        <li><a href="fsg.php">NCR FSG</a></li>
                        <li><a href="rsg.php">NCR RSG</a></li>
                        <li><a href="tpt.php">TGCS POS TERMINAL</a></li>
                        <li><a href="tprint.php">TGCS PRINTER</a></li>
                        <li><a href="ttec.php">TTEC POS TERMINAL</a></li>
                    </ul>   
                </li>
            </ul><br>
            <ul class="nav nav-pills nav-stacked">
                <li class="active"><a href="#">TRACEABILITY</a></li>
                <li><a href="byrma.php">BY RMA NO</a></li>
                <li><a href="byperiod.php">BASE ON PERIOD</a></li>
            </ul><br>
            <ul class="nav nav-pills nav-stacked">
                <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
                <li><a href="yomani1.php">RMA WORDLINE</a></li>
                <li><a href="rma_common.php">RMA COMMON</a></li>
            </ul><br>
            <ul class="nav nav-pills nav-stacked">
                <li class="active"><a href="#">REPORT</a></li>
                <li><a href="yom_rpt1.php">RMA WORDLINE</a></li>
                <li><a href="rma_rpt1.php">RMA COMMON</a></li>
            </ul><br>
        </div>
        
        <div class="col-sm-9">
            <h3>RMA TTEC POS Terminal STATUS</h3>
            <hr>
            <h4><u>Status</u></h4>
            <table border="0" width="30%">
                <tr>
                    <td>Total RMA#</td>
                    <td>:</td>
                    <td>
                        <?php
                        include "koneksi.php";
                        $sql = "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='TTEC POS Terminal'";
                        $result = $conn->query($sql);
                        $data = $result->fetch_assoc();
                        echo "<h4><b>{$data['jumlah']}</b></h4>";
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Total RMA Qty</td>
                    <td>:</td>
                    <td>
                        <?php
                        $sql = "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='TTEC POS Terminal'";
                        $result = $conn->query($sql);
                        $data = $result->fetch_assoc();
                        echo "<h4><b>{$data['jumlah']} Unit</b></h4>";
                        ?>
                    </td>
                </tr>
            </table>
            <hr>
            <table border="0" width="90%">
                <tr align="center">
                    <td bgcolor="#ff0000" width="200px"> 
                        <?php
                        $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Open' AND product='TTEC POS Terminal'";
                        $result = $conn->query($sql);
                        $data = $result->fetch_assoc();
                        echo "<h3>{$data['jumlah']}</h3>OPEN";
                        ?>
                    </td>
                    <td>&nbsp;</td>
                    <td bgcolor="#ffa64d" width="200px">
                        <?php
                        $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Pending Report' AND product='TTEC POS Terminal'";
                        $result = $conn->query($sql);
                        $data = $result->fetch_assoc();
                        echo "<h3>{$data['jumlah']}</h3>PENDING REPORT";
                        ?>
                    </td>
                    <td>&nbsp;</td>
                    <td bgcolor="#00cc66" width="230px">
                        <?php
                        $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Close' AND product='TTEC POS Terminal'";
                        $result = $conn->query($sql);
                        $data = $result->fetch_assoc();
                        echo "<h3>{$data['jumlah']}</h3>CLOSED";
                        ?>
                    </td>
                </tr>
                <tr><td colspan="5">&nbsp;</td></tr>
                <tr><td colspan="5" align="center"><?php include "piecommon.php" ?></td></tr>
                <tr><th colspan="5" bgcolor="#00cc66">STATUS OPEN</th></tr>
            </table>
            <?php
            $sql = "SELECT * FROM tb_all_rma WHERE status LIKE 'OPEN' AND product='TTEC POS Terminal'";
            $result = $conn->query($sql);
            ?>
            <table width="100%" border="1">
                <tr>
                    <th>No</th>
                    <th>Date Receive</th>
                    <th>Machine_sn</th>
                    <th>Customer_pn</th>
                    <th>Qty</th>
                    <th>Status</th>
                </tr>
                <?php
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td align='center'>{$no}</td>
                        <td>{$row['RECEIVING_DATE']}</td>
                        <td>{$row['Machine_sn']}</td>
                        <td align='center'>{$row['Customer_pn']}</td>
                        <td align='center'>{$row['Qty']}</td>
                        <td align='center'>{$row['status']}</td>
                    </tr>";
                    $no++;
                }
                ?>
            </table>
        </div>
    </div>
</div>

<footer class="container-fluid">
    <p>@2025 TEC INDONESIA</p>
</footer>

</body>
</html>
