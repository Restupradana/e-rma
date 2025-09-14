<?php
include "koneksi.php"; // Pastikan koneksi mysqli di sini menggunakan $conn

// Fungsi bantu untuk query count dengan kondisi tertentu
function getCount($conn, $status, $year = null) {
    if ($year) {
        $stmt = $conn->prepare("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status = ? AND YEAR(tanggal) = ?");
        $stmt->bind_param("si", $status, $year);
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) AS jumlah FROM tb_cust WHERE status = ?");
        $stmt->bind_param("s", $status);
    }
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int) $result['jumlah'];
}

// Fungsi untuk query SUM dari tb_ccr
function getSumRepair($conn) {
    $sql = "SELECT SUM(repair) AS total FROM tb_ccr";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }
    return 0;
}

// Repair Card
$jumlah_repair_card_tb_cust = getCount($conn, 'Repair Card');
$total_repair_ccr = getSumRepair($conn);
$jumlah_repair_card = $jumlah_repair_card_tb_cust + $total_repair_ccr;

// Repair Terminal per tahun
$jumlah1_2017 = getCount($conn, 'Repair Terminal', 2017);
$jumlah11_2018 = getCount($conn, 'Repair Terminal', 2018);
$jumlah111_2019 = getCount($conn, 'Repair Terminal', 2019);

// Pending Functional Test per tahun
$jumlah2_2017 = getCount($conn, 'Functional Test', 2017);
$jumlah22_2018 = getCount($conn, 'Functional Test', 2018);
$jumlah222_2019 = getCount($conn, 'Functional Test', 2019); // Ditambahkan agar konsisten

// Pending Keyloading per tahun
$jumlah3_2017 = getCount($conn, 'Keyloading', 2017);
$jumlah33_2018 = getCount($conn, 'Keyloading', 2018);
$jumlah333_2019 = getCount($conn, 'Keyloading', 2019); // Jika data ada

// Pending Shipment per tahun
$jumlah6_2017 = getCount($conn, 'Pending Shipment', 2017);
$jumlah66_2018 = getCount($conn, 'Pending Shipment', 2018);
$jumlah666_2019 = getCount($conn, 'Pending Shipment', 2019); // Jika data ada

// Jika ada data complete juga, bisa ditambahkan serupa

// Data points untuk chart
$dataPoints1 = array(
    array("label"=> "2017", "y"=> $jumlah1_2017),
    array("label"=> "2018", "y"=> $jumlah11_2018),
    array("label"=> "2019", "y"=> $jumlah111_2019)
);

$dataPoints2 = array(
    array("label"=> "2017", "y"=> $jumlah2_2017),
    array("label"=> "2018", "y"=> $jumlah22_2018),
    array("label"=> "2019", "y"=> $jumlah222_2019)
);

$dataPoints3 = array(
    array("label"=> "2017", "y"=> $jumlah3_2017),
    array("label"=> "2018", "y"=> $jumlah33_2018),
    array("label"=> "2019", "y"=> $jumlah333_2019)
);

$dataPoints4 = array(
    array("label"=> "2017", "y"=> $jumlah6_2017),
    array("label"=> "2018", "y"=> $jumlah66_2018),
    array("label"=> "2019", "y"=> $jumlah666_2019)
);

$dataPoints5 = array(
    array("label"=> "2017", "y"=> $jumlah_repair_card),
    array("label"=> "2018", "y"=> 0),
    array("label"=> "2019", "y"=> 0)
);

// Contoh dataPoints6 kalau ada data lain, saya set nol agar tidak error
$dataPoints6 = array(
    array("label"=> "2017", "y"=> 0),
    array("label"=> "2018", "y"=> 0),
    array("label"=> "2019", "y"=> 0)
);

?>
<!DOCTYPE HTML>
<html>
<head>  
<script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
    title: {
        text: "RMA WORLDLINE STATUS"
    },
    theme: "light2",
    animationEnabled: true,
    toolTip:{
        shared: true,
        reversed: true
    },
    axisY: {
        title: "RMA Qty",
        suffix: " Unit"
    },
    legend: {
        cursor: "pointer",
        itemclick: toggleDataSeries
    },
    data: [
        {
            type: "stackedColumn",
            name: "Repair Terminal",
            showInLegend: true,
            yValueFormatString: "#,#0 Unit",
            dataPoints: <?php echo json_encode($dataPoints1, JSON_NUMERIC_CHECK); ?>
        },{
            type: "stackedColumn",
            name: "Pending Functional Test",
            showInLegend: true,
            yValueFormatString: "#,##0 Unit",
            dataPoints: <?php echo json_encode($dataPoints2, JSON_NUMERIC_CHECK); ?>
        },{
            type: "stackedColumn",
            name: "Pending Keyloading",
            showInLegend: true,
            yValueFormatString: "#,##0 Unit",
            dataPoints: <?php echo json_encode($dataPoints3, JSON_NUMERIC_CHECK); ?>
        },{
            type: "stackedColumn",
            name: "Pending Shipment",
            showInLegend: true,
            yValueFormatString: "#,##0 Unit",
            dataPoints: <?php echo json_encode($dataPoints4, JSON_NUMERIC_CHECK); ?>
        },{
            type: "stackedColumn",
            name: "Repair Card",
            showInLegend: true,
            yValueFormatString: "#,##0 Unit",
            dataPoints: <?php echo json_encode($dataPoints5, JSON_NUMERIC_CHECK); ?>
        },{
            type: "stackedColumn",
            name: "Others",
            showInLegend: true,
            yValueFormatString: "#,##0 Unit",
            dataPoints: <?php echo json_encode($dataPoints6, JSON_NUMERIC_CHECK); ?>
        }
    ]
});
 
chart.render();
 
function toggleDataSeries(e) {
    if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
        e.dataSeries.visible = false;
    } else {
        e.dataSeries.visible = true;
    }
    e.chart.render();
}
 
}
</script>
</head>
<body>
<div id="chartContainer" style="height: 370px; width: 100%;"></div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
</body>
</html>
