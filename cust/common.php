<?php
include "koneksi.php";
function countQuery($sql, $conn) {
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result);
    return $data['jumlah'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-RMA : COMMON RMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .card-status {
            color: white;
            padding: 20px;
            border-radius: 10px;
        }
        footer {
            background-color: #dc3545;
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 sidebar">
            <h4 class="text-center my-3">TIE RMA MONITORING</h4>
            <div class="nav flex-column">
                <a href="#" class="fw-bold">HOME</a>
                <a href="index.php">RMA INGENICO</a>
                <a href="pcba_card.php">FRU PCBA CARD</a>
                <a href="common.php" class="fw-bold">>> COMMON RMA</a>
                <div class="ms-3">
                    <a href="dieb.php">- DIEBOLD</a>
                    <a href="hone.php">- HONEYWELL</a>
                    <a href="fsg.php">- NCR FSG</a>
                    <a href="rsg.php">- NCR RSG</a>
                    <a href="tpt.php">- TGCS TERMINAL</a>
                    <a href="tprint.php">- TGCS PRINTER</a>
                    <a href="ttec.php">- TTEC POS</a>
                </div>
                <hr class="bg-light">
                <a href="#">TRACEABILITY</a>
                <a href="byrma.php">BY RMA NO</a>
                <a href="byperiod.php">BASED ON PERIOD</a>
                <hr class="bg-light">
                <a href="#">UPLOAD CUSTOMER</a>
                <a href="yomani1.php">RMA INGENICO</a>
                <a href="uploadccr.php">FRU PCBA</a>
                <a href="rma_common.php">COMMON RMA</a>
                <hr class="bg-light">
                <a href="#">REPORT</a>
                <a href="yom_rpt1.php">RMA INGENICO</a>
                <a href="rma_rpt2.php">FRU PCBA</a>
                <a href="rma_rpt1.php">COMMON RMA</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9">
            <div class="p-4">
                <h3>COMMON RMA STATUS</h3>
                <hr>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Total RMA#: <span class="badge bg-primary"><?= countQuery("SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma", $conn); ?></span></h5>
                    </div>
                    <div class="col-md-6">
                        <h5>Total Qty: <span class="badge bg-success"><?= countQuery("SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma", $conn); ?> Unit</span></h5>
                    </div>
                </div>

                <!-- Status Cards -->
                <div class="row text-center mb-4">
                    <div class="col-md-4">
                        <div class="card-status bg-danger">
                            <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Open'", $conn); ?></h4>
                            <p><a href="details.php" class="text-white">OPEN</a></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-status bg-warning">
                            <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Pending Report'", $conn); ?></h4>
                            <p>PENDING REPORT</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-status bg-success">
                            <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status = 'Close'", $conn); ?></h4>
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
                    <div class="col-md-4">
                        <div class="card bg-danger text-white mb-3">
                            <div class="card-body">
                                Part Defect: <strong><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = 'Part Defect'", $conn); ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-primary text-white mb-3">
                            <div class="card-body">
                                Component Defective: <strong><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = 'Component Defective'", $conn); ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-dark mb-3">
                            <div class="card-body">
                                Customer Mishandling: <strong><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = 'Customer Mishandling'", $conn); ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white mb-3">
                            <div class="card-body">
                                Unrepairable: <strong><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = 'Unrepairable'", $conn); ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-secondary text-white mb-3">
                            <div class="card-body">
                                Missort: <strong><a href="index.php?page=view" class="text-white"><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = 'Missort'", $conn); ?></a></strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<footer>
    <p>&copy; 2025 TEC INDONESIA</p>
</footer>

</body>
</html>
