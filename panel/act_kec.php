<?php
// Copyright (c) 2017 http://aasaepul.men/
// Written by Saepul Anwar (aasaepul7@gmail.com);

	include "config.php";

	// Ambil data ID Provinsi yang dikirim via ajax post
	$kota = $_GET['kota'];

   	$SQLDaerah  = mysqli_query($con,"SELECT * FROM districts WHERE regency_id = '".$kota."' ORDER BY name ASC");

	$html = "<option value=''> -- Pilih Kecamatan -- </option>";

	while($data_kec = mysqli_fetch_array($SQLDaerah)){

	  $html .= "<option value='".$data_kec['id']."'>".$data_kec['name']."</option>";

	}

	echo $html;

?>