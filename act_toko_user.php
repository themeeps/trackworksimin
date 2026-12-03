<?php
// Copyright (c) 2017 http://aasaepul.men/
// Written by Saepul Anwar (aasaepul7@gmail.com);
	include "config.php";

	// Ambil data ID Provinsi yang dikirim via ajax post
	$daerah = $_GET['daerah'];

   	$SQLDaerah  = mysqli_query($con,"SELECT * FROM tbl_customer WHERE kode_cabang = '".$daerah."' GROUP BY nama_customer");

	$html = "<option value=''> -- Pilih Customer ".$daerah." -- </option><option value='0'>GUDANG</option>";

	while($data = mysqli_fetch_array($SQLDaerah)){

	  $html .= "<option value='".$data['id_customer']."'>[<b color='red'>".$data['nmr_customer']."</b>] - ".$data['nama_customer']."</option>";

	}

	echo $html;

?>