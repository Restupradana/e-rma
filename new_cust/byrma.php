<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>E-RMA : TRACEABILITY - BY RMA NO.</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }

    .card-status {
      transition: transform 0.3s ease;
      border-left: 5px solid #0d6efd;
    }

    .card-status:hover {
      transform: translateY(-3px);
    }

    footer {
      background-color: #dc3545;
      color: white;
      padding: 15px;
      text-align: center;
    }

    .header-title {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .header-title img {
      height: 50px;
    }

    .form-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .status-icon {
      font-size: 2rem;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row content">
      <?php
      $current_page = basename(__FILE__);
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <main class="col-md-9">
        <div class="p-4">
          <div class="header-title mb-4">
            <h2 class="fw-bold">Traceability by RMA No</h2>
            <img src="../img/ingenico.png" alt="Logo">
          </div>

          <div class="form-card mb-4">
            <form method="POST" action="">
              <div class="row g-3 align-items-center">
                <div class="col-md-3">
                  <label for="rma" class="form-label"><strong>Enter RMA No</strong></label>
                </div>
                <div class="col-md-6">
                  <input type="text" class="form-control" id="rma" name="RMA_nr" placeholder="e.g. RMA2025XXX" required>
                </div>
                <div class="col-md-3">
                  <button type="submit" class="btn btn-primary w-100" name="cari">🔍 Show Data</button>
                </div>
              </div>
            </form>
          </div>

          <?php
          if (isset($_POST['cari'])) {
            $RMA_nr = trim($_POST['RMA_nr']);
            $RMA_nr_safe = mysqli_real_escape_string($conn, $RMA_nr);

            echo "<h5 class='mb-2'>🔎 Searching for RMA No: <span class='text-primary fw-semibold'>" . htmlspecialchars($RMA_nr) . "</span></h5>";

            $query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE RMA_nr LIKE '%$RMA_nr_safe%'");
            $total = mysqli_num_rows($query);

            if ($total > 0) {
              echo "<div class='mb-4'><span class='badge bg-success fs-6'>Total Qty RMA: $total Unit</span></div>";
            } else {
              echo "<div class='alert alert-danger'>❌ No data found for RMA No: <strong>" . htmlspecialchars($RMA_nr) . "</strong></div>";
            }

            $statuses = [
              "Pending Disposition" => "bi-clock text-secondary",
              "Repair Card" => "bi-wrench-adjustable text-warning",
              "Repair Terminal" => "bi-tools text-warning",
              "Functional Test" => "bi-clipboard-check text-info",
              "Keyloading" => "bi-key text-dark",
              "Pending Shipment" => "bi-truck text-primary",
              "Complete" => "bi-check-circle-fill text-success"
            ];

            echo "<div class='row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4'>";
            foreach ($statuses as $status => $iconClass) {
              $sql = "SELECT COUNT(*) AS jumlah FROM tb_cust WHERE RMA_nr LIKE '%$RMA_nr_safe%' AND status = '$status'";
              $res = mysqli_query($conn, $sql);
              $row = mysqli_fetch_assoc($res);
              $count = $row['jumlah'];

              echo "<div class='col'>
                                    <div class='card h-100 text-center card-status shadow-sm'>
                                        <div class='card-body'>
                                            <i class='bi $iconClass status-icon'></i>
                                            <h6 class='card-title fw-bold mt-2'>$status</h6>
                                            <p class='card-text'>Qty: <strong>$count</strong></p>
                                            <a href='../testing.php'>
                                                <button class='btn btn-outline-primary btn-sm'>Detail</button>
                                            </a>
                                        </div>
                                    </div>
                                  </div>";
            }
            echo "</div>";
          }
          ?>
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