<html>
<head>
	<title>RMA WORDLINE</title>
    <link rel="stylesheet" href="tabel.css" />
</head>
<body>

<?php
//untuk koneksi database
include "../koneksi.php";
	
//untuk menantukan tanggal awal dan tanggal akhir data di database
$min_tanggal=mysql_fetch_array(mysql_query("select min(tanggal) as min_tanggal from tb_cust"));
$max_tanggal=mysql_fetch_array(mysql_query("select max(tanggal) as max_tanggal from tb_cust"));
?>
<table border=0 width='20%'>
	
	<tr>
		<td>Total RMA No</td>
		<td>&nbsp;:</td>
		<td>
			<?php
					include "koneksi.php";
					$RMA_nr=$_POST['RMA_nr'];			
					$sql = "SELECT count(DISTINCT RMA_nr) AS jumlah FROM tb_cust";
					$query = mysql_query($sql);
					$result = mysql_fetch_array($query);
					echo "<b>{$result['jumlah']}</b>";
			?>
		</td>
	</tr>
	<tr>
		<td>Total All Qty</td>
		<td>&nbsp;:</td>
		<td>
			<?php
					include "koneksi.php";
					$SN=$_POST['SN'];			
					$sql = "SELECT count(DISTINCT SN) AS jumlah FROM tb_cust";
					$query = mysql_query($sql);
					$result = mysql_fetch_array($query);
					echo "<b>{$result['jumlah']} unit</b>";
			?>
		</td>
	</tr>
</table>
<form action="index.php" method="post" name="postform">
<table border="0">
<th colspan='2'><u>Traceablity RMA data</u></th>
<br>
<tr>
    <td width="111">By RMA NO</td>
	<td><input type="text" size="30" name="RMA_nr" /></td>	
</tr>
<tr>
    <td>Start Date</td>
    <td colspan="2"><input type="text" name="tanggal_awal" size="15" value="<?php echo $min_tanggal['min_tanggal'];?>"/>
    <a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.postform.tanggal_awal);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    </td>

    <td>End Date</td>
    <td colspan="2"><input type="text" name="tanggal_akhir" size="15" value="<?php echo $max_tanggal['max_tanggal'];?>"/>
    <a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.postform.tanggal_akhir);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    </td>
    <td><input type="submit" value="Show Data" name="cari"></td>
    <td colspan="2">&nbsp;</td>
</tr>
</table>
<br>

</form>
<p>

<?php
//di proses jika sudah klik tombol cari
if(isset($_POST['cari'])){
	
	//menangkap nilai form
	$RMA_nr=$_POST['RMA_nr'];
	$tanggal_awal=$_POST['tanggal_awal'];
	$tanggal_akhir=$_POST['tanggal_akhir'];
	
	if(empty($RMA_nr) and empty($tanggal_awal) and empty($tanggal_akhir)){
		//jika tidak menginput apa2
		$query=mysql_query("select * from tb_cust");
		
		
	}else{
		
		?><br><i>RMA No. <b><?php echo ucwords($_POST['RMA_nr']);?></b> </i><?php
		$query=mysql_query("select * from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'") AND 
		$result=mysql_query("SELECT count(*) AS jumlah FROM tb_cust where status like 'Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$result1=mysql_query("SELECT COUNT(DISTINCT name_station) as tot from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$result2=mysql_query("SELECT COUNT(DISTINCT station) as totl from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$query2=mysql_query("select * from total_station where RMA_nr like '%$RMA_nr%'");
		}
	
	?>
</p>
<table border='0' class="datatable"> 	
    <tr>
    	<td colspan="6" align="left"> 
		<?php
		if(mysql_num_rows($query) > 1){
		$num_rows = mysql_num_rows($query);
		echo "<h4>Total Qty RMA = $num_rows \n Unit</h4>";
		}
		?>
        </td>
    </tr>
	 <tr>
    	<td colspan="6" align="right">
			<table border='0'>
				<tr>
					<td><img src="validation/repair_card.png" width='100%'></td>
					<td><img src="validation/repair_terminal.png" width='100%'></td>
					<td><img src="validation/funcional.png" width='100%'></td>
					<td><img src="validation/keyload.png" width='100%'></td>
					<td><img src="validation/pending_shipment.png" width='100%'></td>
					<td><img src="validation/complete.png" width='100%'></td>
				</tr>		
				<tr>
					<td align='center'>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
					<td align='center'>
							<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Repair Terminal' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
					<td align='center'>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Functional Test' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
					<td align='center'>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Keyloading' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
					<td align='center'>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Pending Shipment' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
					<td align='center'>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where RMA_nr like '%$RMA_nr%' and status='Complete' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<br><h4>Qty: <br><br>{$result['jumlah']}</h4><a href='../testing.php'><br><img src='../picture/button_detail.png' width=80px></a><br/>";
							?>
					</td>
				</tr>
			</table>
        </td>
    </tr>
    
    <tr>
    	<td colspan="7" align="center"> 
		<?php
		//jika data tidak ditemukan
		if(mysql_num_rows($query)==0){
			echo "<blink><font color=red size=80><blink>NO RUNNING!</blink></font>";
		}
		?>
        </td>
    </tr>
     
</table>


<?php
}else{
	unset($_POST['cari']);
}
?>

<iframe width='174' height='189' name="gToday:normal:calender/normal.js" id="gToday:normal:calender/normal.js" src="calender/ipopeng.htm" scrolling="no" frameborder="0" style="visibility:visible; z-index:999; position:absolute; top:-500px; left:-500px;"></iframe>
</body>
</html>