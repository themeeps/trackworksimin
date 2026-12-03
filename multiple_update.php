<?php

include "config.php";

$jml_forecast   = $_POST['jml_forecast'];
$id             = $_POST['hidden_id'];

for($count = 0; $count < count($id); $count++){
    $query = "UPDATE tbl_po_transaksi SET jml_forecast=? WHERE id_po_transaksi=?";
    $dewan1 = $db->prepare($query);
    $dewan1->bind_param('di', str_replace('.','',$jml_forecast[$count]), $id[$count]);
    $dewan1->execute();
}

?>