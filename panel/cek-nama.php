<?php

    include "config.php";

	$nama = mysqli_real_escape_string($con,$_GET["nama"]);
	$sql = "SELECT * FROM tbl_pelaku_usaha WHERE nama_pemilik = '$nama'";

	$process = mysqli_query($con,$sql);
	$num = mysqli_num_rows($process);

	if($num == 0){

		echo "";

	} else {
		
		echo '<div class="alert alert-danger" style="margin-top: 5px;margin-bottom: 0;">
                <i class="icon fa fa-ban"></i> Nama sudah terdaftar, Masukkan nama pelaku usaha lainnya !!!.
          	</div>';
	}

?>