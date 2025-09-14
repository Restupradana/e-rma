<?php
session_start();
include "../koneksi.php";

function countDistinct($conn, $sql) {
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($res);
    return $row[0] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-RMA : TRACEABILITY - BASED ON PERIOD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; }
    main { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
    h2 img { vertical-align: middle; margin-left: 10px; }
    .section-title { margin: 40px 0 20px; }
    #info { display: none; animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .table thead th { background-color: #343a40; color: #fff; }
    .table td, .table th { text-align: center; vertical-align: middle; }
    .btn-toggle { font-weight: 500; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <?php
    $current_page = basename(__FILE__);
    include 'sidebar.php';
    ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h2><strong>RMA TRACEABILITY</strong><img src="../img/ingenico.png" width="130" height="50" alt="Logo"></h2>
      <h4 class="mb-3 fw-semibold text-secondary">Filter By Period</h4>

      <form class="row g-3 mb-4" method="POST" action="">
        <div class="col-md-3">
          <label class="form-label">Start Date</label>
          <input type="date" class="form-control" name="tanggal_awal" value="<?= htmlspecialchars($_POST['tanggal_awal'] ?? '') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">End Date</label>
          <input type="date" class="form-control" name="tanggal_akhir" value="<?= htmlspecialchars($_POST['tanggal_akhir'] ?? '') ?>" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="submit" name="cari" class="btn btn-primary w-100">🔍 Show Data</button>
        </div>
      </form>

      <?php if (isset($_POST['cari'])):
        $tanggal_awal = mysqli_real_escape_string($conn, $_POST['tanggal_awal']);
        $tanggal_akhir = mysqli_real_escape_string($conn, $_POST['tanggal_akhir']);

        $_SESSION['tanggal_awal'] = $tanggal_awal;
        $_SESSION['tanggal_akhir'] = $tanggal_akhir;

        $jumlah_rma_cust = countDistinct($conn,
          "SELECT COUNT(DISTINCT RMA_nr) FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $jumlah_rma_ccr = countDistinct($conn,
          "SELECT COUNT(DISTINCT rma_no) FROM tb_ccr WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $total_rma = $jumlah_rma_cust + $jumlah_rma_ccr;

        $qty_cust = mysqli_num_rows(mysqli_query($conn,
          "SELECT * FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'"));
        $qty_ccr = mysqli_fetch_assoc(mysqli_query($conn,
          "SELECT COALESCE(SUM(qty_receive),0) as total FROM tb_ccr WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'"))['total'];
        $total_qty = $qty_cust + (int)$qty_ccr;
      ?>
      <div class="mb-4">
        <h5>Showing data from <strong class="text-primary"><?= htmlspecialchars($tanggal_awal) ?></strong> to
          <strong class="text-primary"><?= htmlspecialchars($tanggal_akhir) ?></strong></h5>
        <p>Total RMA: <span class="badge bg-primary"><?= $total_rma ?></span> &nbsp; | &nbsp; Total Qty:
          <span class="badge bg-success"><?= $total_qty ?> Unit</span></p>
      </div>

      <button id="show" class="btn btn-outline-dark mb-3 btn-toggle">🔽 Show Details</button>
      <div id="info">

        <div class="section-title">
          <h5 class="text-dark">📦 Data from <code>tb_cust</code></h5>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th>#</th><th>RMA No</th><th>Date</th><th>Cust Code</th><th>Qty</th><th>Status</th><th>Desc</th></tr>
            </thead>
            <tbody>
              <?php
              $no=1;
              $qc = mysqli_query($conn, "SELECT * FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tanggal");
              while ($r = mysqli_fetch_assoc($qc)):
              ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($r['RMA_nr']) ?></td>
                  <td><?= htmlspecialchars($r['tanggal']) ?></td>
                  <td><?= htmlspecialchars($r['cust_code'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['qty'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['status'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['desc1'] ?? '') ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <div class="section-title">
          <h5 class="text-dark">📦 Data from <code>tb_ccr</code></h5>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th>#</th><th>RMA No</th><th>Date</th><th>Model</th><th>Part No</th><th>Qty Receive</th><th>Status</th><th>Remark</th></tr>
            </thead>
            <tbody>
              <?php
              $no=1;
              $qc2 = mysqli_query($conn, "SELECT * FROM tb_ccr WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tanggal");
              while ($r2 = mysqli_fetch_assoc($qc2)):
              ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($r2['rma_no']) ?></td>
                  <td><?= htmlspecialchars($r2['tanggal']) ?></td>
                  <td><?= htmlspecialchars($r2['model'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r2['part_no'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r2['qty_receive'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r2['status'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r2['remark'] ?? '') ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div> <!-- #info -->
      <?php endif; ?>
    </main>
  </div>
</div>

<?php include "footer.php"; ?>

<script>
  document.getElementById("show")?.addEventListener("click", function(e) {
    e.preventDefault();
    const info = document.getElementById("info");
    const shown = info.style.display === "block";
    info.style.display = shown ? "none" : "block";
    this.textContent = shown ? "🔽 Show Details" : "🔼 Hide Details";
  });
</script>
</body>
</html>
