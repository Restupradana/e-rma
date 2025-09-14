<html>
<head>
	<title>RMA</title>
    <link rel="stylesheet" href="tabel.css" />
</head>
<body>

<?php
//untuk koneksi database
include "koneksi.php";
	
//untuk menantukan tanggal awal dan tanggal akhir data di database
$min_tanggal=mysql_fetch_array(mysql_query("select min(tanggal) as min_tanggal from login"));
$max_tanggal=mysql_fetch_array(mysql_query("select max(tanggal) as max_tanggal from login"));
?>

<form action="index.php" method="post" name="postform">
<table width="450" border="0">
<tr>
    <td width="111">Serial No</td>
    <td colspan="2"><input type="text" name="SN"></td>
</tr>
<tr>
    <td>Start Date</td>
    <td colspan="2"><input type="text" name="tanggal_awal" size="15" value="<?php echo $min_tanggal['min_tanggal'];?>"/>
    <a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.postform.tanggal_awal);return false;" ><img src="calender/calender.jpeg" alt="" name="popcal" width="34" height="29" border="0" align="absmiddle" id="popcal" /></a>				
    </td>
</tr>
<tr>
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
	$SN=$_POST['SN'];
	$tanggal_awal=$_POST['tanggal_awal'];
	$tanggal_akhir=$_POST['tanggal_akhir'];
	
	if(empty($Generic_article_nr) and empty($tanggal_awal) and empty($tanggal_akhir)){
		//jika tidak menginput apa2
		$query=mysql_query("select * from tb_cust");
		
		
	}else{
		
		?><i>RMA Data <b><?php echo ucwords($_POST['product']);?></b> on Period <b><?php echo $_POST['tanggal_awal']?></b> to <b><?php echo $_POST['tanggal_akhir']?></b></i><?php
		
		$query=mysql_query("select * from tb_cust where SN like '%$SN%' and tanggal between '$tanggal_awal' and '$tanggal_akhir'");
		$result=mysql_query("SELECT COUNT(status) as tot from tb_cust where SN like '%$SN%' and tanggal between '$tanggal_awal' and '$tanggal_akhir' and status like 'Waiting Repair'");
	}
	
	?>
</p>

<table class="datatable">
	<tr>
		<td align="left"> 
		<?php
			
			$data=mysql_fetch_array($result);
			echo " &nbsp; <b>".$data['tot']." Items\n</b>";
		?>
        </td>
    </tr>
	<tr>
    	<td colspan="6" align="right"> 
		<?php
		if(mysql_num_rows($query) > 1){
		$num_rows = mysql_num_rows($query);
		echo "Total = $num_rows \n";
		}
		?>
        </td>
    </tr>
    <tr>
    	<th width="34">No</th>
    	<th width="90">Date & Time</th>
	<th width="90">RMA No</th>
	<th width="131">Defect1</th>
	<th width="131">Defect2</th>
	<th width="131">Defect3</th>	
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
	<td><?php echo $row['SN']; ?></td>
	<td><?php echo $row['repair_1']; ?></td>
	<td><?php echo $row['repair_2'];?></td>
	<td><?php echo $row['repair_3'];?></td>
    </tr>
    <?php
	}
	?>
    
    <tr>
    	<td colspan="4" align="center"> 
		<?php
		//jika data tidak ditemukan
		if(mysql_num_rows($query)==0){
			echo "<font color=red size=80><blink>NO DEFECT FOUND!</blink></font>";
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