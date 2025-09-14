<?php
// koneksi menggunakan mysqli
include "../koneksi.php"; // pastikan file ini menggunakan mysqli
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>E-RMA : TRACEABILITY - BY RMA NO.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="tabel.css">
    <script src="../js/jquery.min.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        .row.content { height: auto; }
        .sidenav {
            background-color: #f1f1f1;
            height: 100%;
        }
        footer {
            background-color: #ff3333;
            color: white;
            padding: 15px;
        }
        table.center {
            width: 70%;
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
      <h3 class="text-center">TIE RMA<br>MONITORING STATUS</h3>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">HOME</a></li>
        <li><a href="index.php">RMA INGENICO</a></li>
        <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="common.php">COMMON RMA</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
        <li><a href="byrma.php"><strong>>>BY RMA NO</strong></a></li>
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
      <h2><strong>RMA</strong> <img src="../img/ingenico.png" width="130" height="60"></h2>
      <hr>
      <h5><strong><u>Traceability RMA Data</u></strong></h5>

      <form action="byrma.php" method="post">
        <table>
          <tr>
            <td width="111">By RMA NO</td>
            <td><input type="text" size="30" name="RMA_nr" required></td>
            <td><input type="submit" value="Show Data" name="cari" class="btn btn-primary"></td>
          </tr>
        </table>
      </form>
      <br>

<?php
if (isset($_POST['cari'])) {
    $RMA_nr = trim($_POST['RMA_nr']);
    $RMA_nr_safe = mysqli_real_escape_string($conn, $RMA_nr);

    echo "<h4>RMA No: <strong>" . htmlspecialchars($RMA_nr) . "</strong></h4>";

    $query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE RMA_nr LIKE '%$RMA_nr_safe%'");
    $total = mysqli_num_rows($query);
    if ($total > 0) {
        echo "<h4>Total Qty RMA = $total Unit</h4><hr>";
    } else {
        echo "<h4 class='text-danger'>No data found!</h4><hr>";
    }

    // Contoh ambil satu status
    $statuses = [
        "Pending Disposition", "Repair Card", "Repair Terminal",
        "Functional Test", "Keyloading", "Pending Shipment", "Complete"
    ];
    echo "<table class='table table-bordered text-center'><tr>";
    foreach ($statuses as $status) {
        $sql = "SELECT COUNT(*) AS jumlah FROM tb_cust WHERE RMA_nr LIKE '%$RMA_nr_safe%' AND status = '$status'";
        $res = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($res);
        $count = $row['jumlah'];
        echo "<td>
                <img src='validation/" . strtolower(str_replace(' ', '_', $status)) . ".png' width='60'><br>
                <strong>$status</strong><br>
                Qty: $count<br>
                <a href='../testing.php'><img src='../picture/button_detail.png' width='80'></a>
              </td>";
    }
    echo "</tr></table>";
}
?>
    </div>
  </div>
</div>
<footer class="container-fluid text-center">
  <p>&copy; 2025 TEC INDONESIA</p>
</footer>
</body>
</html>
