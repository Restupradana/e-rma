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

<form action="index2.php" method="post" name="postform">
<table border="0">
<tr>
    <td width="111">RMA NO</td>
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
    <td><input type="submit" value="Tampilkan Data" name="cari"></td>
    <td colspan="2">&nbsp;</td>
</tr>
</table>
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
		
		?><i>RMA Data<b><?php echo ucwords($_POST['RMA_nr']);?></b> on Period <b><?php echo $_POST['tanggal_awal']?></b> to <b><?php echo $_POST['tanggal_akhir']?></b></i><?php
		
		$query=mysql_query("select * from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'") AND 
		$result=mysql_query("SELECT count(*) AS jumlah FROM tb_cust where status like 'Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$result1=mysql_query("SELECT COUNT(DISTINCT name_station) as tot from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$result2=mysql_query("SELECT COUNT(DISTINCT station) as totl from tb_cust where RMA_nr like '%$RMA_nr%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$query2=mysql_query("select * from total_station where RMA_nr like '%$RMA_nr%'");
		}
	
	?>
</p>
<table border='1' class="datatable"> 	
    <tr>
    	<td colspan="7" align="left"> 
		<?php
		if(mysql_num_rows($query) > 1){
		$num_rows = mysql_num_rows($query);
		echo "<h2>Total Qty RMA = $num_rows \n </h2>";
		}
		?>
        </td>
    </tr>
	 <tr>
    	<td colspan="6" align="right">
			<table border='0'>
				<tr>
					<td><img src="repair_card.png" width='100%'></td>
					<td><img src="repair_terminal.png" width='100%'></td>
					<td><img src="funcional.png" width='100%'></td>
					<td><img src="keyload.png" width='100%'></td>
					<td><img src="pending_shipment.png" width='100%'></td>
					<td><img src="complete.png" width='100%'></td>
				</tr>
				<tr>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
					<td>
						<?php
								include "koneksi.php";
								
								$sql = "SELECT count(*) AS jumlah FROM tb_cust where status='Repair Card' and tanggal between '$tanggal_awal' and '$tanggal_akhir'";
								$query = mysql_query($sql);
								$result = mysql_fetch_array($query);
								echo "<h4>{$result['jumlah']}</h4><a href='../testing.php'><img src='../picture/button_detail.png' width=90px></a><br/>";
							?>
					</td>
				</tr>
			</table>
        </td>
    </tr>
			
    <tr>
    	<th>No</th>
    	<th>Date & Time</th>
		<th>RMA No</th>
		<th>SN</th>
		<th>MAC ADDRESS</th>
		<th>RMA Counter</th>
		<th>status</th>
    </tr>
	<?php
	//untuk penomoran data
	$no=0;
	//menampilkan data
	while($row=mysql_fetch_array($query)){
	?>
    
    <tr>
		<td><?php echo $no=$no+1; ?></td>
		<td><?php echo $row['tanggal']; ?></td>
		<td><?php echo $row['RMA_nr']; ?></td>
		<td><?php echo $row['SN']; ?></td>
		<td><?php echo $row['MAC_address']; ?></td>
		<td><?php echo $row['RMA_counter']; ?></td>
		<td><?php echo $row['status']; ?></td>
    </tr>
    <?php
	}
	?>
    
    <tr>
    	<td colspan="7" align="center"> 
		<?php
		//jika data tidak ditemukan
		if(mysql_num_rows($query)==0){
			echo "<font color=red size=80><blink>NO RUNNING!</blink></font>";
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

<iframe width=174 height=189 name="gToday:normal:calender/normal.js" id="gToday:normal:calender/normal.js" src="calender/ipopeng.htm" scrolling="no" frameborder="0" style="visibility:visible; z-index:999; position:absolute; top:-500px; left:-500px;">
</iframe>
</body>
</html>