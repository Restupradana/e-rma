<!DOCTYPE html>
<html lang="en">

<head>
  <title>E-RMA : RMA INGENICO</title>
  <meta charset="utf-8">
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="bootstrap.min.css">
  <link rel="stylesheet" href="tabel.css" />
  <script src="../js/jquery.min.js"></script>
  <script src="bootstrap.min.js"></script>
  <style>
    .row.content {
      height: 1500px
    }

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

      .row.content {
        height: auto;
      }
    }

    table.center {
      width: 100%;
      margin-left: 15%;
      margin-right: 15%;
      text-align: center;
    }
  </style>
  <script>
    $(document).ready(function() {
      $('#show').click(function() {
        $('#info').toggle();
        var visible = $('#info').is(":visible");
        $('a', this).html(visible ? 'Hide details' : 'Show details');
      });
    });
  </script>
</head>

<body>
  <div class="container-fluid">
    <div class="row content">
      <div class="col-sm-3 sidenav">
        <h5><a href="../"> -- BACK </a></h5>
        <h3>
          <center>TIE RMA <br>MONITORING STATUS</center>
        </h3>
        <ul class="nav nav-pills nav-stacked">
          <li class="active"><a href="#">HOME</a></li>
          <li><a href="index.php">
              <h3><b>>>RMA<img src="../img/ingenico.png" width="100" height="45"></b></h3>
            </a></li>
          <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
          <li><a href="common.php">COMMON RMA</a></li>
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
        <h2><img src="../img/rma.jpg" width="150" height="40"><img src="../img/ingenico.png" width="200" height="90"></h2>
        <hr>

        <!-- TAMPILKAN STATUS -->
        <table border=0 width='30%'>
          <h4><u>Status</u></h4>
          <tr>
            <td>Total RMA#</td>
            <td>:</td>
            <td>
              <?php
              include "koneksi.php";
              $sql1 = "SELECT COUNT(DISTINCT RMA_nr) AS jumlah FROM tb_cust";
              $sql2 = "SELECT COUNT(DISTINCT rma_no) AS jumlah1 FROM tb_ccr";
              $r1 = mysqli_fetch_assoc(mysqli_query($conn, $sql1));
              $r2 = mysqli_fetch_assoc(mysqli_query($conn, $sql2));
              $jumlah = $r1['jumlah'] + $r2['jumlah1'];
              echo "<h4><b>$jumlah</b></h4>";
              ?>
            </td>
          </tr>
          <tr>
            <td>Total RMA Qty</td>
            <td>:</td>
            <td>
              <?php
              $q1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT SN) AS jumlah FROM tb_cust"));
              $q2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(qty_receive) AS total FROM tb_ccr"));
              $qty = $q1['jumlah'] + $q2['total'];
              echo "<h4><b>$qty</b> unit</h4>";
              ?>
            </td>
          </tr>
        </table>

        <!-- TOGGLE DETAILS -->
        <span id="show" style="text-decoration: underline"><a href="#" style="width: 100px;">Show details</a></span>
        <div id="info" style="display:none; margin-left:7em">
          <table border='1' width='55%'>
            <tr>
              <th>&nbsp;</th>
              <td align='center'>
                <h4>RMA#</h4>
              </td>
              <td align='center'>
                <h4>QTY</h4>
              </td>
              <td align='center'>
                <h4>Complete</h4>
              </td>
              <td align='center'>
                <h4>Card Repair</h4>
              </td>
            </tr>
            <?php
            function getValue($sql)
            {
              global $conn;
              return mysqli_fetch_assoc(mysqli_query($conn, $sql));
            }

            function sumCCR($field, $model)
            {
              global $conn;
              $q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM($field) AS total FROM tb_ccr WHERE model='$model'"));
              return $q['total'] ?? 0;
            }
            ?>
            <tr>
              <td align='center'>RMA TERMINAL</td>
              <td align='center'><?= getValue("SELECT COUNT(DISTINCT RMA_nr) AS jumlah FROM tb_cust")['jumlah'] ?></td>
              <td align='center'><?= getValue("SELECT COUNT(*) AS jumlah FROM tb_cust")['jumlah'] ?></td>
              <td align='center'><?= getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='complete'")['jumlah'] ?></td>
              <td align='center'><a href='details.php'><?= getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Card'")['jumlah'] ?></a></td>
            </tr>
            <tr>
              <td align='center'>CCR</td>
              <td align='center'><?= getValue("SELECT COUNT(DISTINCT rma_no) AS jumlah1 FROM tb_ccr WHERE model='CCR Card'")['jumlah1'] ?></td>
              <td align='center'><?= sumCCR('qty_receive', 'CCR Card') ?></td>
              <td align='center'><?= sumCCR('Complete', 'CCR Card') ?></td>
              <td align='center'><?= sumCCR('repair', 'CCR Card') ?></td>
            </tr>
            <tr>
              <td align='center'>PCBA</td>
              <td align='center'><?= getValue("SELECT COUNT(DISTINCT rma_no) AS jumlah1 FROM tb_ccr WHERE model='PCBA_YOMANI MAIN'")['jumlah1'] ?></td>
              <td align='center'><?= sumCCR('qty_receive', 'PCBA_YOMANI MAIN') ?></td>
              <td align='center'><?= sumCCR('Complete', 'PCBA_YOMANI MAIN') ?></td>
              <td align='center'><?= sumCCR('repair', 'PCBA_YOMANI MAIN') ?></td>
            </tr>
          </table>
        </div>

        <!-- STATUS ICONS & COUNT -->
        <hr>
        <table class="datatable">
          <tr>
            <td align="left">
              <table border='0' width='95%'>
                <tr>
                  <?php
                  $statuses = [
                    "Pending Disposition" => "hold.png",
                    "Repair Card" => "repair_card.png",
                    "Repair Terminal" => "repair_terminal.png",
                    "Functional Test" => "funcional.png",
                    "Keyloading" => "keyload.png",
                    "Pending Shipment" => "pending_shipment.png",
                    "Complete" => "complete.png"
                  ];
                  foreach ($statuses as $status => $img) {
                    echo "<td align='left'><img src='validation/$img' width='100%'></td>";
                  }
                  ?>
                </tr>
                <tr>
                  <?php foreach ($statuses as $s => $_) echo "<td align='center'><h4>Qty:<h4></td>"; ?>
                </tr>
                <tr>
                  <td align='center'>
                    <?php
                    $sql = "SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Pending Disposition' OR status='OnHold'";
                    echo "<h4>" . getValue($sql)['jumlah'] . "</h4><a href='../testing.php'>";
                    ?>
                  </td>
                  <td align='center'>
                    <?php
                    $r1 = getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Card'");
                    $r2 = getValue("SELECT SUM(qty_receive - complete) AS total FROM tb_ccr");
                    echo "<h4>" . ($r1['jumlah'] + $r2['total']) . "</h4>";
                    ?>
                  </td>
                  <td align='center'><?= "<h4>" . getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Terminal'")['jumlah'] . "</h4><a href='../testing.php'>" ?></td>
                  <td align='center'><?= "<h4>" . getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Functional Test'")['jumlah'] . "</h4><a href='../testing.php'>" ?></td>
                  <td align='center'><?= "<h4>" . getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Keyloading'")['jumlah'] . "</h4><a href='../testing.php'>" ?></td>
                  <td align='center'><?= "<h4>" . getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Pending Shipment'")['jumlah'] . "</h4><a href='../testing.php'>" ?></td>
                  <td align='center'>
                    <?php
                    $c1 = getValue("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Complete'")['jumlah'];
                    $c2 = getValue("SELECT SUM(complete) AS total FROM tb_ccr")['total'];
                    echo "<h4>" . ($c1 + $c2) . "</h4>";
                    ?>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td align="center">
              <?php
              // Dummy pengecekan data
              $check = mysqli_query($conn, "SELECT * FROM tb_cust");
              if (mysqli_num_rows($check) == 0) {
                echo "<blink><font color=red size=80><blink>NO RUNNING!</blink></font>";
              }
              ?>
            </td>
          </tr>
        </table>

        <br>
        <hr>
        <!-- Pie chart -->
        <table border="0" width='100%'>
          <tr>
            <td><?php include "piegraph.php" ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <footer class="text-center">
    <p>&copy; 2025 TEC INDONESIA</p>
  </footer>
</body>

</html>