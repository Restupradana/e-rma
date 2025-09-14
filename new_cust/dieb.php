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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }

    .sidebar {
      background: #343a40;
      min-height: 100vh;
      color: white;
    }

    .sidebar a {
      color: white;
      display: block;
      padding: 8px 16px;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    footer {
      background-color: #dc3545;
      color: white;
      padding: 15px;
      text-align: center;
    }

    .summary-table th {
      width: 50%;
    }

    .status-icons th {
      font-size: 0.9rem;
    }

    .header-title {
      background-color: #343a40;
      color: white;
      padding: 20px;
      text-align: center;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .header-title h1 {
      margin: 0;
      font-size: 2rem;
    }

    .header-title small {
      font-size: 1rem;
      color: #adb5bd;
    }
  </style>
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="row content">
      <!-- Sidebar -->
      <?php
      $current_page = basename(__FILE__);
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <main class="col-md-9">
        <div class="p-4">
          <h3 class="fw-bold mb-3">RMA <img src="../img/diebold1.png" height="60"> STATUS</h3>
          <hr>

          <!-- Summary Status -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h5>Total RMA#: <span class="badge bg-primary"><?= $totalRMA['jumlah'] ?></span></h5>
            </div>
            <div class="col-md-6">
              <h5>Total Qty: <span class="badge bg-success"><?= $totalQty['jumlah'] ?> Unit</span></h5>
            </div>
          </div>

          <!-- Status Cards -->
          <div class="row text-center mb-4">
            <div class="col-md-4">
              <div class="card-status bg-danger">
                <h4><?= $statusOpen['jumlah'] ?></h4>
                <p><strong>OPEN</strong></p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card-status bg-warning text-dark">
                <h4><?= $statusPending['jumlah'] ?></h4>
                <p><strong>PENDING REPORT</strong></p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card-status bg-success">
                <h4><?= $statusClosed['jumlah'] ?></h4>
                <p><strong>CLOSED</strong></p>
              </div>
            </div>
          </div>

          <!-- Pie Chart -->
          <div class="text-center mb-4">
            <?php include "piecommon.php"; ?>
          </div>

          <!-- Status Open Table -->
          <h5 class="bg-success text-white p-2 mt-4">STATUS OPEN</h5>

          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-dark text-center">
                <tr>
                  <th>No</th>
                  <th>Date Receive</th>
                  <th>RMA No</th>
                  <th>Machine SN</th>
                  <th>Customer PN</th>
                  <th>Qty</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                while ($row = mysqli_fetch_assoc($queryOpen)): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['RECEIVING_DATE'] ?></td>
                    <td><?= $row['RMA_No'] ?></td>
                    <td><?= $row['Machine_sn'] ?></td>
                    <td><?= $row['Customer_pn'] ?></td>
                    <td><?= $row['Qty'] ?></td>
                    <td><span class="badge bg-danger"><?= $row['status'] ?></span></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <?php include "footer.php"; ?>

  <!-- Optional: JS if needed -->
  <script>
    // Optional script if needed
  </script>
</body>


</html>