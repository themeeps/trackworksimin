<?php

$table = 'tbl_barang';
$primaryKey = 'id_barang';
 
$columns = array(
    array( 'db' => 'nmr_seri','dt' => 0),
    array( 'db' => 'nama_ukuran','dt' => 1),
    array( 'db' => 'nama_tipe', 'dt' => 2),
    array( 'db' => 'nama_warna', 'dt' => 3),
    array( 'db' => 'kategori', 'dt' => 4),
    array( 'db' => 'id_barang', 'dt' => 5),
    array( 'db' => 'id_barang', 'dt' => 6)
);

include('config.php');
require('ssp.php');

echo json_encode(
    SSP::complex($_GET, $sql_details, $table, $primaryKey, $columns)
);
