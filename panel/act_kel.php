<?php
// Copyright (c) 2017 http://aasaepul.men/
// Written by Saepul Anwar (aasaepul7@gmail.com);

	include "config.php";

	// Ambil data ID Provinsi yang dikirim via ajax post
	$kecamatan = $_GET['kecamatan'];

   	$SQLDaerah  = mysqli_query($con,"SELECT * FROM villages WHERE district_id = '".$kecamatan."' ORDER BY name ASC");

	$html = "<option value=''> -- Pilih Desa -- </option>";

	while($data_kel = mysqli_fetch_array($SQLDaerah)){

	  $html .= "<option value='".$data_kel['id']."'>".$data_kel['name']."</option>";

	}

	echo $html;

?>