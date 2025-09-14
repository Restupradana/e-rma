
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta charset="utf-8">
  <title>Form input voice customer</title>
</head>
<body>


<!-- Special version of Bootstrap that is isolated to content wrapped in .bootstrap-iso -->
<link rel="stylesheet" href="https://formden.com/static/cdn/bootstrap-iso.css" />

<!--Font Awesome (added because you use icons in your prepend/append)-->
<link rel="stylesheet" href="css/font-awesome.min.css" />
<style>
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #4CAF50;
  color: white;
}
</style>
<!-- HTML Form (wrapped in a .bootstrap-iso div) -->
<div class="bootstrap-iso">
 <div class="container-fluid">
  <div class="row">
   <div class="col-md-6 col-sm-6 col-xs-12">
    <form action="tambah.php" class="form-horizontal" method="post">
			<div class="form-group">
					<div class="col-sm-10 col-sm-offset-2">
						<table border=0 width="70%" id="customers">
							<tr>
								<td cols=3>Form add RMA CCR & PCBA</td>
							</tr>
							<tr>
								<td>Date</td>
								<td>:</td>
								<td><input class="form-control" id="tanggal" name="tanggal" placeholder="yyyy/MM/dd" type="text"/></td>
							<tr>
							<tr>
								<td>RMA No</td>
								<td>:</td>
								<td><input type="text" name="rma_no" /></td>
							</tr>
							<tr>
								<td>Model</td>
      							<td align="left">: </td>
								<td align="left">
									<select  name="model" id="model" required>
										<option>&nbsp;</option>
										<option>CCR Card</option>
										<option>PCBA_YOMANI MAIN</option>							
									</select > 
								</td>
							</tr>
							<tr>
								<td>Customer Report</td>
								<td>:</td>
								<td><input type="text" name="cust_report_pn" /></td>
							</tr>
							<tr>
								<td>Qty Receive</td>
								<td>:</td>
								<td><input type="text" name="qty_receive" /></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							<tr>
							<tr>
								<td><a href='ccr.php'><br>Back</a></td>
								<td>&nbsp;</td>
								<td><button class="btn btn-primary " name="submit" type="submit">Submit</button></td>
							<tr>
						</table>
					</div>
			</div>
    </form>
   </div>
  </div>
 </div>
</div>


<!-- Extra JavaScript/CSS added manually in "Settings" tab -->
<!-- Include jQuery -->
<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<!-- Include Date Range Picker -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/css/bootstrap-datepicker3.css"/>

<script>
	$(document).ready(function(){
		var date_input=$('input[name="tanggal"]'); //our date input has the name "date"
		var container=$('.bootstrap-iso form').length>0 ? $('.bootstrap-iso form').parent() : "body";
		date_input.datepicker({
			format: 'yyyy/mm/dd',
			container: container,
			todayHighlight: true,
			autoclose: true,
		})
	})
</script>
</body>

</html>