<?php
include "koneksi.php";
$id=$_POST['id'];
$new_PN=$_POST['new_PN'];
$new_part_desc=$_POST['new_part_desc'];
$manufacturer=$_POST['manufacturer'];
$location=$_POST['location'];
$standard_time=$_POST['standard_time'];
$price=$_POST['price'];

$query=mysql_query("update tb_yom2 set new_PN='$new_PN', new_part_desc='$new_part_desc', manufacturer='$manufacturer', location='$location', standard_time='$standard_time', price='$price' where id='$id'");
mysql_query($query);

if($query){
	header ('location:yomani_mu.php');
?> 
<?php
}else{
echo "Gagal update data";
echo mysql_error();
}
?>
