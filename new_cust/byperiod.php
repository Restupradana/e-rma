<?php
session_start();
include "../koneksi.php";

function countDistinct($conn, $sql)
{
  $res = mysqli_query($conn, $sql);
  $row = mysqli_fetch_array($res);
  return $row[0] ?? 0;
}

function paginateQuery($conn, $sql, $page, $perPage)
{
  $offset = ($page - 1) * $perPage;
  return mysqli_query($conn, "$sql LIMIT $offset, $perPage");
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
    body { background-color: #f8f9fa; }
    main {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }
    .btn-toggle { font-weight: 500; }
    #info {
      display: none;
      animation: fadeIn .3s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .table thead th { background-color: #343a40; color: #fff; }
    .table td, .table th { text-align: center; vertical-align: middle; }
    .pagination { justify-content: center; }
  </style>
</head>

<body>
<div class="container-fluid">
  <div class="row">
    <?php include 'sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h2><strong>RMA TRACEABILITY</strong> <img src="../img/ingenico.png" width="130" height="50" alt="Logo"></h2>
      <h4 class="mb-3 fw-semibold text-secondary">Filter By Period</h4>

      <form class="row g-3 mb-4" method="GET">
        <div class="col-md-3"><label>Start Date</label><input type="date" class="form-control" name="tanggal_awal" value="<?= htmlspecialchars($_GET['tanggal_awal'] ?? '') ?>" required></div>
        <div class="col-md-3"><label>End Date</label><input type="date" class="form-control" name="tanggal_akhir" value="<?= htmlspecialchars($_GET['tanggal_akhir'] ?? '') ?>" required></div>
        <div class="col-md-3 d-flex align-items-end"><button type="submit" name="cari" class="btn btn-primary w-100">🔍 Show Data</button></div>
      </form>

      <?php
      if (isset($_GET['cari'])):
        $tanggal_awal = mysqli_real_escape_string($conn, $_GET['tanggal_awal']);
        $tanggal_akhir = mysqli_real_escape_string($conn, $_GET['tanggal_akhir']);

        $totalRmaCust = countDistinct($conn, "SELECT COUNT(DISTINCT RMA_nr) FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $totalRmaCcr  = countDistinct($conn, "SELECT COUNT(DISTINCT rma_no) FROM tb_ccr WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $totalRma = $totalRmaCust + $totalRmaCcr;

        $qtyCust = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_cust WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'"));
        $qtyCcr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(qty_receive),0) AS total FROM tb_ccr WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'"))['total'];
        $totalQty = $qtyCust + (int)$qtyCcr;

        echo "<div class='mb-4'><h5>From <strong class='text-primary'>$tanggal_awal</strong> to <strong class='text-primary'>$tanggal_akhir</strong></h5>
        <p>Total RMA: <span class='badge bg-primary'>$totalRma</span> | Total Qty: <span class='badge bg-success'>$totalQty Unit</span></p></div>";
      ?>
        <button id="show" class="btn btn-outline-dark mb-3 btn-toggle">🔽 Show Details</button>
        <div id="info">
          <?php foreach (['tb_cust', 'tb_ccr'] as $tbl):
            $isCust = $tbl === 'tb_cust';
            $title = $isCust ? 'Data from tb_cust' : 'Data from tb_ccr';
            $perPage = 10;
            $pageParam = "{$tbl}_page";
            $page = isset($_GET[$pageParam]) ? max(1, (int)$_GET[$pageParam]) : 1;

            $where = "tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
            $countQuery = mysqli_query($conn, "SELECT COUNT(*) FROM $tbl WHERE $where");
            $totalRows = mysqli_fetch_array($countQuery)[0];
            $totalPages = ceil($totalRows / $perPage);
            $sql = "SELECT * FROM $tbl WHERE $where ORDER BY tanggal";
            $result = paginateQuery($conn, $sql, $page, $perPage);
          ?>
            <div class="section-title">
              <h5>📦 <?= $title ?></h5>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <?php if ($isCust): ?>
                      <th>#</th><th>RMA No</th><th>Date</th><th>Cust Code</th><th>Qty</th><th>Status</th><th>Desc</th>
                    <?php else: ?>
                      <th>#</th><th>RMA No</th><th>Date</th><th>Model</th><th>Part No</th><th>Qty Recv</th><th>Status</th><th>Remark</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = ($page - 1) * $perPage + 1;
                  while ($r = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td><?= $no++ ?></td>
                      <?php if ($isCust): ?>
                        <td><?= htmlspecialchars($r['RMA_nr'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['tanggal'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['cust_code'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['qty'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['status'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['desc1'] ?? '') ?></td>
                      <?php else: ?>
                        <td><?= htmlspecialchars($r['rma_no'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['tanggal'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['model'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['part_no'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['qty_receive'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['status'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['remark'] ?? '') ?></td>
                      <?php endif; ?>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>

            <?php if ($totalPages > 1): ?>
              <?php
              $adjacents = 2;
              $start = max(1, $page - $adjacents);
              $end = min($totalPages, $page + $adjacents);

              echo '<nav><ul class="pagination justify-content-center">';
              if ($page > 1) {
                $first = http_build_query(array_merge($_GET, [$pageParam => 1]));
                $prev = http_build_query(array_merge($_GET, [$pageParam => $page - 1]));
                echo "<li class='page-item'><a class='page-link' href='?$first'>&laquo; First</a></li>";
                echo "<li class='page-item'><a class='page-link' href='?$prev'>&lsaquo; Prev</a></li>";
              }

              for ($i = $start; $i <= $end; $i++) {
                $query = http_build_query(array_merge($_GET, [$pageParam => $i]));
                $active = $i == $page ? "active" : "";
                echo "<li class='page-item $active'><a class='page-link' href='?$query'>$i</a></li>";
              }

              if ($page < $totalPages) {
                $next = http_build_query(array_merge($_GET, [$pageParam => $page + 1]));
                $last = http_build_query(array_merge($_GET, [$pageParam => $totalPages]));
                echo "<li class='page-item'><a class='page-link' href='?$next'>Next &rsaquo;</a></li>";
                echo "<li class='page-item'><a class='page-link' href='?$last'>Last &raquo;</a></li>";
              }
              echo '</ul></nav>';
              ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<?php include "footer.php"; ?>

<script>
  const info = document.getElementById("info");
  const showBtn = document.getElementById("show");

  const urlParams = new URLSearchParams(window.location.search);
  const showDetailNeeded = urlParams.has("cari") || [...urlParams.keys()].some(k => k.endsWith("_page"));

  if (showDetailNeeded && info && showBtn) {
    info.style.display = "block";
    showBtn.textContent = "🔼 Hide Details";
  }

  showBtn?.addEventListener("click", function(e) {
    e.preventDefault();
    const shown = info.style.display === "block";
    info.style.display = shown ? "none" : "block";
    this.textContent = shown ? "🔽 Show Details" : "🔼 Hide Details";
  });
</script>
</body>
</html>
