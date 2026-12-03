<?php
// Copyright (c) 2017 http://aasaepul.men/
// Written by Saepul Anwar (aasaepul7@gmail.com);

	include "config.php";

	// Ambil data ID Provinsi yang dikirim via ajax post
	$provinsi = $_GET['provinsi'];

   	$SQLDaerah  = mysqli_query($con,"SELECT * FROM regencies WHERE province_id = '".$provinsi."' ORDER BY name ASC");

	$html = "<option value=''> -- Pilih Kabupaten / Kota -- </option>";

	while($data_kota = mysqli_fetch_array($SQLDaerah)){

	  $html .= "<option value='".$data_kota['id']."'>".$data_kota['name']."</option>";

	}

	echo $html;

?>