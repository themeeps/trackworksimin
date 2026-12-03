<?php

include "config.php";

$query      = mysqli_query($con, "SELECT * FROM tbl_po_realisasi_all WHERE nmr_sj = '".mysqli_escape_string($con, $_GET['nmr_sj'])."' AND motif = '".mysqli_escape_string($con, $_GET['motif'])."' AND warna = '".ucwords(mysqli_escape_string($con, $_GET['warna']))."'");
$data 		= mysqli_fetch_array($query);

$akun = array(
    'ekspedisi'=>  $data['ekspedisi'],
    'exp'      =>  $data['exp'],
    'eco'      =>  $data['eco'],
    'no_do'    =>  $data['no_do'],
    'no_po'    =>  $data['no_po'],
    'no_cont'  =>  $data['no_cont'],
    'shading'  =>  $data['shading'],
    'timbangan'=>  $data['timbangan'],
    'kondisi'  =>  $data['kondisi']
);

echo json_encode($akun);

?>