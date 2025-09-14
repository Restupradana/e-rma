<?php
// Mengatur header agar browser mengenali sebagai file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"tutorialweb-export.xls\"");
header("Cache-Control: max-age=0");
header("Expires: 0");
header("Pragma: public");

// Pastikan tidak ada spasi/karakter sebelum header
ob_clean();
flush();

// Menyisipkan file HTML (pastikan hanya berisi tabel HTML tanpa CSS/JS yang rumit)
include 'index.php';
exit;
?>
