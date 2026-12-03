<?php
require_once "../config.php";

header('Content-Type: application/json');

$query = "SELECT kode_cabang, nama_cabang FROM tbl_cabang ORDER BY nama_cabang ASC";
$result = mysqli_query($con, $query);

$daerah = array();
while($row = mysqli_fetch_assoc($result)) {
    $daerah[$row['kode_cabang']] = strtoupper($row['nama_cabang']);
}

echo json_encode($daerah);
?>