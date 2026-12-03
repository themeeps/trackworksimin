<?php

ob_start();
define('website',microtime());

//SETTING WAKTU INDONESIA
date_default_timezone_set('Asia/Jakarta');
ini_set('date.timezone', 'Asia/Jakarta');


include ("../config.php");
include ("fungsi.php");

//LOAD MODELS
include("models.php");

//LOAD CONTROLLERS
include("controllers.php");

//HALAMAN ERROR
if(!empty($error)) include("views/error.php");

ob_end_flush();
mysqli_close($con);

?>