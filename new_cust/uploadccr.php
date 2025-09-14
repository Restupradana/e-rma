<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>E-RMA : Upload Data Customer - RMA PCBA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            margin-top: 20px;
        }

        .form-section {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
        }

        .info-list li {
            margin-bottom: 8px;
        }

        .home-logo {
            max-width: 130px;
            height: auto;
        }

        .btn-upload {
            margin-right: 10px;
        }

        a.btn-view {
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row content">
            <?php include "sidebar.php"; ?>

            <!-- Main Content -->
            <main class="col-md-9 p-4">
                <h2 class="fw-bold mb-3">
                    FRU RMA PCBA CARD
                    <img src="../img/ingenico.png" class="home-logo" alt="Ingenico">
                </h2>
                <hr>

                <div class="form-section">
                    <h5 class="mb-3">Upload Data dari Customer</h5>

                    <?php
                    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

                    if (isset($_POST['upload'])) {
                        include "uploadpcbain.php";
                    } elseif (isset($_POST['truncate'])) {
                        if ($conn->query("TRUNCATE TABLE tb_pcbain")) {
                            echo "<div class='alert alert-success'>Truncate data berhasil. <a href='uploadccr.php'>Refresh</a></div>";
                        } else {
                            echo "<div class='alert alert-danger'>Truncate gagal: " . $conn->error . " <a href='uploadccr.php'>Refresh</a></div>";
                        }
                    } else {
                    ?>
                        <form enctype="multipart/form-data" action="uploadccr.php" method="post">
                            <div class="mb-3">
                                <label for="userfile" class="form-label">Pilih File Excel (<b>.xls</b> saja):</label>
                                <input class="form-control" type="file" name="userfile" required>
                            </div>
                            <button type="submit" name="upload" onclick="return confirm('Yakin ingin mengupload data ini?')" class="btn btn-primary btn-upload">Upload</button>
                            <!-- <button type="submit" name="truncate" onclick="return confirm('Yakin ingin hapus semua data lama?')" class="btn btn-danger">Truncate Data</button> -->
                        </form>
                        <a href="view_pcbain.php" class="btn btn-success btn-view">Lihat Data Hasil Upload</a>
                    <?php } ?>
                </div>

                <div class="mt-4">
                    <h6><b>Catatan:</b></h6>
                    <ul class="info-list">
                        <li>1. <a href="pcbaingenico.xls">Download sample file Excel</a></li>
                        <li>2. Setelah di-download, ubah data dalam file Excel lalu upload ulang di atas.</li>
                        <li>3. Jangan menambah atau mengurangi jumlah kolom dalam file Excel agar upload berhasil.</li>
                    </ul>
                </div>
            </main>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>

</html>
