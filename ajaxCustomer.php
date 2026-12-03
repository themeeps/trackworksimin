<?php

$table = 'tbl_customer';
$primaryKey = 'id_customer';
 
$columns = array(
    array( 'db' => 'nmr_customer','dt' => 0),
    array( 'db' => 'nama_customer','dt' => 1),
    array( 'db' => 'kode_cabang', 'dt' => 2),
    array( 'db' => 'id_customer', 'dt' => 3),
    array( 'db' => 'id_customer', 'dt' => 4)
);
 
include('config.php');
require('ssp.php');
 
echo json_encode(
    SSP::simple($_GET, $sql_details, $table, $primaryKey, $columns)
);
