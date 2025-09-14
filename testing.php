<style>
    h2,h3,p { orphans: 3; widows: 3; page-break-after: avoid; }
    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background-color: #333;
    }
    li { float: left; }
    li a, .dropbtn {
        display: inline-block;
        color: white;
        text-align: center;
        padding: 14px 16px;
        text-decoration: none;
    }
    li a:hover, .dropdown:hover .dropbtn { background-color: red; }
    li.dropdown { display: inline-block; }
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
    .dropdown-content a:hover { background-color: #f1f1f1; }
    .dropdown:hover .dropdown-content { display: block; }
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: 6px;
        font-size: 90%;
        border: 1px solid #ddd;
    }
    th {
        background-color: #4CAF50;
        color: white;
    }
    @media screen and (max-width: 767px) {
        .sidenav {
            height: auto;
            padding: 15px;
        }
        .row.content { height: auto; } 
    }
</style>

<h3>Waiting Testing</h3>

<?php
include "koneksi.php"; // Pastikan koneksi menggunakan $conn

$query = mysqli_query($conn, "SELECT * FROM tb_cust WHERE status LIKE 'Repair Card'");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
?>

<table>
<tr>
    <th>No</th>
    <th>SN</th>
    <th>MAC Address</th>
    <th>RMA Counter</th>
    <th>Blue Sticker</th>
    <th>Fault Nr</th>
    <th>Fault Code</th>
    <th>Tamper Msg</th>
    <th>Creation Date</th>    
    <th>Name of Operator</th>
    <th>Comments Personalisation</th>
    <th>GO AWL</th>
    <th>RMA Nr</th>
    <th>Manufacturer Part Number</th>
    <th>PCBA Test Results</th>
    <th>Repair Actions Done</th>
    <th>Reception Date</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td align='center'>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row['SN']) . "</td>";
    echo "<td>" . htmlspecialchars($row['MAC_address']) . "</td>";
    echo "<td align='center'>" . htmlspecialchars($row['RMA_counter']) . "</td>";
    echo "<td align='center'>" . htmlspecialchars($row['Blue_sticker']) . "</td>";
    echo "<td align='center'>" . htmlspecialchars($row['Fault_nr']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Fault_code']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Tamper_msg']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Creation_date']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Name_of_operator']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Comments_personalisation']) . "</td>";
    echo "<td align='center'>" . htmlspecialchars($row['GO_AWL']) . "</td>";
    echo "<td>" . htmlspecialchars($row['RMA_nr']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Manufacturer_part_number']) . "</td>";
    echo "<td align='center'>" . htmlspecialchars($row['PCBA_test_results']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Repair_actions_done']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Reception_date']) . "</td>";
    echo "</tr>";
}
mysqli_close($conn);
?>
</table>
