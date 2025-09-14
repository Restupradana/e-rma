<?php
include "koneksi.php";

// Jumlah data per halaman
$limit = 10;

// Halaman saat ini
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_cust");
$total_data = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data sesuai halaman
$query = mysqli_query($conn, "SELECT * FROM tb_cust ORDER BY id DESC LIMIT $offset, $limit");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 20px;
        background-color: #f4f6f8;
        color: #333;
    }

    .table-container {
        overflow-x: auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85em;
        min-width: 1200px;
    }

    thead th {
        background-color: #2d6a4f;
        color: white;
        padding: 10px;
        position: sticky;
        top: 0;
        border: none;
        text-align: left;
    }

    tbody td {
        padding: 10px;
        border-bottom: 1px solid #e0e0e0;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }

    .action-links a {
        padding: 5px 10px;
        margin-right: 5px;
        border-radius: 4px;
        font-size: 0.8em;
        color: white;
        background-color: #007bff;
        text-decoration: none;
        display: inline-block;
    }

    .action-links a.delete {
        background-color: #dc3545;
    }

    .action-links a:hover {
        opacity: 0.85;
    }

    .pagination {
        margin-top: 20px;
        text-align: center;
    }

    .pagination a, .pagination span {
        display: inline-block;
        padding: 8px 12px;
        margin: 0 3px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        color: #333;
        text-decoration: none;
        font-size: 0.9em;
    }

    .pagination a:hover {
        background-color: #2d6a4f;
        color: white;
        border-color: #2d6a4f;
    }

    .pagination .active {
        background-color: #2d6a4f;
        color: white;
        border-color: #2d6a4f;
    }
</style>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th colspan="2">Action</th>
                <th>Generic Article Nr</th>
                <th>SN</th>
                <th>MAC Address</th>
                <th>RMA Counter</th>
                <th>Blue Sticker</th>
                <th>Fault Nr</th>
                <th>Fault Code</th>
                <th>Factory Test Results</th>
                <th>Tamper Msg</th>
                <th>Creation Date</th>
                <th>Name of Operator</th>
                <th>Comments Personalisation</th>
                <th>GO AWL</th>
                <th>Comment AWL</th>
                <th>RMA Nr</th>
                <th>Manufacturer Part Number</th>
                <th>Factory Test To Results</th>
                <th>PCBA Test Results</th>
                <th>Other Tests</th>
                <th>Repair Actions Done</th>
                <th>Hacking Inspected</th>
                <th>Reception Date</th>
                <th>Communication to WL</th>
                <th>Comments Manufacturer</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td class="action-links">
                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                    </td>
                    <td class="action-links">
                        <a href="delete_yom.php?id=<?= $row['id']; ?>" class="delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
                    </td>
                    <td><?= htmlspecialchars($row['Generic_article_nr']); ?></td>
                    <td><?= htmlspecialchars($row['SN']); ?></td>
                    <td><?= htmlspecialchars($row['MAC_address']); ?></td>
                    <td><?= htmlspecialchars($row['RMA_counter']); ?></td>
                    <td><?= htmlspecialchars($row['Blue_sticker']); ?></td>
                    <td><?= htmlspecialchars($row['Fault_nr']); ?></td>
                    <td><?= htmlspecialchars($row['Fault_code']); ?></td>
                    <td><?= htmlspecialchars($row['Factory_test_results']); ?></td>
                    <td><?= htmlspecialchars($row['Tamper_msg']); ?></td>
                    <td><?= htmlspecialchars($row['Creation_date']); ?></td>
                    <td><?= htmlspecialchars($row['Name_of_operator']); ?></td>
                    <td><?= htmlspecialchars($row['Comments_personalisation']); ?></td>
                    <td><?= htmlspecialchars($row['GO_AWL']); ?></td>
                    <td><?= htmlspecialchars($row['Comment_AWL']); ?></td>
                    <td><?= htmlspecialchars($row['RMA_nr']); ?></td>
                    <td><?= htmlspecialchars($row['Manufacturer_part_number']); ?></td>
                    <td><?= htmlspecialchars($row['Factory_test_to_results']); ?></td>
                    <td><?= htmlspecialchars($row['PCBA_test_results']); ?></td>
                    <td><?= htmlspecialchars($row['Other_tests']); ?></td>
                    <td><?= htmlspecialchars($row['Repair_actions_done']); ?></td>
                    <td><?= htmlspecialchars($row['Hacking_inspected']); ?></td>
                    <td><?= htmlspecialchars($row['Reception_date']); ?></td>
                    <td><?= htmlspecialchars($row['Communication_of_the_RMA_report_to_WL']); ?></td>
                    <td><?= htmlspecialchars($row['Comments_manufacturer']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=1">&laquo; First</a>
            <a href="?page=<?= $page - 1; ?>">&lsaquo; Prev</a>
        <?php endif; ?>

        <?php
        $range = 2;
        for ($i = max(1, $page - $range); $i <= min($page + $range, $total_pages); $i++):
        ?>
            <?php if ($i === $page): ?>
                <span class="active"><?= $i; ?></span>
            <?php else: ?>
                <a href="?page=<?= $i; ?>"><?= $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?= $page + 1; ?>">Next &rsaquo;</a>
            <a href="?page=<?= $total_pages; ?>">Last &raquo;</a>
        <?php endif; ?>
    </div>
</div>
