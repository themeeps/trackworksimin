<?php

include "config.php";

$tgl_po         = mysqli_real_escape_string($con,$_POST["potglId"]);
$no_po          = mysqli_real_escape_string($con,$_POST["nopoId"]);
$jml_po         = mysqli_real_escape_string($con,$_POST["pojmlId"]);
$id_po_transaksi = mysqli_real_escape_string($con,$_POST["potransId"]);

$tgl = explode("/",$tgl_po);
$new_tgl = $tgl[2]."-".$tgl[1]."-".$tgl[0];

$query = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_po_transaksi'");
$data  = mysqli_fetch_array($query);

$add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`) VALUES (NULL,'$data[id_po]','$data[id_po_detail]','$data[id_barang]','$data[plant]','$data[motif]','$data[warna]','$data[ukuran]','$data[tipe]',now(),'$data[created_at]','$data[userId]','$new_tgl','$no_po','$jml_po')");

echo 'sukses';
?>