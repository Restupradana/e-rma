<?php
include "koneksi.php";
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>E-RMA : UPLOAD DATA CUST. - COMMON RMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        .header-title small {
            font-size: 1rem;
            color: #adb5bd;
        }

        fieldset {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
            background-color: #fff;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row content">
            <?php
            $current_page = basename(__FILE__);
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <main class="col-md-9 p-4">
                <div class="header-title">
                    <h1>RMA COMMON</h1>
                    <small>Upload Data From Customer</small>
                </div>

                <?php
                if (isset($_POST['upload'])) {
                    include "upload_rma.php";
                } elseif (isset($_POST['truncate'])) {
                    $trun = mysqli_query($conn, "TRUNCATE TABLE tb_customer") or die("Gagal kosongkan table");
                    if ($trun) {
                        echo '<div class="alert alert-success">Truncate data berhasil &nbsp;<a href="?pg=index.php">Refresh</a></div>';
                    } else {
                        echo '<div class="alert alert-danger">Truncate data gagal &nbsp;<a href="index.php">Refresh</a></div>';
                    }
                } else {
                ?>
                    <fieldset>
                        <form name="upload" enctype="multipart/form-data" action="rma_common.php" id="upload" method="post">
                            <input type="hidden" name="div" value="<?php echo isset($_GET['ref']) ? htmlspecialchars($_GET['ref']) : ''; ?>">
                            <div class="mb-3">
                                <label class="form-label">Browse Excel (make sure your file in <b>.xlsx</b> or <b>.xls</b>)</label>
                                <input class="form-control" type="file" name="userfile" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" onclick="return confirm('Are you sure to upload data?')" name="upload" class="btn btn-primary">Upload</button>
                                <!-- <button type="submit" onclick="return confirm('Are you sure to truncate data?')" name="truncate" class="btn btn-danger">Truncate</button> -->
                            </div>
                            <hr>
                            <p>CLICK LINK BELOW TO SHOW THE RESULT</p>
                            <a href="view_rma_common.php" class="btn btn-link">VIEW DATA</a>
                        </form>
                    </fieldset>
                <?php
                }
                ?>
            </main>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>

</html>
