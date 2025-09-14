<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <title>E-RMA : COMMON RMA - TTEC POS TERMINAL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="tabel.css">
    <script src="../js/jquery.min.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        .row.content { height: 1500px; }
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
            .sidenav { height: auto; padding: 15px; }
            .row.content { height: auto; }
        }
        table.center {
            width: 100%; 
            margin-left:15%; 
            margin-right:15%;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container-fluid">
  <div class="row content">
    <!-- Sidebar -->
    <div class="col-sm-3 sidenav">
      <h3 class="text-center">TIE RMA <br>MONITORING STATUS</h3>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">HOME</a></li>
        <li><a href="index.php">RMA INGENICO</a></li>
        <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="common.php"><h3><b>>>COMMON RMA</b></h3></a>
          <ul class="nav nav-pills nav-stacked">
            <li><a href="dieb.php">DIEBOLD</a></li>
            <li><a href="hone.php">HONEYWELL</a></li>
            <li><a href="fsg.php">NCR FSG</a></li>
            <li><a href="rsg.php">NCR RSG</a></li>
            <li><a href="tpt.php">TGCS POS TERMINAL</a></li>
            <li><a href="tprint.php">TGCS PRINTER</b></a></li>
            <li><a href="ttec.php"><b>> TTEC POS TERMINAL</b></a></li>
          </ul>
        </li>
      </ul><br>
      <!-- Menu Traceability -->
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
        <li><a href="byrma.php">BY RMA NO</a></li>
        <li><a href="byperiod.php">BASED ON PERIOD</a></li>
      </ul><br>
      <!-- Upload menu -->
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
        <li><a href="yomani1.php">RMA INGENICO</a></li>
        <li><a href="uploadccr.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_common.php">COMMON RMA</a></li>
      </ul><br>
      <!-- Report menu -->
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
        <li><a href="yom_rpt1.php">RMA INGENICO</a></li>
        <li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>
    <!-- Main Content -->
    <div class="col-sm-9">
      <h3>RMA TTEC POS Terminal STATUS</h3>
      <hr>
      <!-- Summary Status -->
      <table border="0" width="30%">
        <tr>
          <td>Total RMA#</td>
          <td>&nbsp;:</td>
          <td>
            <?php
              $sql = "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='TTEC POS Terminal'";
              $query = mysqli_query($conn, $sql);
              $result = mysqli_fetch_assoc($query);
              echo "<h4><b>" . $result['jumlah'] . "</b></h4>";
            ?>
          </td>
        </tr>
        <tr>
          <td>Total RMA Qty</td>
          <td>&nbsp;:</td>
          <td>
            <?php
              $sql = "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='TTEC POS Terminal'";
              $query = mysqli_query($conn, $sql);
              $result = mysqli_fetch_assoc($query);
              echo "<h4><b>" . $result['jumlah'] . " Unit</b></h4>";
            ?>
          </td>
        </tr>
      </table>
      <hr>
      <!-- Status Kartu -->
      <table border="0" width="90%">
        <tr align="center">
          <td bgcolor="#ff0000" width="200px">
            <?php
              $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Open' AND product='TTEC POS Terminal'";
              $query = mysqli_query($conn, $sql);
              $result = mysqli_fetch_assoc($query);
              echo "<p align='center'><h3>" . $result['jumlah'] . "</h3></p>OPEN<br/>";
            ?>
          </td>
          <td>&nbsp;</td>
          <td bgcolor="#ffa64d" width="200px">
            <?php
              $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Pending Report' AND product='TTEC POS Terminal'";
              $query = mysqli_query($conn, $sql);
              $result = mysqli_fetch_assoc($query);
              echo "<p align='center'><h3>" . $result['jumlah'] . "</h3></p>PENDING REPORT<br/>";
            ?>
          </td>
          <td>&nbsp;</td>
          <td bgcolor="#00cc66" width="230px">
            <?php
              $sql = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Close' AND product='TTEC POS Terminal'";
              $query = mysqli_query($conn, $sql);
              $result = mysqli_fetch_assoc($query);
              echo "<p align='center'><h3>" . $result['jumlah'] . "</h3></p>CLOSED<br/>";
            ?>
          </td>
        </tr>
        <tr><td colspan="5">&nbsp;</td></tr>
        <tr>
          <td colspan="5" align="center"><?php include "piecommon.php"; ?></td>
        </tr>
        <tr>
          <th colspan="5" bgcolor="#00cc66">STATUS OPEN</th>
        </tr>
      </table>
      <!-- Detail Table -->
      <?php
         $query = mysqli_query($conn, "SELECT * FROM tb_all_rma WHERE status = 'Open' AND product='TTEC POS Terminal'");
      ?>
      <table width="100%" border="1" class="table table-bordered">
        <thead>
          <tr>
            <th width="40">No</th>
            <th width="40">Date Receive</th>
            <th width="40">RMA No</th>
            <th width="73">Machine SN</th>
            <th width="73">Customer PN</th>
            <th width="73">Qty</th>
            <th width="73">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 0;
          while ($row = mysqli_fetch_assoc($query)) {
              $no++;
              echo "<tr>
                      <td align='center'>{$no}</td>
                      <td>" . htmlspecialchars($row['RECEIVING_DATE']) . "</td>
                      <td>" . htmlspecialchars($row['RMA_No']) . "</td>
                      <td>" . htmlspecialchars($row['Machine_sn']) . "</td>
                      <td align='center'>" . htmlspecialchars($row['Customer_pn']) . "</td>
                      <td align='center'>" . htmlspecialchars($row['Qty']) . "</td>
                      <td align='center'>" . htmlspecialchars($row['status']) . "</td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<footer class="container-fluid text-center">
  <p>@2025 TEC INDONESIA</p>
</footer>
</body>
</html>
