<?php
include "koneksi.php";

// Fungsi menghitung jumlah berdasarkan query
function getCount($conn, $query)
{
  $result = $conn->query($query);
  if ($result) {
    $row = $result->fetch_assoc();
    return $row['jumlah'] ?? 0;
  }
  return 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>E-RMA : COMMON RMA - HONEYWELL</title>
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

    .card-status {
      padding: 20px;
      color: white;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .card-status h4 {
      margin-bottom: 5px;
    }
  </style>
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="row content">
      <?php
      $current_page = basename(__FILE__);
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <main class="col-md-9">
        <div class="p-4">
          <h3 class="fw-bold mb-3">RMA <img src="../img/honeywell.png" height="30" alt="Honeywell"> STATUS</h3>
          <hr>

          <!-- Total Info -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h5>Total RMA#: <span class="badge bg-primary">
                  <?= getCount($conn, "SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='Honeywell'"); ?>
                </span></h5>
            </div>
            <div class="col-md-6">
              <h5>Total Qty: <span class="badge bg-success">
                  <?= getCount($conn, "SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='Honeywell'"); ?> Unit
                </span></h5>
            </div>
          </div>

          <!-- Status Cards -->
          <div class="row text-center mb-4">
            <div class="col-md-4">
              <div class="card-status bg-danger">
                <h4><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Open' AND product='Honeywell'"); ?></h4>
                <p>OPEN</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card-status bg-warning">
                <h4><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Pending Report' AND product='Honeywell'"); ?></h4>
                <p>PENDING REPORT</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card-status bg-success">
                <h4><?= getCount($conn, "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Close' AND product='Honeywell'"); ?></h4>
                <p>CLOSED</p>
              </div>
            </div>
          </div>

          <!-- Pie Chart -->
          <div class="text-center mb-4">
            <?php include "piecommon.php"; ?>
          </div>

          <!-- Defect Categories -->
          <h5 class="mt-4">Defect Categories</h5>
          <div class="row text-center">
            <?php
            $categories = [
              ['Part Defect', 'danger'],
              ['Component Defective', 'primary'],
              ['Customer Mishandling', 'info'],
              ['Unrepairable', 'success'],
              ['Missort', 'secondary']
            ];
            foreach ($categories as [$label, $color]) :
            ?>
              <div class="col-md-4">
                <div class="card bg-<?= $color ?> text-white mb-3">
                  <div class="card-body">
                    <?= $label ?>: <strong>
                      <?php
                      $query = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = '$label' AND product='Honeywell'";
                      if ($label === 'Missort') {
                        echo '<a href="index.php?page=view" class="text-white">' . getCount($conn, $query) . '</a>';
                      } else {
                        echo getCount($conn, $query);
                      }
                      ?>
                    </strong>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </main>
    </div>
  </div>

  <?php include "footer.php"; ?>

  <script>
    document.getElementById("show").addEventListener("click", function(e) {
      e.preventDefault();
      var info = document.getElementById("info");
      info.style.display = info.style.display === "none" ? "block" : "none";
    });
  </script>
</body>

</html>