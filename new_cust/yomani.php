<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Data RMA</title>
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

        .form-section {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            padding: 4px;
            font-size: 85%;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        .home-icon {
            width: 45px;
            height: 45px;
            border: none;
        }

        .btn-upload {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row content">
        <?php include "sidebar.php"; ?>

        <main class="col-md-9 p-4">
            <h3 class="fw-bold mb-3">Upload Data RMA - INGENICO</h3>
            <a href="index.php">
                <img src="../picture/home-icon.png" alt="Home" class="home-icon mb-3">
            </a>

            <div class="form-section">
                <?php
                error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

                if (isset($_POST['upload'])) {
                    include "upload.php";
                } elseif (isset($_POST['truncate'])) {
                    $truncate = mysqli_query($conn, "TRUNCATE TABLE tb_cust");
                    if ($truncate) {
                        echo "<div class='alert alert-success'>Truncate data berhasil. <a href='yomani.php'>Refresh</a></div>";
                    } else {
                        echo "<div class='alert alert-danger'>Truncate data gagal. <a href='yomani.php'>Refresh</a></div>";
                    }
                } else {
                ?>
                    <form name="upload" enctype="multipart/form-data" action="yomani.php" method="post">
                        <input type="hidden" name="div" value="<?= htmlspecialchars($_GET['ref'] ?? '', ENT_QUOTES); ?>">
                        <div class="mb-3">
                            <label for="userfile" class="form-label">Pilih file Excel (.xls)</label>
                            <input class="form-control" type="file" name="userfile" required>
                        </div>
                        <button type="submit" name="upload" class="btn btn-primary btn-upload" onclick="return confirm('Yakin ingin mengupload data ini?')">Upload</button>
                        <!-- <button type="submit" name="truncate" class="btn btn-danger btn-upload" onclick="return confirm('Yakin ingin menghapus semua data lama?')">Truncate Data</button> -->
                    </form>
                <?php } ?>
            </div>

            <div class="mt-4">
                <h5>Data Terkini:</h5>
                <?php include "view.php"; ?>
            </div>
        </main>
    </div>
</div>

<?php include "footer.php"; ?>
</body>
</html>
