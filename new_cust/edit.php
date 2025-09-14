<?php
include "koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE id = $id");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data RMA</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #333;
            overflow: hidden;
            padding: 12px 20px;
        }

        .navbar a {
            float: left;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            font-weight: bold;
        }

        .navbar a:hover {
            background-color: red;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 25px 30px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1;
            min-width: 250px;
            margin-right: 20px;
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .radio-group {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }

        .radio-group label {
            display: block;
            margin-bottom: 6px;
        }

        .form-actions {
            text-align: right;
            margin-top: 20px;
        }

        .form-actions input[type="submit"] {
            padding: 10px 20px;
            background: #28a745;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .form-actions input[type="submit"]:hover {
            background-color: #218838;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }

            .form-group {
                margin-right: 0;
            }
        }
    </style>
    <style>
        body {
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #333;
        }

        li {
            float: left;
        }

        li a,
        .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover,
        .dropdown:hover .dropbtn {
            background-color: red;
        }

        li.dropdown {
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
            width: 70%;
        }

        th,
        td {
            padding: 8px;
            font-size: 90%;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2
        }

        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>
    <br>
    <div class="navbar">
        <a href="index.php">🏠 HOME</a>
        <a href="javascript:history.back()">🔙 BACK</a>
    </div>

    <div class="container">
        <h2>Update Data RMA</h2>
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>SN</label>
                    <input type="text" name="SN" value="<?= $row['SN'] ?>" readonly>
                </div>
                <div class="form-group">
                    <label>MAC Address</label>
                    <input type="text" name="MAC_address" value="<?= $row['MAC_address'] ?>" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Generic Article Number</label>
                    <input type="text" name="Generic_article_nr" value="<?= $row['Generic_article_nr'] ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Manufacturer Part Number</label>
                    <input type="text" name="Manufacturer_part_number" value="<?= $row['Manufacturer_part_number'] ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Verification RMA</label>
                    <input type="text" name="verification_rma" value="<?= $row['verification_rma'] ?>">
                </div>
                <div class="form-group">
                    <label>Verification Mainline</label>
                    <input type="text" name="verification_ml" value="<?= $row['verification_ml'] ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>SN Main Card</label>
                    <input type="text" name="sn_maincard" value="<?= $row['sn_maincard'] ?>">
                </div>
                <div class="form-group">
                    <label>Factory Test 2 Results</label>
                    <input type="text" name="Factory_test_to_results" value="<?= $row['Factory_test_to_results'] ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                    <?php
                    $statuses = [
                        "Functional Test",
                        "Repair Terminal",
                        "Repair Card",
                        "Keyloading",
                        "Shipment",
                        "Complete",
                        "OnHold"
                    ];
                    foreach ($statuses as $i => $status) {
                        $checked = (isset($row['status']) && $row['status'] === $status) ? "checked" : "";
                        echo "<label><input type='radio' name='status' value='$status' $checked> Pending $status</label>";
                    }
                    ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>FCT Defect</label>
                    <input type="text" name="fct_defect" value="<?= $row['fct_defect'] ?>">
                </div>
                <div class="form-group">
                    <label>Other Tests</label>
                    <input type="text" name="Other_tests" value="<?= $row['Other_tests'] ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Repair Change Mainline</label>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <input type="text" name="repair_<?= $i ?>" value="<?= $row["repair_$i"] ?>" placeholder="Repair <?= $i ?>">
                <?php endfor; ?>
            </div>

            <div class="form-group">
                <label>PCBA Test Results</label>
                <input type="text" name="PCBA_test_results" value="<?= $row['PCBA_test_results'] ?>">
            </div>

            <div class="form-group">
                <label>Repair Change PCB</label>
                <?php for ($i = 6; $i <= 10; $i++): ?>
                    <input type="text" name="repair_<?= $i ?>" value="<?= $row["repair_$i"] ?>" placeholder="Repair <?= $i ?>">
                <?php endfor; ?>
            </div>

            <div class="form-group">
                <label>Repair Actions Done</label>
                <textarea name="Repair_actions_done" rows="4"><?= $row['Repair_actions_done'] ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Hacking Inspected</label>
                    <input type="text" name="Hacking_inspected" value="<?= $row['Hacking_inspected'] ?>">
                </div>
                <div class="form-group">
                    <label>Reception Date</label>
                    <input type="text" name="Reception_date" value="<?= $row['Reception_date'] ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Communication of the RMA Report to WL</label>
                <input type="text" name="Communication_of_the_RMA_report_to_WL" value="<?= $row['Communication_of_the_RMA_report_to_WL'] ?>">
            </div>

            <div class="form-group">
                <label>Comments Manufacturer</label>
                <textarea name="Comments_manufacturer" rows="4"><?= $row['Comments_manufacturer'] ?></textarea>
            </div>

            <div class="form-actions">
                <input type="submit" value="💾 Simpan">
            </div>
        </form>
    </div>

</body>

</html>