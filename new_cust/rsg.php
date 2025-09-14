<?php
include "koneksi.php";

// Fungsi hitung jumlah berdasarkan query
function countQuery($sql, $conn)
{
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result);
    return $data['jumlah'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>E-RMA : COMMON RMA - NCR RSG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-status {
            padding: 20px;
            color: white;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        footer {
            background-color: #dc3545;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .table thead th {
            text-align: center;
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
                    <h3 class="fw-bold mb-3"><img src="../img/ncr1.png" height="30"> NCR RSG STATUS</h3>
                    <hr>

                    <!-- STATUS SUMMARY -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Total RMA#: <span class="badge bg-primary">
                                <?= countQuery("SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma WHERE product='NCR RSG'", $conn); ?>
                            </span></h5>
                        </div>
                        <div class="col-md-6">
                            <h5>Total Qty: <span class="badge bg-success">
                                <?= countQuery("SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma WHERE product='NCR RSG'", $conn); ?> Unit
                            </span></h5>
                        </div>
                    </div>

                    <!-- STATUS COUNTERS -->
                    <div class="row text-center mb-4">
                        <div class="col-md-4">
                            <div class="card-status bg-danger">
                                <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Open' AND product='NCR RSG'", $conn); ?></h4>
                                <p>OPEN</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-status bg-warning">
                                <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Pending Report' AND product='NCR RSG'", $conn); ?></h4>
                                <p>PENDING REPORT</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-status bg-success">
                                <h4><?= countQuery("SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE status='Close' AND product='NCR RSG'", $conn); ?></h4>
                                <p>CLOSED</p>
                            </div>
                        </div>
                    </div>

                    <!-- PIE CHART -->
                    <div class="text-center mb-4">
                        <?php include "piecommon.php"; ?>
                    </div>

                    <!-- DETAIL TABLE -->
                    <h5 class="mt-4"><u>Detail Data Status OPEN</u></h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm align-middle text-center">
                            <thead class="table-dark">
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
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM tb_all_rma WHERE status='OPEN' AND product='NCR RSG'");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    echo "<tr>
                                        <td>{$no}</td>
                                        <td>{$row['RECEIVING_DATE']}</td>
                                        <td>{$row['RMA_No']}</td>
                                        <td>{$row['Machine_sn']}</td>
                                        <td>{$row['Customer_pn']}</td>
                                        <td>{$row['Qty']}</td>
                                        <td><span class='badge bg-danger'>{$row['status']}</span></td>
                                    </tr>";
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>

</html>
