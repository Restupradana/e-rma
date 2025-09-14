<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>E-RMA : RMA PCBA CARD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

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
    <div class="row content">
      <?php
      $current_page = basename(__FILE__);
      include 'sidebar.php';
      ?>

      <main class="col-md-9">
        <div class="p-4">
          <div class="header-title">
            <h1>FRU RMA PCBA CARD <img src="../img/ingenico.png" width="100"></h1>
          </div>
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