<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>E-RMA : Upload Data Customer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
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

    footer {
      background-color: #dc3545;
      color: white;
      padding: 15px;
      text-align: center;
    }

    fieldset {
      border: 1px solid #ccc;
      padding: 20px;
      background-color: white;
      border-radius: 8px;
    }

    .card-custom {
      background-color: #ffffff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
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
          <div class="header-title mb-4">
            <h1>UPLOAD DATA FROM CUSTOMER</h1>
            <small>Excel Upload for RMA</small>
          </div>

          <div class="card-custom">
            <?php
            if (isset($_POST['upload'])) {
              include "upload.php";
            } elseif (isset($_POST['truncate'])) {
              // Proses truncate
              $truncate = mysqli_query($conn, "TRUNCATE TABLE tb_cust");
              if ($truncate) {
                echo "<div class='alert alert-success'>Data berhasil dihapus (truncate). <a href='yomani1.php'>Refresh</a></div>";
              } else {
                echo "<div class='alert alert-danger'>Gagal menghapus data. <a href='yomani1.php'>Coba Lagi</a></div>";
              }
            } else {
            ?>
              <form method="post" enctype="multipart/form-data" action="yomani1.php">
                <div class="mb-3">
                  <label class="form-label">Browse Excel File (.xls / .xlsx):</label>
                  <input class="form-control" type="file" name="userfile" accept=".xls,.xlsx" required>
                </div>

                <div class="mb-3">
                  <input type="submit" name="upload" value="Upload" class="btn btn-primary" onclick="return confirm('Yakin ingin mengupload data ini?')">
                  <!-- <input type="submit" name="truncate" value="Truncate Data" class="btn btn-danger ms-2" onclick="return confirm('Semua data akan dihapus. Lanjutkan?')"> -->
                </div>
              </form>

              <div class="mt-4">
                <p>Lihat hasil data yang di-upload:</p>
                <a href="view_yomani.php" class="btn btn-outline-info">VIEW DATA</a>
              </div>
            <?php } ?>
          </div>
        </div>
      </main>
    </div>
  </div>

  <?php include "footer.php"; ?>
</body>

</html>