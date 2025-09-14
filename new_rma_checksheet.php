<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "db_rma");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil daftar model unik
$modelOptions = '';
$resultModels = $conn->query("SELECT DISTINCT UPPER(model_name) AS model_name FROM tb_model_list ORDER BY model_name ASC");
while ($rowModel = $resultModels->fetch_assoc()) {
    $model = htmlspecialchars($rowModel['model_name']);
    $modelOptions .= "<option value='{$model}'>{$model}</option>";
}

// Ambil daftar customer unik
$customerOptions = '';
$resultCustomers = $conn->query("SELECT DISTINCT UPPER(customer_name) AS customer_name FROM tb_customer_list ORDER BY customer_name ASC");
while ($rowCustomer = $resultCustomers->fetch_assoc()) {
    $customer = htmlspecialchars($rowCustomer['customer_name']);
    $customerOptions .= "<option value='{$customer}'>{$customer}</option>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>RMA Checksheet</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #212529;
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            font-weight: 600;
            display: inline-block;
            margin-bottom: 6px;
        }

        #printTime {
            display: none;
            font-size: 11px;
            text-align: left;
            margin: 10px 0 0 10px;
            color: #555;
        }

        .navbar {
            background-color: #333;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
        }

        .navbar li {
            position: relative;
        }

        .navbar li a,
        .navbar .dropbtn {
            display: block;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .navbar li a:hover,
        .navbar .dropdown:hover .dropbtn {
            background-color: #555;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 220px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 99;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
            font-size: 13px;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 30px 20px;
        }

        h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .form-section {
            margin-bottom: 20px;
        }

        form input[type="text"],
        form select {
            padding: 2px 4px;
            font-size: 13px;
            width: 100%;
            margin: 5px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }

        form input[type="text"]:focus,
        form select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        form input[type="submit"] {
            padding: 10px 16px;
            font-size: 13px;
            background-color: #0066cc;
            border: none;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out;
        }

        form input[type="submit"]:hover {
            background-color: #005bb5;
        }

        .model-select-area {
            text-align: center;
            margin: 20px 0;
        }

        .add-model-btn,
        .add-customer-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
        }

        .add-model-btn:hover,
        .add-customer-btn:hover {
            background-color: #218838;
        }

        .print-button {
            text-align: right;
            margin-bottom: 15px;
        }

        .print-button button {
            background-color: #444;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.2s ease-in-out;
        }

        .print-button button:hover {
            background-color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 13px;
        }

        .barcode img {
            width: 120px;
        }

        #displayModel,
        #displayCustomer {
            font-size: 14px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .no-print {
            display: block;
        }

        .footer-code {
            position: fixed;
            bottom: 5mm;
            right: 8mm;
            font-size: 10pt;
            color: #000;
            display: block;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm;
            }

            .form-section,
            .print-button,
            .model-select-area,
            .add-model-btn,
            .add-customer-btn,
            .no-print {
                display: none !important;
            }

            body {
                font-size: 9.6pt;
                /* 20% lebih kecil dari 12pt */
                background-color: white;
                margin: 0;
            }

            h1 {
                font-size: 16pt;
            }

            h2 {
                font-size: 14pt;
            }

            table,
            th,
            td {
                font-size: 10pt;
                padding: 2px 4px;
                border: 1px solid black;
            }

            .barcode img {
                width: 120px;
                max-width: 120px;
            }


            #printTime {
                font-size: 8pt;
                text-align: left;
                margin-bottom: 5px;
            }

            .footer-code {
                font-size: 8pt;
                display: block !important;
            }

            #printReady {
                display: block !important;
            }
        }

        .rma-header {
            background-color: #87CEEB;
            /* sky blue */
            color: white;
            text-align: center;
            padding: 4px;
        }

        /* Pastikan tetap berlaku saat print */
        @media print {
            .rma-header {
                background-color: #87CEEB !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color: white !important;
            }
        }
    </style>

    <script>
        $(document).ready(function() {
            function updateDisplayModel() {
                const selected = $('#modelSelect').val();
                const upperModel = selected.toUpperCase();
                $('#displayModel').text("Product: " + upperModel);
                $('#productNamePrint').text(upperModel);
                $('#modelInTable').text(upperModel);
            }

            function updateCustomerDisplay() {
                const customer = $('#customerSelect').val();
                $('#customerNamePrint').text(customer ? customer : "[not set]");
            }

            $('#modelSelect').on('change', updateDisplayModel);
            $('#customerSelect').on('change', updateCustomerDisplay);

            $('#addModelBtn').on('click', function() {
                const newModel = prompt("Enter new product name:");
                if (newModel) {
                    const upperModel = newModel.trim().toUpperCase();
                    $.post("save_model.php", {
                        model: upperModel
                    }, function(response) {
                        $('#modelSelect').append(`<option value="${upperModel}" selected>${upperModel}</option>`);
                        updateDisplayModel();
                        alert(response);
                    });
                }
            });

            $('#addCustomerBtn').on('click', function() {
                const newCustomer = prompt("Enter new customer name:");
                if (newCustomer) {
                    const upperCustomer = newCustomer.trim().toUpperCase();
                    $.post("save_customer.php", {
                        customer: upperCustomer
                    }, function(response) {
                        $('#customerSelect').append(`<option value="${upperCustomer}" selected>${upperCustomer}</option>`);
                        updateCustomerDisplay();
                        alert(response);
                    });
                }
            });

            $('#printButton').on('click', function() {
                updateDisplayModel();
                updateCustomerDisplay();
                window.print();
            });

            updateDisplayModel();
            updateCustomerDisplay();
        });
    </script>
