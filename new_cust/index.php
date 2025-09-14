<?php
require_once 'koneksi.php';

function getCount($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
    return $data['jumlah'] ?? 0;
}

function getSum($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-RMA : RMA INGENICO</title>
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
        .status-icons img {
            width: 150px;
            height: auto;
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
                    <!-- Header Title -->
                    <div class="header-title">
                        <h1>E-RMA SYSTEM</h1>
                        <small>Ingenico RMA Monitoring Dashboard</small>
                    </div>
                    <!-- Summary -->
                    <h5>Status Summary</h5>
                    <table class="table table-borderless summary-table w-50 mb-4">
                        <tr>
                            <th>Total RMA#</th>
                            <td>
                                <?php
                                $rma_cust = getCount("SELECT COUNT(DISTINCT RMA_nr) AS jumlah FROM tb_cust");
                                $rma_ccr = getCount("SELECT COUNT(DISTINCT rma_no) AS jumlah FROM tb_ccr");
                                echo $rma_cust + $rma_ccr;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Total RMA Qty</th>
                            <td>
                                <?php
                                $qty_cust = getCount("SELECT COUNT(DISTINCT SN) AS jumlah FROM tb_cust");
                                $qty_ccr = getSum("SELECT SUM(qty_receive) AS total FROM tb_ccr");
                                echo ($qty_cust + $qty_ccr) . ' unit';
                                ?>
                            </td>
                        </tr>
                    </table>
                    <!-- Toggle Detail -->
                    <p><a href="#" id="show" class="text-decoration-underline">Show details</a></p>
                    <div id="info" style="display:none;">
                        <table class="table table-bordered w-75">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>RMA#</th>
                                    <th>QTY</th>
                                    <th>Complete</th>
                                    <th>Card Repair</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>RMA TERMINAL</td>
                                    <td><?= getCount("SELECT COUNT(DISTINCT RMA_nr) AS jumlah FROM tb_cust") ?></td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust") ?></td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Complete'") ?></td>
                                    <td><a href="details.php"><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Card'") ?></a></td>
                                </tr>
                                <tr>
                                    <td>CCR</td>
                                    <td><?= getCount("SELECT COUNT(DISTINCT rma_no) AS jumlah FROM tb_ccr WHERE model='CCR Card'") ?></td>
                                    <td><?= getSum("SELECT SUM(qty_receive) AS total FROM tb_ccr WHERE model='CCR Card'") ?></td>
                                    <td><?= getSum("SELECT SUM(complete) AS total FROM tb_ccr WHERE model='CCR Card'") ?></td>
                                    <td><?= getSum("SELECT SUM(repair) AS total FROM tb_ccr WHERE model='CCR Card'") ?></td>
                                </tr>
                                <tr>
                                    <td>PCBA</td>
                                    <td><?= getCount("SELECT COUNT(DISTINCT rma_no) AS jumlah FROM tb_ccr WHERE model='PCBA_YOMANI MAIN'") ?></td>
                                    <td><?= getSum("SELECT SUM(qty_receive) AS total FROM tb_ccr WHERE model='PCBA_YOMANI MAIN'") ?></td>
                                    <td><?= getSum("SELECT SUM(complete) AS total FROM tb_ccr WHERE model='PCBA_YOMANI MAIN'") ?></td>
                                    <td><?= getSum("SELECT SUM(repair) AS total FROM tb_ccr WHERE model='PCBA_YOMANI MAIN'") ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Status Icons -->
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-borderless status-icons text-center">
                            <thead>
                                <tr>
                                    <?php
                                    $statuses = [
                                        "Pending Disposition" => "hold.png",
                                        "Repair Card" => "repair_card.png",
                                        "Repair Terminal" => "repair_terminal.png",
                                        "Functional Test" => "funcional.png",
                                        "Keyloading" => "keyload.png",
                                        "Pending Shipment" => "pending_shipment.png",
                                        "Complete" => "complete.png"
                                    ];
                                    foreach ($statuses as $status => $img) {
                                        echo "<th><img src='validation/$img' alt='$status'></th>";
                                    }
                                    ?>
                                </tr>
                                <tr>
                                    <?php foreach (array_keys($statuses) as $label) echo "<th class='text-center'>$label</th>"; ?>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status IN ('Pending Disposition','OnHold')") ?></td>
                                    <td>
                                        <?php
                                        $repairCard = getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Card'");
                                        $repairCCR = getSum("SELECT SUM(qty_receive - complete) AS total FROM tb_ccr");
                                        echo $repairCard + $repairCCR;
                                        ?>
                                    </td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Repair Terminal'") ?></td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Functional Test'") ?></td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Keyloading'") ?></td>
                                    <td><?= getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Pending Shipment'") ?></td>
                                    <td>
                                        <?php
                                        $completeCust = getCount("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status='Complete'");
                                        $completeCCR = getSum("SELECT SUM(complete) AS total FROM tb_ccr");
                                        echo $completeCust + $completeCCR;
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Cek tidak ada data -->
                    <?php
                    $dataCheck = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_cust"));
                    if ($dataCheck == 0) echo "<h4 class='text-danger text-center'>NO RUNNING!</h4>";
                    ?>
                    <!-- Pie Graph -->
                    <hr />
                    <div class="text-center">
                        <?php include "piegraph.php"; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script>
        document.getElementById("show").addEventListener("click", function(e) {
            e.preventDefault();
            var info = document.getElementById("info");
            info.style.display = info.style.display === "none" ? "block" : "none";
        });
    </script>
</body>
</html>
