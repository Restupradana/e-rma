<html>
<head>
	<style>
		body {background-image: url('picture/backgrounds.jpg');
					background-position: center center !important;
					background-repeat: no-repeat !important;
					background-attachment: fixed;}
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

		li a, .dropbtn {
			display: inline-block;
			color: white;
			text-align: center;
			padding: 14px 16px;
			text-decoration: none;
		}

		li a:hover, .dropdown:hover .dropbtn {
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
			box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
			z-index: 1;
		}

		.dropdown-content a {
			color: black;
			padding: 12px 16px;
			text-decoration: none;
			display: block;
			text-align: left;
		}

		.dropdown-content a:hover {background-color: #f1f1f1}

		.dropdown:hover .dropdown-content {
			display: block;
		}

		table {
			border-collapse: collapse;
			width: 70%;
		}

		th, td {
			padding: 8px;
			font-size: 90%;	
		}

		tr:nth-child(even){background-color: #f2f2f2}

		th {
			background-color: #4CAF50;
			color: white;
		}
	</style>	
</head>
<body>
<?php
if (isset($_GET['q']) && $_GET['q']) {
    // Ekspor Excel: header harus di atas sebelum ada HTML
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Report_FRU_RMA_PCBA_CARD_INGENICO.xls");
    
    // Koneksi menggunakan mysqli
    $conn = new mysqli("localhost", "root", "", "db_rma");
    
    // Cek koneksi
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Filter input
    $q = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT * FROM tb_pcbain WHERE RMA_nr LIKE '%$q%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<table border="1">';
        echo '<tr>
                <th>Generic_article_nr</th><th>SN</th><th>MAC_address</th><th>RMA_counter</th>
                <th>Blue_sticker</th><th>Fault_nr</th><th>Fault_code</th><th>Factory_test_results</th>
                <th>Tamper_msg</th><th>Creation_date</th><th>Name_of_operator</th><th>Comments_personalisation</th>
                <th>GO_AWL</th><th>Comment_AWL</th><th>RMA_nr</th><th>Manufacturer_part_number</th>
                <th>Factory_test_2_results</th><th>PCBA_test_results</th><th>Other_tests</th><th>Repair_actions_done</th>
                <th>Hacking_inspected</th><th>Reception_date</th><th>Weekcode</th>
                <th>Communication_of_the_RMA_report_to_WL</th><th>Warranty</th><th>Comments_manufacturer</th>
              </tr>';
        
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . strtoupper($row['Generic_article_nr']) . '</td>';
            echo '<td>' . $row['SN'] . '</td>';
            echo '<td>' . $row['MAC_address'] . '</td>';
            echo '<td>' . $row['RMA_counter'] . '</td>';
            echo '<td>' . $row['Blue_sticker'] . '</td>';
            echo '<td>' . $row['Fault_nr'] . '</td>';
            echo '<td>' . $row['Fault_code'] . '</td>';
            echo '<td>' . $row['Factory_test_results'] . '</td>';
            echo '<td>' . $row['Tamper_msg'] . '</td>';
            echo '<td>' . $row['Creation_date'] . '</td>';
            echo '<td>' . $row['Name_of_operator'] . '</td>';
            echo '<td>' . $row['Comments_personalisation'] . '</td>';
            echo '<td>' . $row['GO_AWL'] . '</td>';
            echo '<td>' . $row['Comment_AWL'] . '</td>';
            echo '<td>' . $row['RMA_nr'] . '</td>';
            echo '<td>' . strtoupper($row['Manufacturer_part_number']) . '</td>';

            echo '<td>';
            for ($i = 1; $i <= 6; $i++) {
                echo $row["XJTAG1val$i"] . "<br style='mso-data-placement:same-cell;' />";
            }
            echo '</td>';

            echo '<td>' . $row['PCBA_test_results'] . '</td>';
            echo '<td>' . $row['Battery_voltage'] . ' Volt</td>';

            echo '<td>';
            for ($i = 1; $i <= 6; $i++) {
                echo $row["repair_$i"] . "<br style='mso-data-placement:same-cell;' />";
            }
            echo '</td>';

            echo '<td>' . $row['Hacking_inspected'] . '</td>';
            echo '<td>' . $row['Reception_date'] . '</td>';
            echo '<td>' . $row['Week_Code'] . '</td>';
            echo '<td>' . $row['Communication_of_the_RMA_report_to_WL'] . '</td>';
            echo '<td>' . $row['warranty'] . '</td>';
            echo '<td>' . $row['Comments_manufacturer'] . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo 'Data not found!';
    }

    $conn->close();
    exit;
}
?>

</body>
</html>