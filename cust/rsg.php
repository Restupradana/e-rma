<?php
include "koneksi.php";  // cukup sekali include saja
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <title>E-RMA : COMMON RMA - NCR RSG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="bootstrap.min.css" />
    <link rel="stylesheet" href="tabel.css" />
    <script src="../js/jquery.min.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        /* Set height of the grid so .sidenav can be 100% (adjust if needed) */
        .row.content {height: 1500px}
        /* Set gray background color and 100% height */
        .sidenav {
            background-color: #f1f1f1;
            height: 100%;
        }
        /* Set black background color, white text and some padding */
        footer {
            background-color: #ff3333;
            color: white;
            padding: 15px;
        }
        /* On small screens, set height to 'auto' for sidenav and grid */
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
        <li><a href="index.php">RMA INGENICO</a></li>
        <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="common.php"><h3><b>>>COMMON RMA</b></h3></a>
          <ul class="nav nav-pills nav-stacked">
            <li><a href="dieb.php">DIEBOLD</a></li>
            <li><a href="hone.php">HONEYWELL</a></li>
            <li><a href="fsg.php">NCR FSG</a></li>
            <li><a href="rsg.php"><b><img src="../img/ncr.png" height="15">&nbsp; RSG</b></a></li>
            <li><a href="tpt.php">TGCS POS TERMINAL</a></li>
            <li><a href="tprint.php">TGCS PRINTER</a></li>
            <li><a href="ttec.php">TTEC POS TERMINAL</a></li>
          </ul>  
        </li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
        <li><a href="byrma.php">BY RMA NO</a></li>
        <li><a href="byperiod.php">BASED ON PERIOD</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
        <li><a href="yomani1.php">RMA INGENICO</a></li>
        <li><a href="uploadccr.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_common.php">COMMON RMA</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
        <li><a href="yom_rpt1.php">RMA INGENICO</a></li>
        <li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>
    
    <div class="col-sm-9">
        <h3>RMA &nbsp;<img src="../img/ncr1.png" height="25" alt="NCR">&nbsp; RSG STATUS</h3>
        <hr>

        <h4><u>Status</u></h4>
        <table border="0" width="30%">
            <tr>
                <td>Total RMA#</td>
                <td>:</td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='NCR RSG'";
                    $query = mysqli_query($conn, $sql);
                    $result = mysqli_fetch_assoc($query);
                    echo "<strong style='font-size:1.2em;'>{$result['jumlah']}</strong>";
                    ?>
                </td>
            </tr>
            <tr>
                <td>Total RMA Qty</td>
                <td>:</td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='NCR RSG'";
                    $query = mysqli_query($conn, $sql);
                    $result = mysqli_fetch_assoc($query);
                    echo "<strong style='font-size:1.2em;'>{$result['jumlah']} Unit</strong>";
                    ?>
                </td>
            </tr>
        </table>
        <hr>

        <table border="0" width="90%">
            <tr align="center">
                <td bgcolor="#ff0000" width="200px">
                    <?php
                    $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Open' AND product='NCR RSG'";
                    $query = mysqli_query($conn, $sql);
                    $result = mysqli_fetch_assoc($query);
                    echo "<h3>{$result['jumlah']}</h3>OPEN<br/>";
                    ?>
                </td>
                <td>&nbsp;</td>
                <td bgcolor="#ffa64d" width="200px">
                    <?php
                    $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Pending Report' AND product='NCR RSG'";
                    $query = mysqli_query($conn, $sql);
                    $result = mysqli_fetch_assoc($query);
                    echo "<h3>{$result['jumlah']}</h3>PENDING REPORT<br/>";
                    ?>
                </td>
                <td>&nbsp;</td>
                <td bgcolor="#00cc66" width="230px">
                    <?php
                    $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Close' AND product='NCR RSG'";
                    $query = mysqli_query($conn, $sql);
                    $result = mysqli_fetch_assoc($query);
                    echo "<h3>{$result['jumlah']}</h3>CLOSED<br/>";
                    ?>
                </td>
            </tr>
            <tr><td colspan="5">&nbsp;</td></tr>
            <tr>
                <td colspan="5" align="center"><?php include "piecommon.php"?></td>
            </tr>
            <tr>
                <th colspan="5" bgcolor="#00cc66">STATUS OPEN</th>
            </tr>
        </table>

        <?php
        $query = mysqli_query($conn, "SELECT * FROM tb_all_rma WHERE status = 'OPEN' AND product='NCR RSG'");
        ?>
        <table width="100%" border="1" cellpadding="5" cellspacing="0">
            <thead>
            <tr>
                <th width="40">No</th>
                <th width="100">Date Receive</th>
                <th width="100">RMA_No</th>
                <th width="100">Machine_sn</th>
                <th width="100">Customer_pn</th>
                <th width="50">Qty</th>
                <th width="70">Status</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $no = 0;
            while ($row = mysqli_fetch_assoc($query)) {
                $no++;
                echo "<tr>";
                echo "<td align='center'>{$no}</td>";
                echo "<td>{$row['RECEIVING_DATE']}</td>";
                echo "<td>{$row['RMA_No']}</td>";
                echo "<td>{$row['Machine_sn']}</td>";
                echo "<td align='center'>{$row['Customer_pn']}</td>";
                echo "<td align='center'>{$row['Qty']}</td>";
                echo "<td align='center'>{$row['status']}</td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>

    </div>
  </div>
</div>

<footer class="container-fluid">
  <p>@2025 TEC INDONESIA</p>
</footer>

</body>
</html>