</head>

<body>

    <div class="no-print">
        <?php include 'header.php'; ?>
    </div>
    <div class="container">
        <div class="form-section">
            <form id="myForm" method="get" action="">
                <label for="q"><strong>Search Machine_SN or RMA_No:</strong></label>
                <input type="text" name="q" id="q" placeholder="e.g., 58-49426552 / 23279" required />
                <input type="submit" value="Search" />
            </form>
        </div>

        <?php
        if (!empty($_GET['q'])) {
            $q = $conn->real_escape_string($_GET['q']);
            $sql = "SELECT * FROM tb_all_rma WHERE Machine_sn LIKE '%$q%' OR RMA_No LIKE '%$q%'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo '<div class="print-button"><button type="button" id="printButton">🖨 Print</button></div>';
                echo '<div id="printReady">';

                while ($row = $result->fetch_assoc()) {
                    $modelUpper = strtoupper($row['Model']);

                    echo '<div style="text-align:center; font-size:8pt; font-weight: bold;">
                        Customer: <span id="customerNamePrint">[not set]</span><br>
                        Product: <span id="productNamePrint">' . $modelUpper . '</span>
                    </div>';

                    echo '
                    <div class="model-select-area">
                        <label><strong>Customer:</strong></label>
                        <select id="customerSelect">
                            <option value="" disabled selected>[Select customer]</option>
                            ' . $customerOptions . '
                        </select>
                        <button type="button" class="add-customer-btn" id="addCustomerBtn">+ Add Customer</button>
                        <br><br>
                        <label><strong>Product:</strong></label>
                        <select id="modelSelect">
                            <option value="' . $modelUpper . '" selected>' . $modelUpper . '</option>
                            ' . str_replace("<option value='{$modelUpper}'>{$modelUpper}</option>", '', $modelOptions) . '
                        </select>
                        <button type="button" class="add-model-btn" id="addModelBtn">+ Add Product</button>
                    </div>';

                    echo '
                    <table>
                    <tr><td colspan="4" style="text-align:center;"><h1>' . $row['id'] . '</h1></td></tr>
                    <tr><td colspan="4" class="rma-header"><h1 style="margin: 0;">RMA CHECKSHEET</h1></td></tr>
                    <tr><th style="font-size:7pt;">RMA No.</th><td colspan="3"><h2 style="text-align:left;">' . $row['RMA_No'] . '</h2></td></tr>
                        <tr><th style="font-size:7pt;">Cust P/N</th><td colspan="3" style="font-size:7pt;">' . $row['Customer_pn'] . '</td></tr>
                        <tr><th style="font-size:7pt;">TEC P/N</th><td colspan="3" style="font-size:7pt;">' . $row['TSE_pn'] . '</td></tr>
                        <tr><th style="font-size:7pt;">Model</th><td colspan="3"style="font-size:7pt;">' . $modelUpper . '</td></tr>
                        <tr><th colspan="4" style="font-size:7pt;">Machine S/N</th></tr>
                            <td colspan="4" class="barcode" style="text-align:center; font-size:7pt;">
                                <img src="barcode/barcode.php?text=' . $row['Machine_sn'] . '" alt="' . $row['Machine_sn'] . '"><br>
                                <strong>' . $row['Machine_sn'] . '</strong>
                            </td>
                        <tr><th colspan="2" style="font-size:7pt;">WEEK CODE</th><td colspan="2" style="font-size:7pt;">' . $row['Weekcode'] . '</td></tr>
                        <tr><th colspan="2" style="font-size:7pt;">Reported Fault</th><td colspan="2" style="font-size:7pt;">' . $row['Reported_Fault'] . '</td></tr>
                        <tr>
                            <td colspan="4" style="padding: 0;">
                                <table style="width: 100%; border-collapse: collapse; margin: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%; font-size: 10pt; text-align: left;"></th>
                                            <th style="width: 55%; font-size: 11pt; text-align: center;">NAME</th>
                                            <th style="width: 40%; font-size: 11pt; text-align: center;">DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td style="font-size: 7pt;">Verification</td><td></td><td></td></tr>
                                        <tr><td style="font-size: 7pt;">Repair</td><td></td><td></td></tr>
                                        <tr><td style="font-size: 7pt;">Online</td><td></td><td></td></tr>
                                        <tr><td style="font-size: 7pt;">Final Visual</td><td></td><td></td></tr>
                                        <tr><td style="font-size: 7pt;">Packing</td><td></td><td></td></tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-size:6pt; padding-top:5px;">
                                <strong>TSCC-Q-10-027/2 (1.1)</strong>
                            </td>
                        </tr>
                    </table>';
                }

                echo '</div>';
            } else {
                echo "<p style='color:red;'>Data not found!</p>";
            }
        }

        $conn->close();
        ?>
    </div>
</body>

</html>