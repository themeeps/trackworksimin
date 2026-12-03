<?php

    include('config.php');

    if($_GET['hapus'] == 'detail-hewan') {
		$id = $_GET['id'];
		$id_usaha = $_GET['usaha'];

		mysqli_query($con, "DELETE FROM tbl_pelaku_usaha_detail WHERE id_pelaku_usaha_detail = '$id'");

		echo "<script>window.location.href='pelaku-usaha&hasil=".$id_usaha."&token=".$token.".php';</script>";
	} 

	else if($_GET['hapus'] == 'data-hasil') {
		$id = $_GET['id'];
		$id_usaha = $_GET['usaha'];

		mysqli_query($con, "DELETE FROM tbl_pelaku_usaha_detail WHERE id_pelaku_usaha_detail = '$id'");

		echo "<script>window.location.href='data-usaha-hasil.php';</script>";
	} 
?>