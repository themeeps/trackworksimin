<?php 

	ob_start();
	set_time_limit(0);
	error_reporting(0);
	session_start();

	$dbhost = 'localhost';
	$dbname = 'siminpgk';
	$dbuser = 'root';
	$dbpass = '';

	$sql_details = array(
		'user' => 'root',
		'pass' => '',
		'db'   => 'siminpgk',
		'host' => 'localhost'
	);

	$con 	= mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
	$db 	= new mysqli($dbhost, $dbuser, $dbpass, $dbname);

	//TOKEN 
    $token      = md5(md5("saepulanwar007itpgk"));
    $http 	  	= isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on' ? 'https' : 'http';
	$BaseUrl 	= $http.'://localhost/simin';
	$title      = "SIMIN PGK";
	$subtitle 	= "Aplikasi Manajemen Data (SIMIN PGK)";

?>