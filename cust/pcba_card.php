<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-RMA : RMA PCBA CARD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidenav {
      background-color: #fff;
      border-right: 1px solid #dee2e6;
      height: 100vh;
      padding: 20px;
    }
    .sidenav h3 {
      font-size: 1.4rem;
      margin-bottom: 20px;
    }
    .nav-link {
      color: #495057;
    }
    .nav-link.active, .nav-link:hover {
      background-color: #0d6efd;
      color: #fff !important;
    }
    footer {
      background-color: #0d6efd;
      color: white;
      padding: 15px;
      position: relative;
      bottom: 0;
      width: 100%;
    }
    .status-card {
      width: 200px;
      height: 130px;
      color: white;
      text-align: center;
      padding: 20px;
      border-radius: 12px;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 sidenav">
      <h3 class="text-center">TIE RMA<br>MONITORING STATUS</h3>

      <!-- Menu Sections -->
      <div class="list-group mb-3">
        <span class="fw-bold text-muted">Navigation</span>
        <a href="#" class="list-group-item list-group-item-action active">HOME</a>
        <a href="index.php" class="list-group-item list-group-item-action">RMA INGENICO</a>
        <a href="pcba_card.php" class="list-group-item list-group-item-action">
          <strong>&gt;&gt; FRU RMA PCBA CARD</strong>
          <img src="../img/ingenico.png" width="80" class="float-end">
        </a>
        <a href="common.php" class="list-group-item list-group-item-action">COMMON RMA</a>
      </div>

      <div class="list-group mb-3">
        <span class="fw-bold text-muted">Traceability</span>
        <a href="byrma.php" class="list-group-item list-group-item-action">BY RMA NO</a>
        <a href="byperiod.php" class="list-group-item list-group-item-action">BASED ON PERIOD</a>
      </div>

      <div class="list-group mb-3">
        <span class="fw-bold text-muted">Upload</span>
        <a href="yomani1.php" class="list-group-item list-group-item-action">RMA INGENICO</a>
        <a href="uploadccr.php" class="list-group-item list-group-item-action">FRU RMA PCBA CARD</a>
        <a href="rma_common.php" class="list-group-item list-group-item-action">COMMON RMA</a>
      </div>

      <div class="list-group">
        <span class="fw-bold text-muted">Reports</span>
        <a href="yom_rpt1.php" class="list-group-item list-group-item-action">RMA INGENICO</a>
        <a href="rma_rpt2.php" class="list-group-item list-group-item-action">FRU PCBA CARD</a>
        <a href="rma_rpt1.php" class="list-group-item list-group-item-action">COMMON RMA</a>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 p-4">
      <h3 class="mb-3">FRU RMA PCBA CARD <img src="../img/ingenico.png" width="100"></h3>
      <hr>

      <h5><u>Status</u></h5>
      <table class="table table-bordered w-50">
        <tbody>
          <tr>
            <td><i class="bi bi-box"></i> Total RMA#</td>
            <td>:</td>
            <td><strong>
              <?php
                $result = mysqli_query($conn, "SELECT COUNT(DISTINCT job_number) AS jumlah FROM tb_pcba");
                $row = mysqli_fetch_assoc($result);
                echo $row['jumlah'];
              ?>
            </strong></td>
          </tr>
          <tr>
            <td><i class="bi bi-hash"></i> Total RMA Qty</td>
            <td>:</td>
            <td><strong>
              <?php
                $result = mysqli_query($conn, "SELECT COUNT(DISTINCT item_supplier_sn) AS jumlah FROM tb_pcba");
                $row = mysqli_fetch_assoc($result);
                echo "{$row['jumlah']} Unit";
              ?>
            </strong></td>
          </tr>
        </tbody>
      </table>

      <hr>

      <div class="d-flex justify-content-around flex-wrap gap-3 mt-4">
        <div class="status-card bg-danger">
          <?php
            $result = mysqli_query($conn, "SELECT COUNT(DISTINCT item_supplier_sn) AS jumlah FROM tb_pcba WHERE status = 'Open'");
            $row = mysqli_fetch_assoc($result);
            echo "<h4>{$row['jumlah']}</h4><div><a href='details.php' class='text-white text-decoration-none'>OPEN</a></div>";
          ?>
        </div>

        <div class="status-card bg-warning text-dark">
          <?php
            $result = mysqli_query($conn, "SELECT COUNT(DISTINCT item_supplier_sn) AS jumlah FROM tb_pcba WHERE status != 'Complete'");
            $row = mysqli_fetch_assoc($result);
            echo "<h4>{$row['jumlah']}</h4><div>PENDING REPORT</div>";
          ?>
        </div>

        <div class="status-card bg-success">
          <?php
            $result = mysqli_query($conn, "SELECT COUNT(DISTINCT item_supplier_sn) AS jumlah FROM tb_pcba WHERE status = 'Complete'");
            $row = mysqli_fetch_assoc($result);
            echo "<h4>{$row['jumlah']}</h4><div>CLOSED</div>";
          ?>
        </div>
      </div>
    </main>
  </div>
</div>

<footer class="text-center">
  <p>&copy; 2025 TEC INDONESIA</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
