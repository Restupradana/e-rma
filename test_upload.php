<?php
$dir = __DIR__ . '/upload/';
$file = $dir . 'test.txt';

if (is_writable($dir)) {
    if (file_put_contents($file, 'test') !== false) {
        echo "Folder writable, file test.txt berhasil dibuat.";
        unlink($file); // hapus file test
    } else {
        echo "Folder writable tapi gagal buat file.";
    }
} else {
    echo "Folder tidak writable.";
}
?>
