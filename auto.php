<?php
// Set header type konten.
header("Content-Type: application/json; charset=UTF-8");

include "config.php";

//get search term
$searchTerm = $_GET['term'];
//get matched data from skills table
$query = pg_query($con,"SELECT * FROM tbl_barang WHERE kode ILIKE '%".$searchTerm."%' ORDER BY nama_barang ASC LIMIT 10");
while ($row = pg_fetch_array($query)) {
    $data[] = $row['id_barang'].'-'.$row['kode'];
}
//return json data
echo json_encode($data);

?>
