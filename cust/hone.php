<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>E-RMA : COMMON RMA - HONEYWELL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="bootstrap.min.css" />
  <link rel="stylesheet" href="tabel.css" />
  <script src="../js/jquery.min.js"></script>
  <script src="bootstrap.min.js"></script>
  <style>
    .row.content { height: 1500px; }
    .sidenav { background-color: #f1f1f1; height: 100%; }
    footer { background-color: #ff3333; color: white; padding: 15px; }
    @media screen and (max-width: 767px) {
      .sidenav { height: auto; padding: 15px; }
      .row.content { height: auto; }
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
            <li><a href="hone.php"><img src="../img/honeywell.png" height="30" alt="Honeywell"></a></li>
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
      <h3>RMA &nbsp;<img src="../img/honeywell.png" height="25" alt="Honeywell">&nbsp; STATUS</h3>
      <hr>

      <?php
      include "koneksi.php"; // pastikan $conn mysqli connection dibuat disini

      // Fungsi untuk mendapatkan jumlah dengan query sederhana
      function getCount($conn, $query) {
          $result = $conn->query($query);
          if ($result) {
              $row = $result->fetch_assoc();
              return $row['jumlah'] ?? 0;
          }
          return 0;
      }
      ?>

      <table border="0" width="30%">
        <h4><u>Status</u></h4>
        <tr>
          <td>Total RMA#</td>
          <td>:</td>
          <td><h4><b><?= getCount($conn, "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='Honeywell'"); ?></b></h4></td>
        </tr>
        <tr>
          <td>Total RMA Qty</td>
          <td>:</td>
          <td><h4><b><?= getCount($conn, "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='Honeywell'"); ?> Unit</b></h4></td>
        </tr>
      </table>
      <hr>

      <font color="white">
      <table border="0" width="90%">
        <tr align="center">
          <td bgcolor="#ff0000" width="200px">
            <p align="center"><h3><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Open' AND product='Honeywell'"); ?></h3></p>OPEN<br/>
          </td>
          <td>&nbsp;</td>
          <td bgcolor="#ffa64d" width="200px">
            <p align="center"><h3><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Pending Report' AND product='Honeywell'"); ?></h3></p>PENDING REPORT<br/>
          </td>
          <td>&nbsp;</td>
          <td bgcolor="#00cc66" width="230px">
            <p align="center"><h3><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Close' AND product='Honeywell'"); ?></h3></p>CLOSED<br/>
          </td>
        </tr>
        <tr><td colspan="5">&nbsp;</td></tr>
        <tr>
          <td colspan="5" align="center"><?php include "piecommon.php" ?></td>
        </tr>
        <tr>
          <th colspan="5" bgcolor="#00cc66">STATUS</th>
        </tr>
      </table>

      <table border="0" width="100%">
        <tr align="center">
          <td bgcolor="#bf4040" width="230px">
            Part Defect:<br>
            <b><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat='Part Defect' AND product='Honeywell'"); ?></b>
          </td>
          <td bgcolor="#884dff" width="230px">
            Component Defective:<br>
            <b><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat='Component Defective' AND product='Honeywell'"); ?></b>
          </td>
          <td bgcolor="#0077b3" width="230px">
            Customer Mishandling:<br>
            <b><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat='Customer Mishandling' AND product='Honeywell'"); ?></b>
          </td>
        </tr>
        <tr align="center">
          <td bgcolor="#3cb371" width="230px">
            Unrepairable:<br>
            <b><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat='Unrepairable' AND product='Honeywell'"); ?></b>
          </td>
          <td bgcolor="#00bfff" width="230px">
            Missort:<br>
            <b><a href="index.php?page=view"><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat='Missort' AND product='Honeywell'"); ?></a></b>
          </td>
          <td></td>
        </tr>
      </table>
      </font>

    </div>
  </div>
</div>

<footer class="container-fluid">
  <p>@2017 TEC INDONESIA</p>
</footer>

</body>
</html>
