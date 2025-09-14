<!DOCTYPE html>
<html lang="en">
<head>
<?php 
error_reporting(E_ALL & ~E_DEPRECATED); 
// Sebaiknya pindahkan ini di awal file
?>
  <title>E-RMA : UPLOAD DATA CUST. - RMA INGENICO</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="bootstrap.min.css" />
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <style>
    .row.content { height: 1500px; }
    .sidenav {
      background-color: #f1f1f1;
      height: 100%;
    }
    footer {
      background-color: #555;
      color: white;
      padding: 15px;
    }
    @media screen and (max-width: 767px) {
      .sidenav {
        height: auto;
        padding: 15px;
      }
      .row.content { height: auto; }
    }
    .img-responsive {
      max-width: 60px; 
      display: block; 
      height: auto;
      float: left;
      margin: 5px;
    }
    table {
      border-collapse: collapse;
      width: 100%;
    }
    th, td {
      padding: 4px;
      font-size: 100%;
    }
    tr:nth-child(even) { background-color: #f2f2f2; }
    th {
      background-color: #4CAF50;
      color: white;
    }
    li a:hover {
      background-color: #111111;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row content">
    <div class="col-sm-3 sidenav">
      <h3><center>TIE RMA <br>MONITORING STATUS</center></h3>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">HOME</a></li>
        <li><a href="index.php">RMA INGENICO</a></li>
        <li><a href="pcba_card.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="common.php">COMMON RMA</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">TRACEABILITY</a></li>
        <li><a href="byrma.php">BY RMA NO</a></li>
        <li><a href="byperiod.php">BASED ON PERIOD</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">UPLOAD DATA CUSTOMER</a></li>
        <li><a href="yomani1.php"><h3><b>>>RMA<img src="../img/ingenico.png" width="100" height="45" alt="Ingenico Logo"></b></h3></a></li>
        <li><a href="uploadccr.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_common.php">COMMON RMA</a></li>
      </ul><br>
      <ul class="nav nav-pills nav-stacked">
        <li class="active"><a href="#">REPORT</a></li>
        <li><a href="yom_rpt1.php">RMA INGENICO</a></li>
        <li><a href="rma_rpt2.php">FRU RMA PCBA CARD INGENICO</a></li>
        <li><a href="rma_rpt1.php">COMMON RMA</a></li>
      </ul><br>
    </div>

    <div class="col-sm-9">
      <h4><small>UPLOAD DATA FROM CUSTOMER</small></h4>    
      <h2><b>RMA</b><img src="../img/ingenico.png" width="130" height="60" alt="Ingenico Logo"></h2>
      <hr>
      <table width="100%">
        <tr>
          <td valign="top" width="50%">
            <fieldset>
              <?php
              if(isset($_POST['upload'])){
                include "upload.php";
              } elseif(isset($_POST['truncate'])){
                include "koneksi.php";

                // Contoh dengan mysqli, ganti $conn sesuai koneksi kamu
                $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
                if($conn->connect_error){
                  die("Connection failed: " . $conn->connect_error);
                }
                $trun = $conn->query("TRUNCATE TABLE tb_cust");
                if($trun){
                  echo "Truncate data berhasil &nbsp;<a href='?pg=index.php'>refresh</a>";
                } else {
                  echo "Truncate data gagal &nbsp;<a href='index.php'>refresh</a>";
                }
                $conn->close();
              } else {
              ?>
              <form name="upload" enctype="multipart/form-data" action="yomani1.php" id="upload" method="post">
                <input type="hidden" name="div" value="<?php echo htmlspecialchars($_GET['ref'] ?? '', ENT_QUOTES); ?>">
                <table>
                  <tr>
                    <td>Browse Excel (make sure your file is <b>.xls</b>)</td>
                    <td>
                      <input size="30" type="file" name="userfile" required>  
                    </td>
                  </tr>
                  <tr>    
                    <td>&nbsp;</td>  
                    <td>    
                      <input type="submit" onclick="return confirm('Sure the data is correct and want to upload?')" name="upload" value="Upload">
                    </td>
                  </tr>
                  <tr><td colspan="2">&nbsp;</td></tr>
                  <tr>
                    <td colspan="2">CLICK LINK BELOW TO SHOW THE RESULT</td>  
                  </tr>
                  <tr>
                    <td><a href="view_yomani.php">VIEW DATA</a></td>  
                  </tr>
                </table>  
              </form>
              <?php } ?>
            </fieldset>  
          </td>
        </tr>
      </table>
    </div>  
  </div>
</div>
<footer class="container-fluid">
  <p>@2025 TEC INDONESIA</p>
</footer>

</body>
</html>
