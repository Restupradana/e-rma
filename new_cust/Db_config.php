<?php
/**
* Database Configuration
*/
class Connection{
    public $dbHost     = "localhost";
    public $dbUsername = "root";
    public $dbPassword = "123qwe";
    public $dbName     = "db_rma";
    public $userTbl    = "tb_cust";

    public function __construct(){
        if(!isset($this->db)){
            // Connect to the database
            $conn = new mysqli($this->dbHost, $this->dbUsername, $this->dbPassword, $this->dbName);
            if($conn->connect_error){
                die("Failed to connect with MySQL: " . $conn->connect_error);
            }else{
                $this->db = $conn;
            }
        }
    }

    public function getRows()
    {
    	//$export = $this->getRowsExport();
    	$query = "SELECT * from tb_cust";
    	$result = $this->db->query($query);

    	if($result->num_rows > 0){
    		$data = array();
    		?>
    		<a href="export.php" class="btn btn-success"> Export to Excel </a>
    		<table class="table table-hover">
    			<tr>
    				<th>Generic_article_nr</th>
    				<th>SN</th>
    				<th>MAC_address</th>
    				<th>RMA_counter</th>
    			</tr>
    		<?php
	    	while ($row = $result->fetch_assoc()) {
	    		?>
	    		<tr>
	    			<td><?php echo $row['Generic_article_nr']; ?></td>
	    			<td><?php echo $row['SN']; ?></td>
	    			<td><?php echo $row['MAC_address']; ?></td>
	    			<td><?php echo $row['RMA_counter']; ?></td>
	    		</tr>
	    		<?php
	    	}
	    	?>
	    	</table>
	    	<?php
    	}
    }
}