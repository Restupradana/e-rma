<?php
include "koneksi.php";

// Ambil semua data urut terbaru
$query = mysqli_query($conn, "SELECT * FROM tb_cust ORDER BY id DESC");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
?>
<p>&nbsp;</p>
<table width="100%" border="1" cellspacing="0" cellpadding="5">
<tr style="background-color:#4CAF50; color:white;">
    <th colspan=2>Action</th>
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
while ($row = mysqli_fetch_assoc($query)) {
?>
<tr>
    <td><a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
    <td><a href="delete_yom.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin hapus data ini?');">Delete</a></td>
    <td><?php echo htmlspecialchars($row['Generic_article_nr']); ?></td>
    <td><?php echo htmlspecialchars($row['SN']); ?></td>
    <td><?php echo htmlspecialchars($row['MAC_address']); ?></td>
    <td><?php echo htmlspecialchars($row['RMA_counter']); ?></td>
    <td><?php echo htmlspecialchars($row['Blue_sticker']); ?></td>
    <td><?php echo htmlspecialchars($row['Fault_nr']); ?></td>
    <td><?php echo htmlspecialchars($row['Fault_code']); ?></td>
    <td><?php echo htmlspecialchars($row['Factory_test_results']); ?></td>
    <td><?php echo htmlspecialchars($row['Tamper_msg']); ?></td>
    <td><?php echo htmlspecialchars($row['Creation_date']); ?></td>
    <td><?php echo htmlspecialchars($row['Name_of_operator']); ?></td>
    <td><?php echo htmlspecialchars($row['Comments_personalisation']); ?></td>
    <td><?php echo htmlspecialchars($row['GO_AWL']); ?></td>
    <td><?php echo htmlspecialchars($row['Comment_AWL']); ?></td>
    <td><?php echo htmlspecialchars($row['RMA_nr']); ?></td>
    <td><?php echo htmlspecialchars($row['Manufacturer_part_number']); ?></td>
    <td><?php echo htmlspecialchars($row['Factory_test_to_results']); ?></td>
    <td><?php echo htmlspecialchars($row['PCBA_test_results']); ?></td>
    <td><?php echo htmlspecialchars($row['Other_tests']); ?></td>
    <td><?php echo htmlspecialchars($row['Repair_actions_done']); ?></td>
    <td><?php echo htmlspecialchars($row['Hacking_inspected']); ?></td>
    <td><?php echo htmlspecialchars($row['Reception_date']); ?></td>
    <td><?php echo htmlspecialchars($row['Communication_of_the_RMA_report_to_WL']); ?></td>
    <td><?php echo htmlspecialchars($row['Comments_manufacturer']); ?></td>
</tr>
<?php
}
?>
</table>
