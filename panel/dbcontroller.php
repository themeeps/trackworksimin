<?php
class DBController {

	private $host = "localhost";
	private $user = "root";
	private $password = "";
	private $database = "siminpgk";
	private $conn;
	
// 	$dbhost = 'localhost';
// 	$dbname = 'u984763488_ebud';
// 	$dbuser = 'u984763488_ebud';
// 	$dbpass = 'Ebud2024#!'; 

// 	$sql_details = array(
// 		'user' => 'u984763488_ebud',
// 		'pass' => 'Ebud2024#!',
// 		'db'   => 'u984763488_ebud',
// 		'host' => 'localhost'
// 	);
	
	function __construct() {
		$this->conn = $this->connectDB();
	}
	
	function connectDB() {
		$conn = mysqli_connect($this->host,$this->user,$this->password,$this->database);
		return $conn;
	}
	
	function runQuery($query) {

		$result = mysqli_query($this->conn,$query) or die(mysqli_error($query));
		while($row=mysqli_fetch_array($result)) {
			$resultset[] = $row;
		}		
		if(!empty($resultset))
			return $resultset;
	}
	
	function numRows($query) {
		$result  = mysqli_query($this->conn,$query) or die(mysqli_error($query));
		$rowcount = mysqli_num_rows($result);
		return $rowcount;	
	}
}
?>