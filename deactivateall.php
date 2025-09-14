<?php
  
    // Connect to database 
    $con=mysqli_connect("localhost","root","","db_rma");

    // Check if id is set or not if true toggle,
    // else simply go back to the page
    if (isset($_GET['q'])){
  
        // Store the value from get to a 
        // local variable "course_id"
        $rmanr=$_GET['q'];
        $sql="UPDATE tb_cust SET 
             status= 'Pending Shipment' WHERE RMA_nr='$rmanr' AND status= 'Complete'";
  
        // Execute the query
        mysqli_query($con,$sql);
	}
  
    // Go back to last page
	header('location: rma_yom.php?q='.$rmanr);
?>