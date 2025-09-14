<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>School  Database System</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link rel="stylesheet" type="text/css" href="css/styles.css" />
<link rel="stylesheet" type="text/css" href="css/table.css" />
<script type="text/javascript" src="js/autofill.js"></script>
<script language="JavaScript">
function Check(chk)
{ 
if(document.myform.Check_ctr.checked==true)
{
for (var i = 0; i < chk.length; i++)
{
chk[i].checked = true ;
}
}
else
{
for (i = 0; i < chk.length; i++)
chk[i].checked = false ;
}
}
</script>
<script type="text/javascript">
function confirmDelete() 
{
	var msg = "Are you sure you want to delete?";       
    return confirm(msg);
}
</script>
<script language="javascript">
function download()
{
	window.location='billreport.xls';
}
</script>
</head>
<body>
<div id="wrapper">
Seach item number (item number range between 1 to 9)<br />
<form action="" method="post">
From: <input name="from" type="text" />&nbsp;
To: <input name="to" type="text" />
<input type="submit" value="seach">
</form>
<table width="660" border="1" cellpadding="1" cellspacing="0">
  <tr>
    <td width="149" bgcolor="#33CC00"><strong>Generic_article_nr</strong></td>
    <td width="323" bgcolor="#33CC00"><strong>SN</strong></td>
    <td width="82" bgcolor="#33CC00"><strong>MAC_address</strong></td>
    <td width="88" bgcolor="#33CC00"><strong>RMA_counter</strong></td>
  </tr>
  <?php
require_once("config.php");
$from=$_POST['from'];
$to=$_POST['to'];
$qrys=mysql_query("select * from tb_cust where SN between '$from' and '$to'");
while($result=mysql_fetch_array($qrys))
	{
  echo '<tr>
    <td>'.$result['Generic_article_nr'].'</td>
    <td>'.$result['SN'].'</td>
    <td>'.$result['MAC_address'].'</td>
    <td>'.$result['RMA_counter'].'</td>
  </tr>';
  }
  ?>
</table>

<?php
error_reporting (E_ALL ^ E_NOTICE);

require_once("config.php");
require_once("excelwriter.class.php");

$excel=new ExcelWriter("billreport.xls");
if($excel==false)	
echo $excel->error;
$myArr=array("");
$myArr=array("Product Report");
$excel->writeLine($myArr);
$myArr=array("");
$excel->writeLine($myArr);
$myArr=array("Generic_article_nr","SN","MAC_address","RMA_counter");
$excel->writeLine($myArr);
$from=$_POST['from'];
$to=$_POST['to'];
$qry=mysql_query("select * from tb_cust where id between '$from' and '$to'");
if($qry!=false)
{
	$i=1;
	while($res=mysql_fetch_array($qry))
	{
		$myArr=array($res['Generic_article_nr'],$res['SN'],$res['MAC_address'],$res['RMA_counter']);
		$excel->writeLine($myArr);
		$i++;
	}
}
?>
<a href="javascript:void(0);" onClick="download();"><img src="img/preview.png" alt="" /></a>

</div>
</body>
</html>
