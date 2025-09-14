<?php
include '../koneksi.php';

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$batch_q = mysqli_query($conn, "SELECT upload_batch FROM tb_cust ORDER BY id DESC LIMIT 1");
$batch_row = mysqli_fetch_assoc($batch_q);
$upload_batch = $batch_row['upload_batch'] ?? null;

if (!$upload_batch) {
    echo "<p style='color:red;'>Tidak ada data yang diupload.</p>";
    return;
}

$total_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_cust WHERE upload_batch = '$upload_batch'");
$total_row = mysqli_fetch_assoc($total_q);
$total = $total_row['total'];
$pages = ceil($total / $limit);

$result = mysqli_query($conn, "SELECT * FROM tb_cust WHERE upload_batch = '$upload_batch' ORDER BY id DESC LIMIT $start, $limit");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Upload Terbaru Lengkap</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 25px;
            background-color: #f4f6f8;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #444;
        }

        .nav {
            margin-bottom: 20px;
        }

        .nav a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
            color: #007BFF;
        }

        .nav a:hover {
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 5px #ccc;
        }

        th, td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            font-size: 13px;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .pagination {
            text-align: center;
            margin-top: 15px;
        }

        .pagination a {
            margin: 0 4px;
            padding: 6px 10px;
            text-decoration: none;
            background-color: #007BFF;
            color: white;
            border-radius: 4px;
        }

        .pagination a.active {
            background-color: #0056b3;
        }

        .pagination a:hover {
            background-color: #0056b3;
        }

        .btn-action {
            text-decoration: none;
            padding: 4px 8px;
            color: white;
            border-radius: 3px;
            margin-right: 5px;
            font-size: 12px;
        }

        .btn-edit {
            background-color: #28a745;
        }

        .btn-delete {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<div class="nav">
    <img src="../picture/home-icon.png" alt="Home" style="width:45px;height:45px;vertical-align:middle;">
    <a href="index.php">HOME</a>
    <a href="javascript:history.back()">BACK</a>
</div>

<h2>Data Upload Terbaru - Lengkap</h2>

<table>
    <tr>
        <th>No</th>
        <th>Aksi</th>
        <th>Generic_article_nr</th>
        <th>SN</th>
        <th>MAC_address</th>
        <th>RMA_counter</th>
        <th>Blue_sticker</th>
        <th>Fault_nr</th>
        <th>Fault_code</th>
        <th>Factory_test_results</th>
        <th>Tamper_msg</th>
        <th>Creation_date</th>
        <th>Name_of_operator</th>
        <th>Comments_personalisation</th>
        <th>GO_AWL</th>
        <th>Comment_AWL</th>
        <th>RMA_nr</th>
        <th>Manufacturer_part_number</th>
        <th>Factory_test_to_results</th>
        <th>PCBA_test_results</th>
        <th>Other_tests</th>
        <th>Repair_actions_done</th>
        <th>Hacking_inspected</th>
        <th>Reception_date</th>
        <th>Communication_of_the_RMA_report_to_WL</th>
        <th>Comments_manufacturer</th>
    </tr>

    <?php
    $no = $start + 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        echo "<tr>
            <td>{$no}</td>
            <td>
                <a href='edit.php?id={$id}' class='btn-action btn-edit'>Edit</a>
                <a href='delete_yom.php?id={$id}' class='btn-action btn-delete' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a>
            </td>
            <td>{$row['Generic_article_nr']}</td>
            <td>{$row['SN']}</td>
            <td>{$row['MAC_address']}</td>
            <td>{$row['RMA_counter']}</td>
            <td>{$row['Blue_sticker']}</td>
            <td>{$row['Fault_nr']}</td>
            <td>{$row['Fault_code']}</td>
            <td>{$row['Factory_test_results']}</td>
            <td>{$row['Tamper_msg']}</td>
            <td>{$row['Creation_date']}</td>
            <td>{$row['Name_of_operator']}</td>
            <td>{$row['Comments_personalisation']}</td>
            <td>{$row['GO_AWL']}</td>
            <td>{$row['Comment_AWL']}</td>
            <td>{$row['RMA_nr']}</td>
            <td>{$row['Manufacturer_part_number']}</td>
            <td>{$row['Factory_test_to_results']}</td>
            <td>{$row['PCBA_test_results']}</td>
            <td>{$row['Other_tests']}</td>
            <td>{$row['Repair_actions_done']}</td>
            <td>{$row['Hacking_inspected']}</td>
            <td>{$row['Reception_date']}</td>
            <td>{$row['Communication_of_the_RMA_report_to_WL']}</td>
            <td>{$row['Comments_manufacturer']}</td>
        </tr>";
        $no++;
    }
    ?>
</table>

<?php if ($pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

</body>
</html>
