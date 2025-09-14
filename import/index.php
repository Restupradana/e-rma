<html>
<head>
	<title>Import Excel To MySQL</title>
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
	<?php
	error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));	
	if(isset($_POST[upload])){
		include"upload.php";
	}elseif(isset($_POST[truncate])){
		include "koneksi.php";
		$trun=mysql_query("TRUNCATE TABLE tb_customer") or die("Gagal kosongkan table");
		if($trun){
		echo"Truncate data berhasil &nbsp;<a href='?pg=index.php'>refresh</a>";
		}else{
		echo"Truncate data gagal &nbsp;<a href='index.php'>refresh</a>";
		}
	}else{
	?>
	<form name="upload" enctype="multipart/form-data" action="index.php" id="upload" method="post"  />
	
		<input type="hidden" name="div" value="<?php echo $_GET['ref'];?>">
		<table width=auto>
		<tr>
			<td >Browse Excel</td><td><input size=50 type="file" name="userfile" > 
            <input type="submit" onclick="return confirm('Apakah Anda yakin akan import data ke table?')" name="upload" Value="Import">
            <input type="submit" name="truncate" Value="Kosongkan Table" onclick="return confirm('Apakah Anda yakin akan kosongkan data di table ?')"> </td>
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

