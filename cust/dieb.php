<?php
include "koneksi.php";

// Data status total RMA dan Qty
$totalRMA = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='DIEBOLD'"));
$totalQty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='DIEBOLD'"));

// Data status count
$statusOpen = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Open' AND product='DIEBOLD'"));
$statusPending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Pending Report' AND product='DIEBOLD'"));
$statusClosed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status LIKE 'Close' AND product='DIEBOLD'"));

// Data status Open
$queryOpen = mysqli_query($conn, "SELECT * FROM tb_all_rma WHERE status LIKE 'OPEN' AND product='DIEBOLD'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-RMA : COMMON RMA - DIEBOLD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="bootstrap.min.css">
  <link rel="stylesheet" href="tabel.css">
  <script src="../js/jquery.min.js"></script>
  <script src="bootstrap.min.js"></script>
  <style>
    .row.content { height: auto; min-height: 100vh; }
    .sidenav {
      background-color: #f1f1f1;
      height: 100%;
      padding-bottom: 20px;
    }
    footer {
      background-color: #ff3333;
      color: white;
      padding: 15px;
      text-align: center;
    }
    @media screen and (max-width: 767px) {
      .sidenav {
        height: auto;
        padding: 15px;
      }
    }
    table.center {
      width: 100%;
      margin-left: auto;
      margin-right: auto;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row content">
    <div class="col-sm-3 sidenav">
      <h3 class="text-center">TIE RMA <br> MONITORING STATUS</h3>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">HOME</a></li>
        <li><a href="index.php">RMA INGENICO</a></li>
        <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="common.php"><h4><b>>>COMMON RMA</b></h4></a>
          <ul class="nav nav-pills nav-stacked">
            <li><a href="dieb.php"><img src="../img/diebold1tr.png" height="36"></a></li>
            <li><a href="hone.php">HONEYWELL</a></li>
            <li><a href="fsg.php">NCR FSG</a></li>
            <li><a href="rsg.php">NCR RSG</a></li>
            <li><a href="tpt.php">TGCS POS TERMINAL</a></li>
            <li><a href="tprint.php">TGCS PRINTER</a></li>
            <li><a href="ttec.php">TTEC POS TERMINAL</a></li>
          </ul>
        </li>
      </ul>
      <br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
        <li><a href="byrma.php">BY RMA NO</a></li>
        <li><a href="byperiod.php">BASE ON PERIOD</a></li>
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
      <h3>RMA <img src="../img/diebold1.png" height="60"> STATUS</h3>
      <hr>

      <h4><u>Status</u></h4>
      <table width="50%" class="table table-bordered">
        <tr>
          <td>Total RMA#</td>
          <td>: <b><?= $totalRMA['jumlah'] ?></b></td>
        </tr>
        <tr>
          <td>Total RMA Qty</td>
          <td>: <b><?= $totalQty['jumlah'] ?> Unit</b></td>
        </tr>
      </table>

      <hr>

      <div class="row text-center">
        <div class="col-sm-4" style="background-color:#ff0000; color:white; padding:20px;">
          <h3><?= $statusOpen['jumlah'] ?></h3>
          OPEN
        </div>
        <div class="col-sm-4" style="background-color:#ffa64d; color:black; padding:20px;">
          <h3><?= $statusPending['jumlah'] ?></h3>
          PENDING REPORT
        </div>
        <div class="col-sm-4" style="background-color:#00cc66; color:white; padding:20px;">
          <h3><?= $statusClosed['jumlah'] ?></h3>
          CLOSED
        </div>
      </div>

      <hr>

      <?php include "piecommon.php"; ?>

      <h4 class="mt-4" style="background-color:#00cc66; padding:10px; color:white;">STATUS OPEN</h4>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Date Receive</th>
            <th>RMA_No</th>
            <th>Machine_sn</th>
            <th>Customer_pn</th>
            <th>Qty</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while($row = mysqli_fetch_assoc($queryOpen)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $row['RECEIVING_DATE'] ?></td>
              <td><?= $row['RMA_No'] ?></td>
              <td><?= $row['Machine_sn'] ?></td>
              <td><?= $row['Customer_pn'] ?></td>
              <td><?= $row['Qty'] ?></td>
              <td><?= $row['status'] ?></td>
            </tr>
          <?php endwhile; ?>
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