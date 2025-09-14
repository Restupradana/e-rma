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
    <title>E-RMA : RMA COMMON</title>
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
            <?php
            $current_page = basename(__FILE__);
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <main class="col-md-9">
                <div class="p-4">
                    <h3 class="fw-bold mb-3">COMMON RMA STATUS</h3>
                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Total RMA#: <span class="badge bg-primary"><?= countQuery("SELECT COUNT(DISTINCT RMA_No) AS jumlah FROM tb_all_rma", $conn); ?></span></h5>
                        </div>
                        <div class="col-md-6">
                            <h5>Total Qty: <span class="badge bg-success"><?= countQuery("SELECT COUNT(DISTINCT Machine_sn) AS jumlah FROM tb_all_rma", $conn); ?> Unit</span></h5>
                        </div>
                    </div>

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
                                            $query = "SELECT COUNT(*) AS jumlah FROM tb_all_rma WHERE defect_cat = '$label'";
                                            if ($label === 'Missort') {
                                                echo '<a href="index.php?page=view" class="text-white">' . countQuery($query, $conn) . '</a>';
                                            } else {
                                                echo countQuery($query, $conn);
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