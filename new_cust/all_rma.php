<?php
include "koneksi.php";
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>E-RMA : Upload RMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .header-title {
            background-color: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .header-title h1 {
            margin: 0;
            font-size: 2rem;
        }

        form input[type="file"] {
            width: 100%;
        }

        .btn-upload {
            margin-top: 10px;
        }

        .table-container {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row content">
            <?php
            $current_page = basename(__FILE__);
            include 'sidebar.php';
            ?>

            <!-- Main content -->
            <main class="col-md-9">
                <div class="p-4">
                    <div class="header-title mb-4">
                        <h1>Import RMA Excel</h1>
                        <small>Upload dan tampilkan data RMA</small>
                    </div>

                    <div class="table-container mb-4">
                        <fieldset>
                            <legend class="fw-bold">Upload Data RMA</legend>

                            <?php
                            if (isset($_POST['upload'])) {
                                include "upload_rma.php";
                            } elseif (isset($_POST['truncate'])) {
                                $trun = mysqli_query($conn, "TRUNCATE TABLE tb_customer");
                                if ($trun) {
                                    echo "<div class='alert alert-success'>Truncate data berhasil. <a href='all_rma.php'>Refresh</a></div>";
                                } else {
                                    echo "<div class='alert alert-danger'>Truncate data gagal. <a href='all_rma.php'>Refresh</a></div>";
                                }
                            } else {
                            ?>

                                <form enctype="multipart/form-data" action="all_rma.php" method="post">
                                    <div class="mb-3">
                                        <label for="userfile" class="form-label">Pilih file Excel:</label>
                                        <input type="file" name="userfile" class="form-control" required>
                                    </div>
                                    <div>
                                        <button type="submit" name="upload" class="btn btn-primary btn-upload"
                                            onclick="return confirm('Apakah Anda yakin akan import data ke table?')">Import</button>
                                        <button type="submit" name="truncate" class="btn btn-danger btn-upload"
                                            onclick="return confirm('Yakin ingin mengosongkan semua data?')">Truncate</button>
                                    </div>
                                </form>

                            <?php } ?>
                        </fieldset>
                    </div>

                    <div class="table-container">
                        <?php include "view_rma.php"; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>
