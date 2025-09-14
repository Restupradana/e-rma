<html>
<head>
	<title>Upload Data RMA</title>
	<style>
		table {
    			border-collapse: collapse;
    			width: 100%;
			}

		th, td {
    			padding: 4px;
    			font-size: 85%;	
			}

		tr:nth-child(even){background-color: #f2f2f2}

		th {
    			background-color: #4CAF50;
    			color: white;
			}
	</style>
</head>
</html>

<table width=100%>
<tr>
	<td valign=top width=50%>
	<fieldset>
	<legend>Upload Data RMA</legend>
	<a href=index.php><img src="../picture/home-icon.png" alt="Home" style="width:45px;height:45px;border: none;"></a>
	<?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));	
	if(isset($_POST[upload])){
		include"upload.php";
	}elseif(isset($_POST[truncate])){
		include "koneksi.php";
		$trun=mysql_query("TRUNCATE TABLE tb_cust") or die("error to empty table");
		if($trun){
		echo"Truncate data berhasil &nbsp;<a href='?pg=index.php'>refresh</a>";
		}else{
		echo"Truncate data gagal &nbsp;<a href='index.php'>refresh</a>";
		}
	}else{
	?>
	<form name="upload" enctype="multipart/form-data" action="yomani.php" id="upload" method="post"  />
		<input type="hidden" name="div" value="<?php echo $_GET['ref'];?>">
		<table width=auto>
		<tr>
			<td >Browse Excel(.xls)</td><td><input size=50 type="file" name="userfile" > 
            		<input type="submit" onclick="return confirm('are data upload?')" name="upload" Value="Upload">
		</tr>
		</table>
	</form>
	<?php
	}
	?>
	</fieldset>
	
	<center>
	<?php include "view.php";?>
	</center>
	</td>
</tr>
</table>

